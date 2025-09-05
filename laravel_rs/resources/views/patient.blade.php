@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-account"></i>
        </span> Pasien
        </h3>
        
        <div class="d-flex justify-content-between align-items-center gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Data</button>
            
            <div class="dropdown">
                <button class="btn btn-gradient-primary dropdown-toggle" type="button" id="dropdownHospital" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Filter Rumah Sakit </button>
                <div class="dropdown-menu" aria-labelledby="dropdownHospital">
                    <a class="dropdown-item" data-hospital-id="all">Semua</a>
                    @foreach ($hospitals as $item)
                        <a class="dropdown-item" data-hospital-id="{{$item->id}}">{{$item->name}}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="patientTable">
                    <thead>
                        <tr>
                        <th> No </th>
                        <th> Rumah Sakit </th>
                        <th> Nama </th>
                        <th> Alamat </th>
                        <th> Telepon </th>
                        <th> Aksi </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($patients as $item)
                            <tr>
                                <td> {{$loop->iteration}} </td>
                                <td> {{$item->hospital ? $item->hospital->name : '-'}} </td>
                                <td> {{$item->name}} </td>
                                <td> {{$item->address}} </td>
                                <td> {{$item->phone}} </td>
                                <td> 
                                    <button class="btn btn-sm btn-primary edit-btn" data-id="{{$item->id}}">Edit</button> 
                                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{$item->id}}">Delete</button>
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
                <h1 class="modal-title fs-5" id="editModalLabel">Edit Pasien</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editHospital">
                    <div class="mb-3">
                        <label for="selectHospital" class="form-label">Rumah Sakit</label>
                        <select class="form-select" id="selectHospital" name="hospital_id">
                            <option value="">Pilih Rumah Sakit</option>
                            @foreach ($hospitals as $hospital)
                                <option value="{{$hospital->id}}">{{$hospital->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="patientName" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="patientName" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="patientAddress" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="patientAddress" name="address">
                    </div>
                    <div class="mb-3">
                        <label for="patientPhone" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="patientPhone" name="phone">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="saveEditPatient">Simpan</button>
            </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addModalLabel">Tambah Pasien</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addPatient">
                    <div class="mb-3">
                        <label for="addSelectHospital" class="form-label">Rumah Sakit</label>
                        <select class="form-select" id="addSelectHospital" name="hospital_id">
                            <option value="">Pilih Rumah Sakit</option>
                            @foreach ($hospitals as $hospital)
                                <option value="{{$hospital->id}}">{{$hospital->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="addPatientName" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="addPatientName" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="addPatientAddress" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="addPatientAddress" name="address">
                    </div>
                    <div class="mb-3">
                        <label for="addPatientPhone" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="addPatientPhone" name="phone">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="saveAddPatient">Simpan</button>
            </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .dropdown-item {
            cursor: pointer;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{asset('js/sweetalert2@11.js')}}"></script>
    <script>
        $(document).ready(function() {
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            var currentEditId = null;
            var currFilterHospitalId = null;

            function assignDataEvents(){
                $('.edit-btn').on('click', function() {
                    var id = $(this).data('id');
                    currentEditId = id;
                    // Fetch hospital data
                    $.get('/patients/' + id, function(data) {
                        $('#selectHospital').val(data.hospital_id);
                        $('#patientName').val(data.name);
                        $('#patientAddress').val(data.address);
                        $('#patientPhone').val(data.phone);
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
                                url: '/patients/' + id,
                                type: 'POST',
                                data: {
                                    _method: 'DELETE',
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    ajaxData(currFilterHospitalId ? '/ajax/patients?hospital_id=' + currFilterHospitalId : '/ajax/patients');
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: 'Data pasien berhasil dihapus.',
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                }
                            });
                        }
                    });
                });
            }

            function ajaxData(url = '/ajax/patients') {
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(data) {
                        var tbody = $('#patientTable tbody');
                        tbody.empty();
                        data.forEach(function(item, index) {
                            var row = '<tr>' +
                                '<td>' + (index + 1) + '</td>' +
                                '<td>' + item.hospital.name + '</td>' +
                                '<td>' + item.name + '</td>' + 
                                '<td>' + item.address + '</td>' +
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

            assignDataEvents();

            $('#saveAddPatient').on('click', function() {
                var formData = {
                    hospital_id: $('#addSelectHospital').val(),
                    name: $('#addPatientName').val(),
                    address: $('#addPatientAddress').val(),
                    phone: $('#addPatientPhone').val(),
                    _token: '{{ csrf_token() }}'
                };
                
                $.post('/patients', formData, function(response) {
                    ajaxData();
                    $('#addModal').modal('hide');

                    // show swal success
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data pasien berhasil ditambahkan',
                        timer: 1500,
                        showConfirmButton: false
                    });
                });
            });

            $('#saveEditPatient').on('click', function() {
                var formData = {
                    hospital_id: $('#selectHospital').val(),
                    name: $('#patientName').val(),
                    address: $('#patientAddress').val(),
                    phone: $('#patientPhone').val(),
                    _method: 'PUT',
                    _token: '{{ csrf_token() }}'
                };
                $.post('/patients/' + currentEditId, formData, function(response) {
                    ajaxData(currFilterHospitalId ? '/ajax/patients?hospital_id=' + currFilterHospitalId : '/ajax/patients');
                    editModal.hide();

                    // show swal success
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data pasien berhasil diupdate',
                        timer: 1500,
                        showConfirmButton: false
                    });
                });
            });

            // Filter by hospital with ajax, change table data
            $('.dropdown-item').on('click', function() {
                var hospitalId = $(this).data('hospital-id');
                var url = '/ajax/patients';

                // set text dropdown
                var hospitalName = $(this).text();
                $('#dropdownHospital').text('Filter: ' + hospitalName);

                if(hospitalId) {
                    url += '?hospital_id=' + hospitalId;
                }

                currFilterHospitalId = hospitalId;

                ajaxData(url);
            });
        });
    </script>
@endpush