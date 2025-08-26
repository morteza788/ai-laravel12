@extends('layouts.app')

@section('title', 'سیستم مدیریت محصولات')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <div class="bg-gradient-primary text-white p-5 rounded-3 shadow">
                <h1 class="display-4 mb-3">
                    <i class="fas fa-boxes me-3"></i>
                    سیستم مدیریت محصولات
                </h1>
                <p class="lead mb-0">سیستم کامل مدیریت دسته‌بندی و محصولات با Laravel</p>
                <p class="mb-0">شامل دسته‌بندی اصلی، زیر دسته و محصولات</p>
            </div>
        </div>
    </div>

    <!-- Main Cards Section -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="row g-4">
                <!-- دسته‌بندی‌ها -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="fas fa-folder fa-2x text-primary"></i>
                                </div>
                            </div>
                            <h5 class="card-title text-primary">مدیریت دسته‌بندی‌ها</h5>
                            <p class="card-text text-muted">ایجاد، ویرایش و مدیریت دسته‌بندی‌های اصلی محصولات</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('categories.index') }}" class="btn btn-primary">
                                    <i class="fas fa-list me-2"></i>
                                    مشاهده دسته‌بندی‌ها
                                </a>
                                <a href="{{ route('categories.create') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>
                                    افزودن دسته‌بندی جدید
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- زیر دسته‌ها -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="fas fa-folder-open fa-2x text-success"></i>
                                </div>
                            </div>
                            <h5 class="card-title text-success">مدیریت زیر دسته‌ها</h5>
                            <p class="card-text text-muted">مدیریت زیر دسته‌های مربوط به هر دسته‌بندی</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('subcategories.index') }}" class="btn btn-success">
                                    <i class="fas fa-list me-2"></i>
                                    مشاهده زیر دسته‌ها
                                </a>
                                <a href="{{ route('subcategories.create') }}" class="btn btn-outline-success">
                                    <i class="fas fa-plus me-2"></i>
                                    افزودن زیر دسته جدید
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- محصولات -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="fas fa-box fa-2x text-warning"></i>
                                </div>
                            </div>
                            <h5 class="card-title text-warning">مدیریت محصولات</h5>
                            <p class="card-text text-muted">مدیریت کامل محصولات با تصاویر و جزئیات</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('products.index') }}" class="btn btn-warning">
                                    <i class="fas fa-list me-2"></i>
                                    مشاهده محصولات
                                </a>
                                <a href="{{ route('products.create') }}" class="btn btn-outline-warning">
                                    <i class="fas fa-plus me-2"></i>
                                    افزودن محصول جدید
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- آمار کلی -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        آمار کلی سیستم
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border-end">
                                <h3 class="text-primary">{{ \App\Models\Category::count() }}</h3>
                                <p class="text-muted mb-0">دسته‌بندی</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border-end">
                                <h3 class="text-success">{{ \App\Models\Subcategory::count() }}</h3>
                                <p class="text-muted mb-0">زیر دسته</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div>
                                <h3 class="text-warning">{{ \App\Models\Product::count() }}</h3>
                                <p class="text-muted mb-0">محصول</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- دسترسی سریع -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        دسترسی سریع
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-folder me-2"></i>
                                مدیریت دسته‌بندی‌ها
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('subcategories.index') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-folder-open me-2"></i>
                                مدیریت زیر دسته‌ها
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-warning w-100">
                                <i class="fas fa-box me-2"></i>
                                مدیریت محصولات
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('products.create') }}" class="btn btn-outline-info w-100">
                                <i class="fas fa-plus me-2"></i>
                                افزودن محصول جدید
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ویژگی‌های سیستم -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-star me-2"></i>
                        ویژگی‌های سیستم
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary bg-opacity-10 rounded p-2 me-3">
                                    <i class="fas fa-check text-primary"></i>
                                </div>
                                <div>
                                    <h6>مدیریت کامل دسته‌بندی‌ها</h6>
                                    <p class="text-muted small">ایجاد، ویرایش و حذف دسته‌بندی‌های اصلی با تصاویر</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 rounded p-2 me-3">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                                <div>
                                    <h6>زیر دسته‌های پویا</h6>
                                    <p class="text-muted small">مدیریت زیر دسته‌ها با ارتباط مستقیم به دسته‌بندی اصلی</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-warning bg-opacity-10 rounded p-2 me-3">
                                    <i class="fas fa-check text-warning"></i>
                                </div>
                                <div>
                                    <h6>مدیریت محصولات پیشرفته</h6>
                                    <p class="text-muted small">افزودن محصولات با تصاویر متعدد، قیمت و جزئیات کامل</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-info bg-opacity-10 rounded p-2 me-3">
                                    <i class="fas fa-check text-info"></i>
                                </div>
                                <div>
                                    <h6>رابط کاربری مدرن</h6>
                                    <p class="text-muted small">طراحی زیبا و کاربرپسند با Bootstrap 5 و Font Awesome</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

/* Vazir Font Support */
body {
    font-family: 'Vazirmatn', 'Vazir', 'Tahoma', 'Arial', sans-serif !important;
}

* {
    font-family: 'Vazirmatn', 'Vazir', 'Tahoma', 'Arial', sans-serif !important;
}

.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transition: all 0.3s ease;
}

.card {
    transition: all 0.3s ease;
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}
</style>
@endsection
