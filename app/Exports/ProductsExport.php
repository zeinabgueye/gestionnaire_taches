<?php

namespace App\Exports;
use Illuminate\Support\Enumerable;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    // Les lignes du fichier : tous les produits, avec leur catégorie
    public function collection(): Enumerable
    {
        return Product::with('category')->orderBy('id')->get();
    }

    // La première ligne : les titres des colonnes
    public function headings(): array
    {
        return ['ID', 'Nom', 'Description', 'Catégorie', 'Photo', 'Créé le'];
    }

    // Ce qu'on écrit dans chaque colonne, pour chaque produit
    public function map($product): array
    {
        return [
            $product->id,
            $product->nom,
            $product->description,
            $product->category->nom,
            $product->photo_url ?? 'Aucune photo',
            $product->created_at->format('d/m/Y H:i'),
        ];
    }
}