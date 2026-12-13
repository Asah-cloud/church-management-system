<?php

namespace App\Filament\Resources\DonationRequests\Pages;

use App\Filament\Resources\DonationRequests\DonationRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListDonationRequests extends ListRecords
{
    protected static string $resource = DonationRequestResource::class;
}
