<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Category Item - {{ $category->kode }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 80%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f5f5f5; width: 150px; }
        .header { font-size: 18px; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">Detail Category Item</div>
    
    <table>
        <tr>
            <th>Kode</th>
            <td>{{ $category->kode }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>{{ $category->nama }}</td>
        </tr>
    </table>

    <h3>Master Items ({{ $category->masterItems->count() }})</h3>
    
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Harga Beli</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            @forelse($category->masterItems as $item)
            <tr>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jenis }}</td>
                <td>{{ number_format($item->harga_beli) }}</td>
                <td>{{ $item->supplier }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Tidak ada master items</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>