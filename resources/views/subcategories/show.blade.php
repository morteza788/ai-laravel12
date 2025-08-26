@extends('layouts.app')

@section('title', 'جزئیات زیر دسته')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tag me-2"></i>
                    جزئیات زیر دسته: {{ $subcategory->name }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($subcategory->image)
                            <img src="{{ asset('storage/' . $subcategory->image) }}" 
                                 alt="{{ $subcategory->name }}" 
                                 class="img-fluid rounded">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">نام:</th>
                                <td><strong>{{ $subcategory->name }}</strong></td>
                            </tr>
                            <tr>
                                <th>دسته‌بندی اصلی:</th>
                                <td>
                                    <span class="badge bg-primary">{{ $subcategory->category->name }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>وضعیت:</th>
                                <td>
                                    @if($subcategory->is_active)
                                        <span class="badge bg-success">فعال</span>
                                    @else
                                        <span class="badge bg-secondary">غیرفعال</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>ترتیب نمایش:</th>
                                <td>{{ $subcategory->sort_order }}</td>
                            </tr>
                            <tr>
                                <th>تعداد محصولات:</th>
                                <td>
                                    <span class="badge bg-info">{{ $subcategory->products->count() }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>توضیحات:</th>
                                <td>
                                    @if($subcategory->description)
                                        {{ $subcategory->description }}
                                    @else
                                        <span class="text-muted">بدون توضیحات</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h6>محصولات این زیر دسته:</h6>
                    @if($subcategory->products->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>نام محصول</th>
                                        <th>قیمت</th>
                                        <th>موجودی</th>
                                        <th>وضعیت</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subcategory->products as $product)
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ number_format($product->price) }} تومان</td>
                                            <td>{{ $product->stock_quantity }}</td>
                                            <td>
                                                @if($product->is_active)
                                                    <span class="badge bg-success">فعال</span>
                                                @else
                                                    <span class="badge bg-secondary">غیرفعال</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-box-open fa-2x text-muted mb-2"></i>
                            <p class="text-muted">هیچ محصولی در این زیر دسته وجود ندارد.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">عملیات</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('subcategories.edit', $subcategory) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>
                        ویرایش
                    </a>
                    <a href="{{ route('subcategories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-1"></i>
                        بازگشت به لیست
                    </a>
                    <form action="{{ route('subcategories.destroy', $subcategory) }}" 
                          method="POST" 
                          onsubmit="return confirm('آیا از حذف این زیر دسته اطمینان دارید؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-1"></i>
                            حذف
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
