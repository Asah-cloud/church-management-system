<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\Member;
use App\Rules\InternationalPhoneNumber;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->columns(2)
                    ->components([
                        TextInput::make('parish_id')
                            ->label('Parish ID')
                            ->disabled() // auto-generated, never manually edited
                            ->dehydrated(false) // don't send this field on save, since it's disabled
                            ->visibleOn('edit'), // only show it once a member already exists (has an ID)

                        TextInput::make('global_member_id')
                            ->label('System Member ID')
                            ->disabled()
                            ->dehydrated(false)
                            ->visibleOn('edit'),

                        TextInput::make('first_name')
                            ->required(),
                        TextInput::make('other_name')
                            ->label('Other Name'),
                        TextInput::make('surname')
                            ->required(),

                        Select::make('gender')
                            ->options(['male' => 'Male', 'female' => 'Female']),
                        DatePicker::make('date_of_birth'),
                        TextInput::make('nationality'),
                        Select::make('marital_status')
                            ->options([
                                'single' => 'Single',
                                'married' => 'Married',
                                'divorced' => 'Divorced',
                                'widowed' => 'Widowed',
                            ]),

                        TextInput::make('occupation'),
                        TextInput::make('profession'),
                    ]),

                Section::make('Contact Information')
                    ->columns(2)
                    ->components([
                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->rules([new InternationalPhoneNumber])
                            ->helperText('Ghana: 024 123 4567. Other countries: start with + or 00.'),
                        TextInput::make('alternative_phone')
                            ->label('Alternative Phone')
                            ->tel()
                            ->rules([new InternationalPhoneNumber])
                            ->helperText('Optional; must be different from the primary phone.'),
                        TextInput::make('email')
                            ->label('Email Address')
                            ->email(),
                        TextInput::make('gps_address')
                            ->label('GPS Address')
                            ->helperText('e.g. Ghana Post GPS code'),
                        Textarea::make('address')
                            ->label('Residential Address')
                            ->columnSpanFull(),
                    ]),

                Section::make('Church Information')
                    ->columns(2)
                    ->components([
                        DatePicker::make('join_date')
                            ->label('Date Joined Parish'),
                        Select::make('scc')
                            ->label('Small Christian Community (SCC)')
                            ->options(Member::SCC_OPTIONS)
                            ->required()
                            ->helperText('One SCC only. Changing it assigns a Parish ID in that SCC sequence.'),
                        TextInput::make('mass_centre')
                            ->label('Mass Centre'),
                        TextInput::make('home_station')
                            ->label('Home Station'),
                        Toggle::make('is_baptized')
                            ->label('Baptized'),
                        Toggle::make('is_confirmed')
                            ->label('Confirmed'),
                        Toggle::make('first_holy_communion')
                            ->label('First Holy Communion'),
                        Select::make('church_marriage_status')
                            ->label('Marriage Status in Church')
                            ->options([
                                'not_married' => 'Not Married',
                                'married_in_church' => 'Married in Church',
                                'married_outside_church' => 'Married Outside Church (Needs Blessing)',
                                'widowed' => 'Widowed',
                                'separated' => 'Separated',
                            ]),
                        DatePicker::make('date_of_marriage'),
                    ]),
                
                    Section::make('Family Information')
                        ->columns(2)
                        ->components([
                            TextInput::make('father_name')
                                ->label("Father's Name"),
                            TextInput::make('mother_name')
                                ->label("Mother's Name"),
                            TextInput::make('spouse_name')
                                ->label('Spouse'),
                            TextInput::make('number_of_children')
                                ->numeric(),
                            Textarea::make('children_names')
                                ->label("Children's Names")
                                ->helperText('One name per line, or comma-separated.')
                                ->columnSpanFull(),
                            TextInput::make('emergency_contact_name')
                                ->label('Emergency Contact'),
                            TextInput::make('emergency_contact_relationship')
                                ->label('Relationship'),
                            TextInput::make('emergency_contact_phone')
                                ->label('Emergency Phone')
                                ->tel(),
                        ]),

                Section::make('Membership Details')
                    ->columns(2)
                    ->components([
                        Select::make('membership_status')
                            ->options([
                                'visitor' => 'Visitor',
                                'new_convert' => 'New Convert',
                                'member' => 'Member',
                                'inactive' => 'Inactive',
                            ])
                            ->required()
                            ->default('visitor'),

                        FileUpload::make('photo')
                            ->label('Digital Photograph')
                            ->image()
                            ->disk('public')
                            ->directory('members/photos')
                            ->avatar() // circular preview, fitting for a profile photo
                            ->columnSpanFull(),

                        Textarea::make('notes')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
