@extends('layouts.master')

@section('title', 'All Staff')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">All Staff</h6>
        <a href="{{ route('staff.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Staff
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Permissions</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staffs as $staff)
                    <tr>
                        <td class="text-center">
                            <img src="{{ $staff->avatar ? asset('storage/'.$staff->avatar) : 'https://ui-avatars.com/api/?name='.$staff->name }}" 
                                 width="40" height="40" class="rounded-circle" style="object-fit: cover;">
                        </td>
                        <td>{{ $staff->name }}</td>
                        <td>{{ $staff->email }}</td>
                        <td>
                            @if($staff->permissions)
                                @foreach($staff->permissions as $perm)
                                    <span class="badge badge-info">{{ ucfirst($perm) }}</span>
                                @endforeach
                            @endif
                        </td>
                        <td>
                            <div class="d-flex">
                                <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-info btn-sm mr-2">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <button class="btn btn-danger btn-sm" onclick="deleteData('{{ $staff->id }}')">
                                    <i class="fas fa-trash"></i>
                                </button>

                                <form id="delete-form-{{ $staff->id }}" action="{{ route('staff.destroy', $staff->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection