@extends('admin.layouts.main')

@section('title', 'Category Management')
@section('breadcrumb-item', 'Category Management')
@section('breadcrumb-item-active', 'Edit Category')

@section('css')
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fa fa-edit text-primary me-2"></i> Edit Category</h5>
                </div>
                <div class="card-body">

                    @if (session('error_msg'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error_msg') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form class="row g-3" method="post" action="{{ route('category-update') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ $model->id }}">

                        <div class="col-md-4">
                            <label class="form-label font-weight-bold">
                                Category Name <span class="required text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" placeholder="Enter Category Name" name="name" value="{{ old('name', $model->name) }}" required>
                            @if ($errors->has('name'))
                                <span class="text-danger small">{{ $errors->first('name') }}</span>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label class="form-label font-weight-bold">
                                Category Code (Optional)
                            </label>
                            <input type="text" class="form-control" placeholder="Enter Code" name="code" value="{{ old('code', $model->code) }}">
                            @if ($errors->has('code'))
                                <span class="text-danger small">{{ $errors->first('code') }}</span>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <label class="form-label font-weight-bold">
                                Sort Order
                            </label>
                            <input type="number" min="0" class="form-control" placeholder="0" name="sort_order" value="{{ old('sort_order', $model->sort_order) }}">
                            @if ($errors->has('sort_order'))
                                <span class="text-danger small">{{ $errors->first('sort_order') }}</span>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">
                                Status <span class="required text-danger">*</span> :
                            </label>
                            <br>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="statusActive" value="1" {{ old('status', $model->status) == '1' ? 'checked' : '' }}>
                                <label class="form-check-label text-white" for="statusActive">
                                    Active
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="statusInactive" value="0" {{ old('status', $model->status) == '0' ? 'checked' : '' }}>
                                <label class="form-check-label text-white" for="statusInactive">
                                    Inactive
                                </label>
                            </div>

                            @if ($errors->has('status'))
                                <br>
                                <span class="text-danger small">{{ $errors->first('status') }}</span>
                            @endif
                        </div>

                        <div class="col-md-12 text-end btn-page mt-4">
                            <a href="{{ route('categories') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save me-1"></i> Update Category
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
