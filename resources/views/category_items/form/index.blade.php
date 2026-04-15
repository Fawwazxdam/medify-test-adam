@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('category-items')}}" class="btn btn-secondary">Kembali ke Daftar Category</a>
            </div>
            <div class="card">

                @if($method == 'new')
                <div class="card-header">Buat Category Item Baru</div>
                @else
                <div class="card-header">Edit Category Item</div>
                @endif

                <div class="card-body">
<form method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label>Nama Category</label>
                            <input type="text" class="form-control" name="nama" required value="{{ $category['nama'] ?? '' }}">
                        </div>

                        <!-- <div class="form-group mt-3">
                            <label>Master Items (Many-to-Many)</label>
                            <div class="row">
                                @foreach($masterItems as $item)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="master_items[]" 
                                            value="{{ $item->id }}" 
                                            {{ in_array($item->id, $selectedItems) ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $item->nama }} ({{ $item->kode }})</label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div> -->

                        <button class="btn btn-primary mt-3">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection