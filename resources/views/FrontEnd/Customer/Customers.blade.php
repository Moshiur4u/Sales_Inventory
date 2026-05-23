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
                    <li class="breadcrumb-item active" aria-current="page">Customer Table</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('Customer.create') }}" class="btn btn-primary">Add Customer</a>
            </div>
        </div>
    </div>
    <!--end breadcrumb-->
    <h6 class="mb-0 text-uppercase text-center text-primary">Customer DataTable</h6>
    <hr>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                    <table id="myTable" class="display table table-striped">
                        <thead>
                            <tr>
                                <th>Customer I'd</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>photo</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $key => $customer)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $customer->name }}</td>
                                    <td>{{ $customer->address }}</td>
                                    <td>{{ $customer->phone }}</td>
                                    <td>
                                        @if ($customer->photo)
                                            {{-- <img src="{{asset('storage/'.$product->image)}}" alt="{{$product->name}}">	 --}}
                                            <img src="{{ asset('storage/'. $customer->photo) }}" alt="{{ $customer->name }}"
                                                width="50" class="img-fluid img-thumbnail">
                                        @else
                                            <img src="{{ Avatar::create($customer->name)->toBase64() }}" alt="Default Image"
                                                width="50"class="img-fluid img-thumbnail" />
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('Customer.edit',$customer->id) }}"
                                            class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="{{ route('Customer.delete',$customer->id) }}" class="btn btn-sm btn-outline-danger">Delete</a>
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
