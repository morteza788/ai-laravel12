@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-folder me-2"></i>
                    {{ $category->name }}
                </h5>
            </div>
            <div class="card-body">
                @if($category->image)
                    <div class="text-center mb-4">
                        <img src="{{ asset('storage/' . $category->image) }}" 
                             alt="{{ $category->name }}" 
                             class="img-fluid rounded" 
                             style="max-height: 300px; object-fit: cover;">
                    </div>
                @endif
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">وضعیت</h6>
                        <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-danger' }}">
                            {{ $category->is_active ? 'فعال' : 'غیرفعال' }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">ترتیب نمایش</h6>
                        <span class="badge bg-secondary">{{ $category->sort_order }}</span>
                    </div>
                </div>
                
                @if($category->description)
                    <div class="mb-4">
                        <h6 class="text-muted">توضیحات</h6>
                        <p class="text-justify">{{ $category->description }}</p>
                    </div>
                @endif
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">تعداد زیر دسته‌ها</h6>
                        <span class="badge bg-info">{{ $category->subcategories->count() }}</span>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">تعداد محصولات</h6>
                        <span class="badge bg-primary">{{ $category->products->count() }}</span>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-1"></i>
                        بازگشت
                    </a>
                    <div>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            ویرایش
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" 
                              method="POST" 
                              class="d-inline" 
                              onsubmit="return confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>
                                حذف
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>
                    زیر دسته‌ها
                </h6>
            </div>
            <div class="card-body">
                @if($category->subcategories->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($category->subcategories->take(5) as $subcategory)
                            <a href="{{ route('subcategories.show', $subcategory) }}" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    @if($subcategory->image)
                                        <img src="{{ asset('storage/' . $subcategory->image) }}" 
                                             alt="{{ $subcategory->name }}" 
                                             class="rounded me-2" 
                                             style="width: 30px; height: 30px; object-fit: cover;">
                                    @endif
                                    {{ $subcategory->name }}
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $subcategory->products->count() }}</span>
                            </a>
                        @endforeach
                    </div>
                    @if($category->subcategories->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('subcategories.index', ['category' => $category->id]) }}" 
                               class="btn btn-sm btn-outline-primary">
                                مشاهده همه زیر دسته‌ها
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-muted text-center">هیچ زیر دسته‌ای یافت نشد.</p>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-box me-2"></i>
                    محصولات اخیر
                </h6>
            </div>
            <div class="card-body">
                @if($category->products->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($category->products->take(5) as $product)
                            <a href="{{ route('products.show', $product) }}" 
                               class="list-group-item list-group-item-action">
                                <div class="d-flex align-items-center">
                                    @if($product->images && count($product->images) > 0)
                                        <img src="{{ asset('storage/' . $product->images[0]) }}" 
                                             alt="{{ $product->name }}" 
                                             class="rounded me-2" 
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    @endif
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $product->name }}</h6>
                                        <small class="text-muted">{{ number_format($product->final_price) }} تومان</small>
                                    </div>
                                    @if($product->is_featured)
                                        <span class="badge bg-warning">ویژه</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                    @if($category->products->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                               class="btn btn-sm btn-outline-primary">
                                مشاهده همه محصولات
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-muted text-center">هیچ محصولی یافت نشد.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
