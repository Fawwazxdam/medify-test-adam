@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-group mb-2">
                <a href="{{url('category-items/form/new')}}" class="btn btn-secondary">+ Category Items Baru</a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Category Items</div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label>Kode</label>
                            <input type="text" id="filter-kode" class="form-control" placeholder="Kode">
                        </div>
                        <div class="col-md-3">
                            <label>Nama</label>
                            <input type="text" id="filter-nama" class="form-control" placeholder="Nama">
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button class="btn btn-primary form-control" onclick="getData()">Cari</button>
                        </div>
                    </div>

                    <table id="table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getData()
    })

    function getData(){
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("category-items/search")}}',
            dataType: 'json',
            data: 'kode=' + filter_kode + '&nama=' + filter_nama,
            success: function(results) {
                var data = results.data

                $.each(data, function(index, item) {
                    var html = `
                        <a href="{{url('category-items/view/')}}/` + item.id + `" class="btn btn-sm btn-info">View</a>
                        <a href="{{url('category-items/form/edit/')}}/` + item.id + `" class="btn btn-sm btn-warning">Edit</a>
                        <a href="{{url('category-items/delete/')}}/` + item.id + `" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    `

                    dataTableObj.row.add([
                        item.kode,
                        item.nama,
                        html
                    ]).draw(true);
                });
            },
            error: function(xhr, textStatus, errorThrown) {
                alert('Terjadi kesalahan server')
            }
        })
    }
</script>
@endsection