@extends('template.app')
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Form Mahasiswa</h4>

                    <form  action="{{ route('update.mahasiswa', $mahasiswa->id) }}" method="POST" class="needs-validation" novalidate>
                       @method('PUT')
                        @csrf
                        <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="validationCustom04" class="form-label">Nama Mahasiswa</label>
                                        <input type="text" class="form-control" id="validationCustom04"
                                           name="nama_mahasiswa" value="{{ old('nama_mahasiswa', $mahasiswa->nama_mahasiswa) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="validationCustom04" class="form-label">Nim</label>
                                        <input type="text" class="form-control" id="validationCustom04"
                                           name="nim" required>
                                    </div>
                                    
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="validationCustom04" class="form-label">Alamat</label>
                                        <input type="text" class="form-control" id="validationCustom04"
                                           name="alamat" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="validationCustom04" class="form-label">Jurusan</label>
                                        <input type="text" class="form-control" id="validationCustom04"
                                           name="jurusan" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="validationCustom04" class="form-label">No HP</label>
                                        <input type="text" class="form-control" id="validationCustom04"
                                           name="no_hp" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary mb-5 jsutify-content-center" type="submit">Submit form</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- end card -->
        </div> <!-- end col -->
    @endsection
