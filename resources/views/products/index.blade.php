@extends('layouts.app')

@section('title', 'لیست محصولات')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-box me-2"></i>
                    لیست محصولات
                </h5>
                <a href="{{ route('products.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i>
                    افزودن محصول جدید
                </a>
            </div>
            <div class="card-body">
                @if($products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>تصویر</th>
                                    <th>نام محصول</th>
                                    <th>دسته‌بندی</th>
                                    <th>قیمت</th>
                                    <th>موجودی</th>
                                    <th>وضعیت</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if($product->images && count($product->images) > 0)
                                                <img src="{{ asset('storage/' . $product->images[0]) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $product->name }}</strong>
                                            @if($product->is_featured)
                                                <br><span class="badge bg-warning">ویژه</span>
                                            @endif
                                            @if($product->is_on_sale)
                                                <br><span class="badge bg-danger">{{ $product->discount_percentage }}% تخفیف</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <span class="badge bg-primary">{{ $product->category->name }}</span>
                                                @if($product->subcategory)
                                                    <br><span class="badge bg-info">{{ $product->subcategory->name }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($product->is_on_sale)
                                                <div>
                                                    <span class="text-decoration-line-through text-muted">
                                                        {{ number_format($product->price) }}
                                                    </span>
                                                    <br>
                                                    <strong class="text-danger">
                                                        {{ number_format($product->final_price) }} تومان
                                                    </strong>
                                                </div>
                                            @else
                                                <strong>{{ number_format($product->price) }} تومان</strong>
                                            @endif
                                        </td>
                                        <td>
                                            @if($product->stock_quantity > 0)
                                                <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                            @else
                                                <span class="badge bg-danger">ناموجود</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($product->is_active)
                                                <span class="badge bg-success">فعال</span>
                                            @else
                                                <span class="badge bg-secondary">غیرفعال</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('products.show', $product) }}" 
                                                   class="btn btn-sm btn-info" 
                                                   title="مشاهده">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('products.edit', $product) }}" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="ویرایش">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('products.destroy', $product) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('آیا از حذف این محصول اطمینان دارید؟')">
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
                        <i class="fas fa-box fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">هیچ محصولی یافت نشد</h5>
                        <p class="text-muted">برای شروع، یک محصول جدید ایجاد کنید.</p>
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            ایجاد محصول جدید
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
