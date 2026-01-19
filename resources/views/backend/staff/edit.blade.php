@extends('layouts.master')

@section('title', 'Edit Staff')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Staff: {{ $staff->name }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $staff->name) }}">
                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $staff->email) }}">
                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $staff->phone) }}">
                    @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 form-group">
                    <label>Password (Leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <label class="font-weight-bold @error('permissions') text-danger @enderror">Module Permissions</label>
            @error('permissions') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
            <div class="row mb-3">
                @php 
                    $modules = ['categories','brands','products','orders','coupons','campaigns','sliders','blogs','pages','customers']; 
                    $staff_perms = old('permissions', $staff->permissions ?? []);
                @endphp
                @foreach($modules as $m)
                <div class="col-md-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="permissions[]" value="{{ $m }}" id="{{ $m }}" 
                            class="custom-control-input" {{ in_array($m, $staff_perms) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="{{ $m }}">{{ ucfirst($m) }}</label>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="form-group">
                <label>Update Avatar</label>
                <input type="file" name="avatar" class="form-control-file">
            </div>

            <button type="submit" class="btn btn-primary">Update Staff Account</button>
        </form>
    </div>
</div>
@endsection