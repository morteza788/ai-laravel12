@extends('layouts.app')

@section('title', 'جزئیات محصول')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-box me-2"></i>
                    جزئیات محصول: {{ $product->name }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        @if($product->images && count($product->images) > 0)
                            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    @foreach($product->images as $index => $image)
                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="d-block w-100 rounded">
                                        </div>
                                    @endforeach
                                </div>
                                @if(count($product->images) > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon"></span>
                                    </button>
                                @endif
                            </div>
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <h4 class="mb-3">{{ $product->name }}</h4>
                        
                        <div class="mb-3">
                            @if($product->is_featured)
                                <span class="badge bg-warning me-2">ویژه</span>
                            @endif
                            @if($product->is_on_sale)
                                <span class="badge bg-danger me-2">{{ $product->discount_percentage }}% تخفیف</span>
                            @endif
                            @if($product->is_active)
                                <span class="badge bg-success">فعال</span>
                            @else
                                <span class="badge bg-secondary">غیرفعال</span>
                            @endif
                        </div>
                        
                        <div class="mb-3">
                            @if($product->is_on_sale)
                                <div class="d-flex align-items-center">
                                    <span class="text-decoration-line-through text-muted me-3">
                                        {{ number_format($product->price) }} تومان
                                    </span>
                                    <h5 class="text-danger mb-0">
                                        {{ number_format($product->final_price) }} تومان
                                    </h5>
                                </div>
                            @else
                                <h5 class="text-primary mb-0">
                                    {{ number_format($product->price) }} تومان
                                </h5>
                            @endif
                        </div>
                        
                        <div class="mb-3">
                            <strong>کد محصول:</strong> {{ $product->sku }}
                        </div>
                        
                        <div class="mb-3">
                            <strong>دسته‌بندی:</strong> 
                            <span class="badge bg-primary">{{ $product->category->name }}</span>
                            @if($product->subcategory)
                                <span class="badge bg-info">{{ $product->subcategory->name }}</span>
                            @endif
                        </div>
                        
                        <div class="mb-3">
                            <strong>موجودی:</strong> 
                            @if($product->stock_quantity > 0)
                                <span class="badge bg-success">{{ $product->stock_quantity }} عدد</span>
                            @else
                                <span class="badge bg-danger">ناموجود</span>
                            @endif
                        </div>
                        
                        @if($product->weight)
                            <div class="mb-3">
                                <strong>وزن:</strong> {{ $product->weight }} گرم
                            </div>
                        @endif
                        
                        @if($product->dimensions)
                            <div class="mb-3">
                                <strong>ابعاد:</strong> {{ $product->dimensions }}
                            </div>
                        @endif
                        
                        @if($product->short_description)
                            <div class="mb-3">
                                <strong>توضیحات کوتاه:</strong>
                                <p class="text-muted">{{ $product->short_description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                @if($product->description)
                    <div class="mt-4">
                        <h6>توضیحات کامل:</h6>
                        <div class="border rounded p-3 bg-light">
                            {{ $product->description }}
                        </div>
                    </div>
                @endif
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
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>
                        ویرایش
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-1"></i>
                        بازگشت به لیست
                    </a>
                    <form action="{{ route('products.destroy', $product) }}" 
                          method="POST" 
                          onsubmit="return confirm('آیا از حذف این محصول اطمینان دارید؟')">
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
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">اطلاعات فنی</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>تاریخ ایجاد:</td>
                        <td>{{ $product->created_at->format('Y/m/d H:i') }}</td>
                    </tr>
                    <tr>
                        <td>آخرین به‌روزرسانی:</td>
                        <td>{{ $product->updated_at->format('Y/m/d H:i') }}</td>
                    </tr>
                    <tr>
                        <td>وضعیت:</td>
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">فعال</span>
                            @else
                                <span class="badge bg-secondary">غیرفعال</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>محصول ویژه:</td>
                        <td>
                            @if($product->is_featured)
                                <span class="badge bg-warning">بله</span>
                            @else
                                <span class="badge bg-secondary">خیر</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>تخفیف:</td>
                        <td>
                            @if($product->is_on_sale)
                                <span class="badge bg-danger">{{ $product->discount_percentage }}%</span>
                            @else
                                <span class="badge bg-secondary">ندارد</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
