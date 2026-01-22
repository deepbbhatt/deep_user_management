@extends('users.layout')

@section('content')

<div class="card mt-5">
  <h2 class="card-header">Users </h2>
  <div class="card-body">

        @session('success')
            <div class="alert alert-success" role="alert"> {{ $value }} </div>
        @endsession


<div class="card mb-3 p-3">

    <form action="{{ route('users.index') }}" method="GET" class="row g-3 align-items-center">
        <div class="col-md-4">
            <input type="text" name="user_name" class="form-control"
                placeholder="Search by User Name"
                value="{{ request('user_name') }}">
        </div>

        <div class="col-md-3">
            <select name="gender" class="form-control">
                <option value="">-- Select Gender --</option>
                <option value="Male" {{ request('gender')=='Male'?'selected':'' }}>Male</option>
                <option value="Female" {{ request('gender')=='Female'?'selected':'' }}>Female</option>
                <option value="Other" {{ request('gender')=='Other'?'selected':'' }}>Other</option>
            </select>
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>

        </div>

        <div class="col-md-2">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a class="btn btn-success btn-sm" href="{{ route('users.create') }}" title="Add New User"> <i class="fa fa-plus"></i> Add New User</a>
        </div>
        </div>
    </form>
</div>

        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th width="80px">No</th>
                    <th>User Name</th>
                    <th>Mobile</th>
                    <th>DOB</th>
                    <th>Gender</th>
                    <th width="250px">Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->mobile }}</td>
                    <td>{{ $user->dob->format('d-m-Y') }}</td>
                    <td>{{ $user->gender }}</td>

                    <td>
                        <form action="{{ route('users.destroy',$user->id) }}" method="POST" onsubmit="return confirmDelete(this)">

                            <a class="btn btn-info btn-sm"  href="{{ route('users.show',$user->id) }}" title="Show"><i class="fa-solid fa-list"></i> Show</a>

                            <a class="btn btn-primary btn-sm" href="{{ route('users.edit',$user->id) }}" title="Edit"><i class="fa-solid fa-pen-to-square"></i> Edit</a>

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i> Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center">There are no data.</td>
                </tr>
            @endforelse
            </tbody>

        </table>

        {!! $users->links() !!}

  </div>
</div>

<script>
    function confirmDelete(form) {
        return confirm('Are you sure you want to delete this user? This action cannot be undone.');
    }
</script>
@endsection