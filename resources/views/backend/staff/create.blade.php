@extends('layouts.master')

@section('title', 'Add New Staff')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6>Add New Staff</h6></div>
    <div class="card-body">
        <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                    @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <label class="font-weight-bold @error('permissions') text-danger @enderror">Module Permissions</label>
            @error('permissions') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
            <div class="row mb-3">
                @php $modules = ['categories','brands','products','orders','coupons','campaigns','sliders','blogs','pages','customers']; @endphp
                @foreach($modules as $m)
                <div class="col-md-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" name="permissions[]" value="{{ $m }}" id="{{ $m }}" {{ is_array(old('permissions')) && in_array($m, old('permissions')) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="{{ $m }}">{{ ucfirst($m) }}</label>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="form-group">
                <label>Avatar</label>
                <input type="file" name="avatar" class="form-control-file @error('avatar') is-invalid @enderror">
                @error('avatar') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Save Staff</button>
        </form>
    </div>
</div>
@endsection