<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Master Item - {{ $item->kode }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f5f5f5; width: 150px; }
        .header { font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        .badge { background-color: #0d6efd; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">Detail Master Item</div>
    
    <table>
        <tr>
            <th>Kode</th>
            <td>{{ $item->kode }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>{{ $item->nama }}</td>
        </tr>
        <tr>
            <th>Harga Beli</th>
            <td>{{ number_format($item->harga_beli) }}</td>
        </tr>
        <tr>
            <th>Laba (%)</th>
            <td>{{ $item->laba }}%</td>
        </tr>
        <tr>
            <th>Harga Jual</th>
            <td>{{ number_format($item->harga_beli + ($item->harga_beli * $item->laba / 100)) }}</td>
        </tr>
        <tr>
            <th>Supplier</th>
            <td>{{ $item->supplier }}</td>
        </tr>
        <tr>
            <th>Jenis</th>
            <td>{{ $item->jenis }}</td>
        </tr>
        <tr>
            <th>Category Items</th>
            <td>
                @forelse($item->categoryItems as $cat)
                    <span class="badge">{{ $cat->nama }} ({{ $cat->kode }})</span>
                @empty
                    -
                @endforelse
            </td>
        </tr>
    </table>
</body>
</html>