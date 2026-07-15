@extends('template.app')
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Form Buku</h4>

                    <form  action="{{ route('buku.update', $item->id ) }}" method="post" class="needs-validation" novalidate>
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="validationCustom01" class="form-label">ISBN</label>
                                    <input type="text" class="form-control" id="validationCustom01"
                                         name="isbn" value="{{ old('isbn', $item->isbn) }}">
                                    <div class="valid-feedback">
                                            ISBN
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="validationCustom02" class="form-label">Judul</label>
                                    <input type="text" class="form-control" id="validationCustom02"
                                        name="judul" value="{{ old('judul', $item->judul) }}">
                                    <div class="valid-feedback">
                                        Looks good!
                                    </div>
                                </div>
                            </div>
                        </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="validationCustom03" class="form-label">Category</label>
                                        <select class="form-select" id="validationCustom03" name="category" value="{{ old('judul', $item->category) }}">
                                            <option selected disabled value="">Silahkan Pilih</option>
                                            <option>Fiksi</option>
                                            <option>Science</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a valid state.
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="validationCustom04" class="form-label">Desc</label>
                                        <input type="text" class="form-control" id="validationCustom04"
                                           name="desc" value="{{ old('desc', $item->desc) }}">
                                        <div class="invalid-feedback">
                                            Please provide a valid city.
                                        </div>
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
