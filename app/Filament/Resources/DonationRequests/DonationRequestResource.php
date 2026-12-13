<?php

namespace App\Filament\Resources\DonationRequests;

use App\Filament\Resources\DonationRequests\Pages\ListDonationRequests;
use App\Models\Donation;
use App\Models\DonationRequest;
use App\Services\DonationRequestReviewService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Finance workflow for member-submitted payment-verification requests.
 *
 * This resource does not edit requests directly. Its actions delegate to the
 * review service, which atomically records approval/rejection and queues the
 * correct SMS notification for the member.
 */
class DonationRequestResource extends Resource
{
    protected static ?string $model = DonationRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Donation Requests';

    protected static string|UnitEnum|null $navigationGroup = 'Donations';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.parish_id')
                    ->label('Parish ID')
                    ->searchable(),
                TextColumn::make('member.full_name')
                    ->label('Member')
                    ->searchable(['first_name', 'other_name', 'surname'])
                    ->sortable(),
                TextColumn::make('category')
                    ->formatStateUsing(fn (string $state): string => Donation::CATEGORIES[$state] ?? ucfirst(str_replace('_', ' ', $state)))
                    ->badge(),
                TextColumn::make('amount')
                    ->money('GHS')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->formatStateUsing(fn (string $state): string => Donation::PAYMENT_METHODS[$state] ?? ucfirst(str_replace('_', ' ', $state)))
                    ->badge(),
                TextColumn::make('transaction_reference')
                    ->label('Reference')
                    ->placeholder('-')
                    ->toggleable(),
                IconColumn::make('payment_proof_path')
                    ->label('Proof')
                    ->boolean()
                    ->state(fn (DonationRequest $record): bool => filled($record->payment_proof_path)),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (DonationRequest $record): string => $record->status_label)
                    ->color(fn (string $state): string => match ($state) {
                        DonationRequest::STATUS_PENDING => 'warning',
                        DonationRequest::STATUS_APPROVED => 'success',
                        DonationRequest::STATUS_REJECTED => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('donation.receipt_number')
                    ->label('Receipt')
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(DonationRequest::STATUSES),
                SelectFilter::make('category')->options(Donation::CATEGORIES),
                SelectFilter::make('payment_method')->options(Donation::PAYMENT_METHODS),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('downloadPaymentProof')
                    ->label('Proof')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->visible(fn (DonationRequest $record): bool => filled($record->payment_proof_path) && (auth()->user()?->canManageDonations() ?? false))
                    ->url(fn (DonationRequest $record): string => route('admin.donation-requests.proof', $record))
                    ->openUrlInNewTab(),
                // Confirmation turns the request into an official Donation.
                // It must follow a real account/cash/proof verification.
                Action::make('confirmPayment')
                    ->label('Confirm payment')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (DonationRequest $record): bool => $record->isPending() && (auth()->user()?->canManageDonations() ?? false))
                    ->modalHeading('Confirm donation payment')
                    ->modalDescription('Confirm only after checking the parish account, cash receipt, or submitted payment proof. This creates the official donation record.')
                    ->schema([
                        DatePicker::make('received_date')
                            ->label('Payment received date')
                            ->default(now())
                            ->required(),
                        Textarea::make('review_notes')
                            ->label('Confirmation note for donor')
                            ->helperText('Required. This message is saved with the donation and sent to the donor by SMS.')
                            ->rows(3)
                            ->required()
                            ->maxLength(300),
                    ])
                    ->action(function (DonationRequest $record, array $data): void {
                        $donation = app(DonationRequestReviewService::class)->approve(
                            $record,
                            auth()->user(),
                            $data['received_date'],
                            $data['review_notes'],
                        );

                        Notification::make()
                            ->title('Donation payment confirmed')
                            ->body("Receipt {$donation->receipt_number} has been created.")
                            ->success()
                            ->send();
                    }),
                // Rejection preserves the request for audit but intentionally
                // does not create a financial Donation record.
                Action::make('rejectPayment')
                    ->label('Not confirmed')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->visible(fn (DonationRequest $record): bool => $record->isPending() && (auth()->user()?->canManageDonations() ?? false))
                    ->requiresConfirmation()
                    ->modalHeading('Mark donation request as not confirmed')
                    ->modalDescription('No official donation record will be created. Explain the issue for parish staff reference.')
                    ->schema([
                        Textarea::make('review_notes')
                            ->label('Reason / staff note')
                            ->rows(3)
                            ->required()
                            ->maxLength(2000),
                    ])
                    ->action(function (DonationRequest $record, array $data): void {
                        app(DonationRequestReviewService::class)->reject(
                            $record,
                            auth()->user(),
                            $data['review_notes'],
                        );

                        Notification::make()
                            ->title('Donation request marked as not confirmed')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        $count = DonationRequest::query()->where('status', DonationRequest::STATUS_PENDING)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonationRequests::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canManageDonations() ?? false;
    }
}
