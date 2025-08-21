<?php

namespace App\Filament\Resources\Customers\Schemas;

use App\Models\Currency;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Config;
use Filament\Forms\Components\TextInput;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company')
                    ->required(),
                TextInput::make('vat_number')
                    ->default(null),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                Select::make('currency_id')->options(function () {
                    return Currency::select('id', 'code', 'name', 'symbol')->get()->mapWithKeys(function ($currency) {
                        return [
                            $currency->id => $currency->code . " ($currency->symbol)"
                        ];
                    });
                })
                    ->searchable()
                    ->preload(),
                Select::make('language')->options(function () {
                    $locales = [];
                    foreach (config("locale.label") as $locale => $label) {
                        $locales += [$locale => $label['name']];
                    }
                    return $locales;
                })
                    ->searchable()
                    ->preload(),
                Select::make('group_id')->relationship('group', 'name')
                    ->default(null)
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required()
                            ->label(__('Group Name'))
                            ->default(null),
                    ]),
                TextInput::make('website')
                    ->default(null),
                TextInput::make('address')
                    ->default(null),
                TextInput::make('city')
                    ->default(null),
                TextInput::make('state')
                    ->default(null),
                TextInput::make('zip_code')
                    ->default(null),
                TextInput::make('country')
                    ->default(null),
            ]);
    }
}
