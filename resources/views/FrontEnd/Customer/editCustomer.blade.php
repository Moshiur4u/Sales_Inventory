@extends('FrontEnd.Dashboard.Dashboard')
@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Tables</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Data Table</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('Customer.index')}}" class="btn btn-primary">Customer's</a>
            </div>
        </div>
    </div>
    <!--end breadcrumb-->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="mb-4 text-center">Edit Customer</h5>
                    <form action="{{route('Customer.update',$customers->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                         @method('PUT')
                        <div class="row mb-3">
                            <label for="name" class="col-sm-3 col-form-label">Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="name" name="name" value="{{$customers->name}}"
                                    placeholder="Enter Customer Name">
                            </div>

                        </div>
                        <div class="row mb-3">
                            <label for="address" class="col-sm-3 col-form-label">Address</label>
                            <div class="col-sm-9">
                                <input type="address" class="form-control " id="address" name="address" value="{{$customers->address}}"
                                    placeholder="Enter Customer  address">
                            </div>

                        </div>
                        <div class="row mb-3">
                            <label for="number" class="col-sm-3 col-form-label">Phone Number</label>
                            <div class="col-sm-9">
                                <input type="phone" class="form-control " id="phone" name="phone" value="{{$customers->phone}}"
                                    placeholder="Enter Customer Phone">
                            </div>
                        </div> 

                        <div class="row mb-3">
                            <label for="photo" class="col-sm-3 col-form-label">Photo</label>
                            <div class="col-sm-9">
                                <input type="file" class="form-control " id="photo" name="photo" value="{{$customers->photo}}"
                                    placeholder="Browse Photo">
                                    <div>
                                        <img id="photo-preview" 
                                            src="{{ $customers->photo ? asset('storage/' . $customers->photo) : Avatar::create($customers->name)->toBase64() }}" 
                                            alt="Photo Preview" 
                                            style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%; margin-top: 10px;">
                                    </div> 
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9">
                                <div class="d-md-flex d-grid align-items-center gap-3">
                                    <button type="submit" class="btn btn-primary px-4">Save</button>
                                    <button type="reset" class="btn btn-light px-4">Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
   
@endsection
 <script>
        document.getElementById('photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('photo-preview').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>