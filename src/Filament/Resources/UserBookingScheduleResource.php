<?php

namespace Fibook\Filament\Resources;

use Fibook\Filament\Resources\UserBookingScheduleResource\Pages;
use Fibook\Models\UserBookingSchedule;
use DateTimeZone;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class UserBookingScheduleResource extends Resource
{
    protected static ?string $model = UserBookingSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('User')
                    ->options(function() {
                        $model = config('fibook.user_model');
                        return $model::all()->pluck('name', 'id');
                    })
                    ->required(),
                Forms\Components\Select::make('timezone')
                    ->label('Timezone')
                    ->options(function() {
                        $timezones = [];
                        foreach (DateTimeZone::listIdentifiers(config('fibook.admin.timezonesList')) as $tz) {
                            $timezones[$tz] = $tz;
                        }
                        return $timezones;
                    })
                    ->default(config('fibook.admin.preselectedTimezone'))
                    ->afterStateHydrated(function (Forms\Components\Select $component, ?string $state) {
                        if ($state === null) {
                            $component->state(config('fibook.admin.preselectedTimezone'));
                        }
                    })
                    ->selectablePlaceholder(false)
                    ->live(onBlur: true)
                    ->required(),
                Forms\Components\DatePicker::make('active_from')
                    ->required()
                    ->default(now()),
                Forms\Components\DatePicker::make('active_until')
                    ->required(),
                Forms\Components\TextInput::make('buffer_between_bookings')
                    ->required()
                    ->integer()
                    ->step(5)
                    ->postfix('min')
                    ->default(config('fibook.admin.slots.buffer_between_bookings'))
                    ->hint('Buffer time before/after a reservation'),
                Forms\Components\TextInput::make('buffer_next_booking')
                    ->label('Earliest booking after')
                    ->required()
                    ->integer()
                    ->step(5)
                    ->postfix('min')
                    ->default(config('fibook.admin.slots.earliest_booking_after'))
                    ->hint('Buffer time for the next available booking slot'),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
                Repeater::make('Weekly Schedule')
                ->columnSpanFull()
                ->collapsed()
                ->relationship('weeklySchedule')
                ->reorderable(false)
                ->deletable(false)
                ->addable(false)
                ->itemLabel(function (array $state): HtmlString {
                    if ($state['is_active'] ?? false) {
                        $style = 'background: aquamarine;';
                    } else {
                        $style = 'background: indianred;';
                    }
                    return new HtmlString($state['day'] . '
                        <span class="rounded-full inline-block" style="width:10px; height:10px; '.$style.'"></span>
                    ');
                })
                ->orderColumn('id')
                ->reorderable(false)
                ->schema([
                    Toggle::make('is_active')
                    ->label(__('Active')),
                    TextInput::make('day')
                    ->readOnly(),

                    Repeater::make('slots')
                    ->relationship('dailySlots')
                    ->schema([
                        Toggle::make('is_active')
                        ->label(__('Active')),
                        TimePicker::make('slot')
                        ->timezone(function($livewire) {
                            return $livewire->data['timezone'] ?? null;
                        })
                        ->hiddenLabel()
                        ->native(false)
                        ->seconds(false)
                        ->minutesStep(15),
                    ])
                    ->grid(4)
                    ->reorderable(false)
                    ->deletable(false)
                    ->addable(false)
                    ->default(function(Get $get) {
                        $start = now()->setTimeFromTimeString(config('fibook.admin.slots.start_time'));
                        $end = now()->setTimeFromTimeString(config('fibook.admin.slots.end_time'));
                        $slots = [];
                        $interval = config('fibook.admin.slots.interval');
                        while ($start->lte($end)) {
                            $slots[] = [
                                'is_active' => false,
                                'slot' => (string) $start->seconds(0),
                            ];
                            $start->addMinutes($interval);
                        }
                        return $slots;
                    })
                ])
                ->default(function() {
                    $days = [];
                    foreach (config('fibook.admin.days') as $day) {
                        $days[] = [
                            'day' => __($day),
                            'is_active' => false,
                        ];
                    }

                    return $days;
                }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('active_from')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('active_until')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('buffer_between_bookings')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('buffer_next_booking')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('activeDays.day')
                ->badge()

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserBookingSchedules::route('/'),
            'create' => Pages\CreateUserBookingSchedule::route('/create'),
            'edit' => Pages\EditUserBookingSchedule::route('/{record}/edit'),
        ];
    }
}
