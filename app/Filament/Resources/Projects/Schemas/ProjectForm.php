<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título del Proyecto')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(4)
                    ->columnSpanFull(),

                Select::make('category')
                    ->label('Categoría')
                    ->options([
                        'Hotelería'     => 'Hotelería',
                        'Residencial'   => 'Residencial',
                        'Corporativo'   => 'Corporativo',
                        'Personalizado' => 'Personalizado',
                    ])
                    ->required()
                    ->default('Hotelería'),

                Select::make('status')
                    ->label('Estado')
                    ->options([
                        'completado'  => 'Completado',
                        'en-progreso' => 'En Progreso',
                    ])
                    ->required()
                    ->default('completado'),

                Toggle::make('is_featured')
                    ->label('Proyecto Destacado')
                    ->default(false),

                TextInput::make('url')
                    ->label('Enlace / Referencia')
                    ->url()
                    ->prefix('https://'),

                FileUpload::make('image_path')
                    ->label('Imagen del Proyecto')
                    ->image()
                    ->directory('projects')
                    ->imageEditor()
                    ->columnSpanFull(),

                TagsInput::make('tags')
                    ->label('Etiquetas')
                    ->placeholder('Añadir etiqueta...')
                    ->columnSpanFull(),
            ]);
    }
}
