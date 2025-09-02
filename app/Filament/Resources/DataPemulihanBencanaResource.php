<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DataPemulihanBencanaResource\Pages;
use App\Filament\Resources\DataPemulihanBencanaResource\RelationManagers;
use App\Models\DataPemulihanBencana;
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

class DataPemulihanBencanaResource extends Resource
{
    protected static ?string $model = DataPemulihanBencana::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('nama_drc')
                        ->label('Masukan Report DRC')
                        ->options([
                            'Report Monitoring Pusat Pemulihan Bencana' => 'Report Monitoring Pusat Pemulihan Bencana',
                        ])    
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Masukan Report DRC'),
                 FileUpload::make('pdfDrc')
                        ->directory('pdfDrc') // folder penyimpanan di storage/app/public/gambarTrx
                        ->label('Upload PDF Report DRC')
                        ->maxSize(5120) // maksimal 5MB
                        ->placeholder('Unggah PDF Report DRC')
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
                

                TextInput::make('trx_drc')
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

                TextInput::make('data_mimix')
                        ->label('Masukan Report Data MIMIX')
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Masukkan Report Data MIMIX'), 
                FileUpload::make('gambarMimix')
                        ->directory('gambarMimix') // folder penyimpanan di storage/app/public/gambarTrx
                        ->label('Upload Foto Jika Ada Error Data MIMIX')
                        ->maxSize(5120) // maksimal 5MB
                        ->placeholder('Unggah Foto Data MIMIX')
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

                TextInput::make('att_core')
                        ->label('Attention Perangkat dan Tindak Lanjut pada Ruang Rak Core Banking ')
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Attention Perangkat dan Tindak Lanjut pada Ruang Rak Core Banking '), 

                TextInput::make('att_samsat')
                        ->label('Attention Perangkat dan Tindak Lanjut pada Ruang Rak Samsat ')
                        ->required()
                        ->columnSpan(1) // kolom span 1
                        ->placeholder('Attention Perangkat dan Tindak Lanjut pada Ruang Rak Samsat'), 

                DateTimePicker::make('tgl_drc')
                        ->required()
                        ->seconds(false)
                        ->columnSpan(1) // kolom span 1
                        ->label('Tanggal Monitoring DRC')
                        ->placeholder('Masukkan Tanggal Monitoring DRC'), 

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
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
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
            'index' => Pages\ListDataPemulihanBencanas::route('/'),
            'create' => Pages\CreateDataPemulihanBencana::route('/create'),
            'edit' => Pages\EditDataPemulihanBencana::route('/{record}/edit'),
        ];
    }
}
