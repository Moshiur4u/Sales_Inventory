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
                            <a href="{{ route('Category.Create') }}" class="btn btn-primary">Create Category</a>
                        </div>
                    </div>
                </div>
                <!--end breadcrumb-->
                <h6 class="mb-0 text-uppercase">DataTable Example</h6>
                <hr>

                <div class="card col-lg-10 mx-auto">
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                                <table id="myTable" class="display table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($Categorys as $key=>$Category)
                                        <tr>
                                            <td>{{$key+1}}</td>
                                            <td>{{$Category->name}}</td>
                                            <td class="d-flex gap-2">
                                                <a href="{{ route('Category.edit',$Category->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                                <a href="{{ route('Category.destroy',$Category->id)}}" class="btn btn-sm btn-outline-danger">Delete</a>
                                                {{-- <button type="submit" class="btn btn-danger btn-small">delete</button> --}}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- end-content -->
@endsection
