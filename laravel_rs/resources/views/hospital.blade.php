@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Rumah Sakit
        </h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Data</button>
    </div>
    <div class="row">
        <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="hospitalTable">
                    <thead>
                        <tr>
                        <th> No </th>
                        <th> Nama </th>
                        <th> Alamat </th>
                        <th> Email </th>
                        <th> Telepon </th>
                        <th> Aksi </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hospitals as $item)
                            <tr>
                                <td> {{$loop->iteration}} </td>
                                <td> {{$item->name}} </td>
                                <td> {{$item->address}} </td>
                                <td> {{$item->email}} </td>
                                <td> {{$item->phone}} </td>
                                <td> 
                                    <button class="btn btn-sm btn-primary edit-btn" data-id="{{$item->id}}">Edit</button> 
                                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{$item->id}}">Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editModalLabel">Edit Rumah Sakit</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editHospital">
                    <div class="mb-3">
                        <label for="hospitalName" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="hospitalName" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="hospitalAddress" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="hospitalAddress" name="address">
                    </div>
                    <div class="mb-3">
                        <label for="hospitalEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="hospitalEmail" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="hospitalPhone" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="hospitalPhone" name="phone">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="saveEditHospital">Simpan</button>
            </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addModalLabel">Tambah Rumah Sakit</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addHospital">
                    <div class="mb-3">
                        <label for="addHospitalName" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="addHospitalName" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="addHospitalAddress" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="addHospitalAddress" name="address">
                    </div>
                    <div class="mb-3">
                        <label for="addHospitalEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="addHospitalEmail" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="addHospitalPhone" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="addHospitalPhone" name="phone">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="saveAddHospital">Simpan</button>
            </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{asset('js/sweetalert2@11.js')}}"></script>
    <script>
        $(document).ready(function() {
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            var currentEditId = null;

            function assignDataEvents() {
                $('.edit-btn').on('click', function() {
                    var id = $(this).data('id');
                    currentEditId = id;
                    // Fetch hospital data
                    $.get('/hospitals/' + id, function(data) {
                        $('#hospitalName').val(data.name);
                        $('#hospitalAddress').val(data.address);
                        $('#hospitalEmail').val(data.email);
                        $('#hospitalPhone').val(data.phone);
                        editModal.show();
                    });
                });
                
                $('.delete-btn').on('click', function() {
                    // confirm with swal
                    var id = $(this).data('id');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '/hospitals/' + id,
                                type: 'POST',
                                data: {
                                    _method: 'DELETE',
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    ajaxData();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: 'Data Rumah Sakit berhasil dihapus.',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                }
                            });
                        }
                    });
                });
            }

            assignDataEvents();

            function ajaxData(url = '/ajax/hospitals') {
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(data) {
                        var tbody = $('#hospitalTable tbody');
                        tbody.empty();
                        data.forEach(function(item, index) {
                            var row = '<tr>' +
                                '<td>' + (index + 1) + '</td>' +
                                '<td>' + item.name + '</td>' +
                                '<td>' + item.address + '</td>' +
                                '<td>' + item.email + '</td>' +
                                '<td>' + item.phone + '</td>' +
                                '<td>' +
                                '<button class="btn btn-sm btn-primary edit-btn" data-id="' + item.id + '">Edit</button> ' +
                                '<button class="btn btn-sm btn-danger delete-btn" data-id="' + item.id + '">Delete</button>' +
                                '</td>' +
                                '</tr>';
                            tbody.append(row);
                        });

                        assignDataEvents();
                    }
                });
            }

            $('#saveEditHospital').on('click', function() {
                var formData = {
                    name: $('#hospitalName').val(),
                    address: $('#hospitalAddress').val(),
                    email: $('#hospitalEmail').val(),
                    phone: $('#hospitalPhone').val(),
                    _method: 'PUT',
                    _token: '{{ csrf_token() }}'
                };
                $.post('/hospitals/' + currentEditId, formData, function(response) {
                    ajaxData();
                    $('#hospitalName').val('');
                    $('#hospitalAddress').val('');
                    $('#hospitalEmail').val('');
                    $('#hospitalPhone').val('');
                    currentEditId = null;
                    editModal.hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data Rumah Sakit berhasil diupdate',
                        timer: 1500,
                        showConfirmButton: false
                    });
                });
            });

            $('#saveAddHospital').on('click', function() {
                var formData = {
                    name: $('#addHospitalName').val(),
                    address: $('#addHospitalAddress').val(),
                    email: $('#addHospitalEmail').val(),
                    phone: $('#addHospitalPhone').val(),
                    _token: '{{ csrf_token() }}'
                };
                $.post('/hospitals', formData, function(response) {
                    ajaxData();

                    $('#addHospitalName').val('');
                    $('#addHospitalAddress').val('');
                    $('#addHospitalEmail').val('');
                    $('#addHospitalPhone').val('');

                    $('#addModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data Rumah Sakit berhasil ditambahkan',
                        timer: 1500,
                        showConfirmButton: false
                    });
                });
            });
        });
    </script>
@endpush