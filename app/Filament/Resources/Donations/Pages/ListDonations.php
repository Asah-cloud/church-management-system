<?php

namespace App\Filament\Resources\Donations\Pages;

use App\Filament\Resources\Donations\DonationResource;
use App\Filament\Resources\DonationAccounts\DonationAccountResource;
use App\Filament\Resources\DonationRequests\DonationRequestResource;
use App\Filament\Widgets\DonationsByCategoryChart;
use App\Filament\Widgets\DonationsByPaymentMethodChart;
use App\Filament\Widgets\DonationSummaryOverview;
use App\Models\Donation;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;

class ListDonations extends ListRecords
{
    protected static string $resource = DonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manageDonationAccountCards')
                ->label('Donation Account Cards')
                ->icon('heroicon-o-credit-card')
                ->color('gray')
                ->url(fn (): string => DonationAccountResource::getUrl('index')),
            Action::make('reviewDonationRequests')
                ->label('Donation Requests')
                ->icon('heroicon-o-banknotes')
                ->color('warning')
                ->url(fn (): string => DonationRequestResource::getUrl('index')),
            Action::make('downloadDonationReport')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->modalHeading('Download donations report')
                ->modalDescription('Choose optional filters for the PDF report.')
                ->schema([
                    DatePicker::make('from')->label('From'),
                    DatePicker::make('until')->label('To')->afterOrEqual('from'),
                    Select::make('category')
                        ->options(Donation::CATEGORIES)
                        ->placeholder('All categories'),
                    Select::make('payment_method')
                        ->label('Payment method')
                        ->options(Donation::PAYMENT_METHODS)
                        ->placeholder('All payment methods'),
                ])
                ->action(function (array $data) {
                    return redirect()->route(
                        'admin.reports.donations.download',
                        array_filter($data, fn ($value): bool => filled($value)),
                    );
                }),
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            DonationSummaryOverview::class,
            DonationsByCategoryChart::class,
            DonationsByPaymentMethodChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 2,
        ];
    }
}
