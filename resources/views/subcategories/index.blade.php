@extends('layouts.app')

@section('title', 'لیست زیر دسته‌ها')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tags me-2"></i>
                    لیست زیر دسته‌ها
                </h5>
                <a href="{{ route('subcategories.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i>
                    افزودن زیر دسته جدید
                </a>
            </div>
            <div class="card-body">
                @if($subcategories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>نام</th>
                                    <th>دسته‌بندی اصلی</th>
                                    <th>توضیحات</th>
                                    <th>محصولات</th>
                                    <th>وضعیت</th>
                                    <th>ترتیب</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subcategories as $subcategory)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $subcategory->name }}</strong>
                                            @if($subcategory->image)
                                                <br>
                                                <img src="{{ asset('storage/' . $subcategory->image) }}" 
                                                     alt="{{ $subcategory->name }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $subcategory->category->name }}</span>
                                        </td>
                                        <td>
                                            @if($subcategory->description)
                                                {{ Str::limit($subcategory->description, 100) }}
                                            @else
                                                <span class="text-muted">بدون توضیحات</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $subcategory->products->count() }}</span>
                                        </td>
                                        <td>
                                            @if($subcategory->is_active)
                                                <span class="badge bg-success">فعال</span>
                                            @else
                                                <span class="badge bg-secondary">غیرفعال</span>
                                            @endif
                                        </td>
                                        <td>{{ $subcategory->sort_order }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('subcategories.show', $subcategory) }}" 
                                                   class="btn btn-sm btn-info" 
                                                   title="مشاهده">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('subcategories.edit', $subcategory) }}" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="ویرایش">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('subcategories.destroy', $subcategory) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('آیا از حذف این زیر دسته اطمینان دارید؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger" 
                                                            title="حذف">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">هیچ زیر دسته‌ای یافت نشد</h5>
                        <p class="text-muted">برای شروع، یک زیر دسته جدید ایجاد کنید.</p>
                        <a href="{{ route('subcategories.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            ایجاد زیر دسته جدید
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
