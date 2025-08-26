@extends('layouts.app')

@section('title', 'لیست دسته‌بندی‌ها')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>
                    لیست دسته‌بندی‌ها
                </h5>
                <a href="{{ route('categories.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i>
                    افزودن دسته‌بندی جدید
                </a>
            </div>
            <div class="card-body">
                @if($categories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>نام</th>
                                    <th>توضیحات</th>
                                    <th>زیر دسته‌ها</th>
                                    <th>وضعیت</th>
                                    <th>ترتیب</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $category->name }}</strong>
                                            @if($category->image)
                                                <br>
                                                <img src="{{ asset('storage/' . $category->image) }}" 
                                                     alt="{{ $category->name }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                        </td>
                                        <td>
                                            @if($category->description)
                                                {{ Str::limit($category->description, 100) }}
                                            @else
                                                <span class="text-muted">بدون توضیحات</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $category->subcategories->count() }}</span>
                                        </td>
                                        <td>
                                            @if($category->is_active)
                                                <span class="badge bg-success">فعال</span>
                                            @else
                                                <span class="badge bg-secondary">غیرفعال</span>
                                            @endif
                                        </td>
                                        <td>{{ $category->sort_order }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('categories.show', $category) }}" 
                                                   class="btn btn-sm btn-info" 
                                                   title="مشاهده">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('categories.edit', $category) }}" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="ویرایش">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('categories.destroy', $category) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟')">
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
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">هیچ دسته‌بندی‌ای یافت نشد</h5>
                        <p class="text-muted">برای شروع، یک دسته‌بندی جدید ایجاد کنید.</p>
                        <a href="{{ route('categories.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            ایجاد دسته‌بندی جدید
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
