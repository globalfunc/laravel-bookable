<?php

namespace Fibook\Filament\Resources;

use Fibook\Enums\ReservationStatus;
use Fibook\Filament\Resources\BookingReservationResource\Pages;
use Fibook\Models\BookingReservation;
use Filament\Forms;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;

class BookingReservationResource extends Resource
{
    protected static ?string $model = BookingReservation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make([
                    Forms\Components\TextInput::make('name')
                    ->readOnly(),
                ])
                ->relationship('user'),
                Group::make([
                    Forms\Components\TextInput::make('bookableTitle')
                    ->formatStateUsing(fn ($state, $record) => $record->bookable_title)
                    ->readOnly(),
                ])
                ->relationship('bookable'),
                Forms\Components\TextInput::make('bookable_type')
                    ->readOnly()
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('from')
                    ->readOnly()
                    ->required(),
                Forms\Components\DateTimePicker::make('to')
                    ->readOnly()
                    ->required(),
                Forms\Components\TextInput::make('duration')
                    ->postfix('min')
                    ->readOnly(),
                Select::make('status')
                ->allowHtml()
                ->native(false)
                ->options(function(){
                    return array_reduce(ReservationStatus::cases(), function (array $carry, $case): array {
                    $carry[$case?->value ?? $case->name] = sprintf(
                        '<span class="fi-ta-text-item-label text-sm leading-6 text-custom-600 dark:text-custom-400"
                               style="--c-400:var(--%s-400);--c-600:var(--%s-600);">%s</span>',
                        $case->getColor(),
                        $case->getColor(),
                        $case->getLabel()
                    );

                    return $carry;
                }, []);
                })
                ->disabled(),
                Forms\Components\TextInput::make('details.reservee.timezone')
                    ->readOnly(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('bookable.bookable_title')
                    ->sortable(),
                Tables\Columns\TextColumn::make('bookable_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->sortable(),
                Tables\Columns\TextColumn::make('period')
                    ->getStateUsing(function($record) {
                        return sprintf(
                            '%s (%s-%s)',
                            $record->from->format('M j Y'),
                            $record->from->format('H:i'),
                            $record->to->format('H:i')
                        );
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->numeric()
                    ->sortable()
                     ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('Confirm')
                    ->label('Confirm')
                    ->modalHeading('Confirm the booking')
                    ->requiresConfirmation()
                    ->visible(fn (BookingReservation $record): bool => $record->canBeConfirmed())
                    ->action(function (BookingReservation $record, Action $action) {
                        $record->confirm();
                        $action->success();
                    })
                    ->successNotificationTitle(__('Reservation confirmed'))
                    ->color('success')
                    ->icon('heroicon-o-check-circle'),
                Action::make('Cancel')
                    ->label('Cancel')
                    ->modalHeading('Cancel the booking')
                    ->requiresConfirmation()
                    ->visible(fn (BookingReservation $record): bool => $record->canBeCanceled())
                     ->action(function (BookingReservation $record, Action $action) {
                        $record->cancel();
                        $action->success();
                    })
                    ->successNotificationTitle(__('Reservation cancelled'))
                    ->color('danger')
                    ->icon('heroicon-o-x-circle'),
            ], position: ActionsPosition::BeforeColumns)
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
            'index' => Pages\ListBookingReservations::route('/'),
            'create' => Pages\CreateBookingReservation::route('/create'),
            'edit' => Pages\EditBookingReservation::route('/{record}/edit'),
        ];
    }

    public static function canCreate() : bool
    {
        return false;
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->confirmBookingAction(),
        ];
    }
}
