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
                    <li class="breadcrumb-item active" aria-current="page">Product Table</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('product.create') }}" class="btn btn-primary">Create Product</a>
            </div>
        </div>
    </div>
    <!--end breadcrumb-->
    <h6 class="mb-0 text-uppercase">Product List</h6>
    <hr>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                    <table id="myTable" class="display table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>P_Category</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $key=>$product)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $product->category->name }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->description }}</td>
                                    <td>
                                        @if ($product->image)
                                            {{-- <img src="{{asset('storage/'.$product->image)}}" alt="{{$product->name}}">	 --}}
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->category->name }}" width="50"
                                                class="img-fluid img-thumbnail">
                                        @else
                                            <img src="{{ Avatar::create($product->name)->toBase64() }}" alt="Default Image"
                                                width="50"class="img-fluid img-thumbnail" />
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('product.edit', $product->id) }}"
                                            class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="{{ route('product.destroy', $product->id) }}"
                                            class="btn btn-sm btn-outline-danger">delete</a>
                                    </td>
                                @empty
                                <tr>
                                    <td class="text-center" colspan="8">No Product Found inlist</td>
                                </tr>
                                </tr>
                            @endforelse
                            {{-- @endforeach --}}
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    let table = new DataTable('#myTable', {
        "pageLength": 5,
        "lengthMenu": [
            [5, 10, 25, 50, -1],
            [5, 10, 25, 50, "All"]
        ]
    });
</script>
