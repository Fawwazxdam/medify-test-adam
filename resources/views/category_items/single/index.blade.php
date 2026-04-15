@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-group mb-2">
                <a href="{{url('category-items')}}" class="btn btn-secondary">Kembali ke Daftar Category</a>
                <a class="btn btn-primary" href="{{ url('category-items/export-pdf/'.$category->id) }}" target="_blank">Export ke PDF</a>
                <!-- <a class="btn btn-success" href="{{ url('category-items/download-pdf/'.$category->id) }}">Download PDF</a> -->
            </div>
            <div class="card">
                <div class="card-header">Detail Category: {{ $category->nama }}</div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="150">Kode</th>
                            <td>{{ $category->kode }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $category->nama }}</td>
                        </tr>
                    </table>

                    <h5 class="mt-4">Master Items ({{ $category->masterItems->count() }})</h5>
                    <table class="table table-striped mt-2">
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
                                <td colspan="5" class="text-center">Tidak ada master items</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection