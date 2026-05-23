 @extends('FrontEnd.Dashboard.Dashboard')
@section('content')
<!--breadcrumb-->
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
                            <a href="{{route('product.index')}}" class="btn btn-primary">All Product</a>
                        </div>
                    </div>
                </div>
                <!--end breadcrumb-->
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="mb-4">Add New Products</h5>
                                <form action="{{route('product.update',$product->id)}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row mb-3">
                                        <label for="name" class="col-sm-3 col-form-label">Product Name</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="name" name="name" value="{{$product->name}}"
                                                placeholder="Enter Your Name">
                                        </div>

                                    </div>
                                    <div class="row mb-3">
                                        <label for="price" class="col-sm-3 col-form-label">Product price</label>
                                        <div class="col-sm-9">
                                            <input type="number" class="form-control" id="price" name="price" value="{{$product->price}}"
                                                placeholder="Product price">
                                        </div>

                                    </div>
                                    <div class="row mb-3">
                                        <label for="quantity" class="col-sm-3 col-form-label">Quantity</label>
                                        <div class="col-sm-9">
                                            <input type="number" class="form-control" id="quantity" name="quantity"
                                                value="{{$product->quantity}}" placeholder="Product quantity">
                                        </div>

                                    </div>
                                    <div class="row mb-3">
                                        <label for="quantity" class="col-sm-3 col-form-label">Image</label>
                                        <div class="col-sm-9">
                                            <input type="file" class="form-control" id="image" name="image"
                                                value="" placeholder="Choice Photo">
                                        </div>

                                    </div>
                                    <div class="row mb-3">
                                        <label for="description" class="col-sm-3 col-form-label">Description</label>
                                        <div class="col-sm-9">
                                            <input class="form-control" id="description" name="description" value="{{$product->description}}" rows="3"
                                                placeholder="description"></input>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-9">
                                            <div class="d-md-flex d-grid align-items-center gap-3">
                                                <button type="submit" class="btn btn-primary px-4">Update</button>
                                                <button type="reset" class="btn btn-light px-4">Reset</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- end-content -->


        @endsection
