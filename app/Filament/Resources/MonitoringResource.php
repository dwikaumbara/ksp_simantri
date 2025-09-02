<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MonitoringResource\Pages;
use App\Filament\Resources\MonitoringResource\RelationManagers;
use App\Models\Monitoring;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;



class MonitoringResource extends Resource
{
    protected static ?string $model = Monitoring::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2) // form jadi 2 kolom
                ->schema([
                    Select::make('nama_npm')
                        ->label('Down NPM')
                        ->options([
                            'Hasil Pemantuan Sistem NPM' => 'Hasil Pemantuan Sistem NPM',
                        ])    
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Masukkan Down NPM'),
                    FileUpload::make('gambarNpm')
                        ->directory('gambarNpm') // folder penyimpanan di storage/app/public/thumbnails
                        ->label('Down NPM')
                        ->required()
                        ->maxSize(5120) // maksimal 5MB
                        ->placeholder('Unggah Foto / PDF NPM')
                        ->columnSpan(1) // kolom span 1
                        ->imageEditor() // resize/ crop
                        ->extraAttributes(['class' => 'w-1/2 h-64']) // Tailwind untuk width & height
                        ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/jpg',
                        'image/gif',
                        'application/pdf',
                    ])
                    ->downloadable()
                    ->openable(),

                    Select::make('nama_sam')
                        ->label('Down SAM')
                        ->options([
                            'Hasil Pemantuan Sistem SAM' => 'Hasil Pemantuan Sistem SAM',
                        ])    
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Masukkan Down SAM'),
                    FileUpload::make('gambarSam')
                        ->directory('gambarSam') // folder penyimpanan di storage/app/public/thumbnails
                        ->label('Down SAM')
                        ->required()
                        ->maxSize(5120) // maksimal 5MB
                        ->placeholder('Unggah Foto / PDF SAM')
                        ->columnSpan(1) // kolom span 1
                        ->imageEditor() // resize/ crop
                        ->extraAttributes(['class' => 'w-1/2 h-64']) // Tailwind untuk width & height
                        ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/jpg',
                        'image/gif',
                        'application/pdf',
                    ])
                    ->downloadable()
                    ->openable(),

                    Select::make('nama_emx')
                        ->label('EMX')
                        ->options([
                            'Hasil Pemantuan Sistem EMX' => 'Hasil Pemantuan Sistem EMX',
                        ])    
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Masukkan Status EMX'),
                    FileUpload::make('gambarEmx')
                        ->directory('gambarEmx') // folder penyimpanan di storage/app/public/thumbnails
                        ->label('EMX')
                        ->required()
                        ->maxSize(5120) // maksimal 5MB
                        ->placeholder('Unggah Foto / PDF EMX')
                        ->columnSpan(1) // kolom span 1
                        ->imageEditor() // resize/ crop
                        ->extraAttributes(['class' => 'w-1/2 h-64']) // Tailwind untuk width & height
                        ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/jpg',
                        'image/gif',
                        'application/pdf',
                    ])
                    ->downloadable()
                    ->openable(),
                    

                    TextInput::make('nama_trx')
                        ->label('Transaksi')
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Masukkan Transaksi'), 
                    FileUpload::make('gambarTrx')
                        ->directory('gambarTrx') // folder penyimpanan di storage/app/public/gambarTrx
                        ->label('Upload Foto Transaksi Jika Ada Gagal/Pending')
                        ->maxSize(5120) // maksimal 5MB
                        ->placeholder('Unggah Foto / PDF Transaksi')
                        ->columnSpan(1) // kolom span 1
                        ->imageEditor() // resize/ crop
                        ->extraAttributes(['class' => 'w-1/2 h-64']) // Tailwind untuk width & height
                        ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/jpg',
                        'image/gif',
                        'application/pdf',
                    ])
                    ->downloadable()
                    ->openable(),
                        
                    DateTimePicker::make('tgl_monit')
                        ->required()
                        ->seconds(false)
                        ->label('Tanggal Monitoring')
                        ->placeholder('Masukkan Tanggal Monitoring'),  

                    Select::make('user_pegawai')
                        ->label('User Pegawai')
                        ->options([
                            'pegawai 1' => 'Pegawai 1',
                            'pegawai 2' => 'Pegawai 2',
                            'pegawai 3' => 'Pegawai 3',
                            'pegawai 4' => 'Pegawai 4',
                            'pegawai 5' => 'Pegawai 5',
                            
                        ])    
                        ->required()
                        ->placeholder('Pilih User Pegawai'),
                 ]),   
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_npm')
                    ->label('Down NPM')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('gambarNpm')
                    ->label('Gambar NPM')
                    ->rounded(),
                Tables\Columns\TextColumn::make('gambarNpm')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('gambarNpm')
                    ->label('Gambar NPM')
                    ->url(fn ($record) => \Storage::url($record->gambarNpm), true) // link untuk buka file
                    ->openUrlInNewTab(),

                TextColumn::make('nama_sam')
                    ->label('Down SAM')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('gambarSam')
                    ->label('Gambar SAM')
                    ->rounded(),
                Tables\Columns\TextColumn::make('gambarSam')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('gambarSam')
                    ->label('Gambar SAM')
                    ->url(fn ($record) => \Storage::url($record->gambarSam), true) // link untuk buka file
                    ->openUrlInNewTab(),

                TextColumn::make('nama_emx')
                    ->label('EMX')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('gambarEmx')
                    ->label('Gambar EMX')
                    ->rounded(),
                Tables\Columns\TextColumn::make('gambarEmx')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('gambarEmx')
                    ->label('Gambar EMX')
                    ->url(fn ($record) => \Storage::url($record->gambarEmx), true) // link untuk buka file
                    ->openUrlInNewTab(),

                TextColumn::make('tgl_monit')
                    ->label('Tanggal Monitoring')
                    ->dateTime('d/m/Y H:i')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama_trx')
                    ->label('Transaksi')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('gambarTrx')
                    ->label('Gambar Transaksi')
                    ->rounded(),
                Tables\Columns\TextColumn::make('gambarTrx')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('gambarTrx')
                    ->label('Gambar Transaksi')
                    ->url(fn ($record) => \Storage::url($record->gambarTrx), true) // link untuk buka file
                    ->openUrlInNewTab(),

                TextColumn::make('user_pegawai')    
                    ->label('User Pegawai')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                    
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListMonitorings::route('/'),
            'create' => Pages\CreateMonitoring::route('/create'),
            'edit' => Pages\EditMonitoring::route('/{record}/edit'),
        ];
    }
}
