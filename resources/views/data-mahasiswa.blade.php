@extends('template.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Data Mahasiswa</h4>
                         <a href="{{ route('form.mahasiswa') }}" class="btn btn-primary btn-rounded waves-effect waves-light"> Tambah Data</a>

                    </div>

                    <div id="datatable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">

                        <div class="row">
                            <div class="col-sm-12 col-md-6">
                                <div class="dataTables_length">
                                    <label>
                                        Tampilkan
                                        <select
                                            class="custom-select custom-select-sm form-control form-control-sm form-select form-select-sm">
                                            <option>10</option>
                                            <option>25</option>
                                            <option>50</option>
                                            <option>100</option>
                                        </select>
                                        Data
                                    </label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6">
                                <div class="dataTables_filter">
                                    <label>
                                        Cari:
                                        <input type="search" class="form-control form-control-sm">
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width:100%;">


                                    <thead>
                                        <tr>
                                            <th style="width: 1%">No</th>
                                            <th>Nama Mahasiswa</th>
                                            <th>Nim</th>
                                            <th>Alamat</th>
                                            <th>Jurusan</th>
                                            <th>No Hp</th>
                                            <th style="width: 10%">Aksi</th>
                                        </tr>
                                    </thead>


                                    @foreach ($mahasiswa as $a)
                                        <tbody>
                                            <tr>
                                                <td style="width: 1%">{{ $loop->iteration }}</td>
                                                <td>{{ $a->nama_mahasiswa }}</td>
                                                <td>{{ $a->nim }}</td>
                                                <td>{{ $a->alamat }}</td>
                                                <td>{{ $a->jurusan }}</td>
                                                <td>{{ $a->no_hp }}</td>
                                                <td style="width: 10%">
                                                    <a href="{{ route('edit.mahasiswa', $a->id) }}">Edit</a>

                                                </td>
                                            </tr>
                                        </tbody>
                                    @endforeach
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 col-md-5">
                                <div class="dataTables_info">
                                    Showing 1 to 10 of 57 entries
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-7">
                                <div class="dataTables_paginate paging_simple_numbers">
                                    <ul class="pagination pagination-rounded">
                                        <li class="page-item disabled">
                                            <a class="page-link">
                                                <i class="mdi mdi-chevron-left"></i>
                                            </a>
                                        </li>

                                        <li class="page-item active">
                                            <a class="page-link">1</a>
                                        </li>

                                        <li class="page-item">
                                            <a class="page-link">2</a>
                                        </li>

                                        <li class="page-item">
                                            <a class="page-link">
                                                <i class="mdi mdi-chevron-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
