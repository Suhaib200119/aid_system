@extends('parent_layout')
@section('big_title', 'الإحصائيات')
@section('small_title', 'إحصائيات الموقع')
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <style>
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, .12), 0 4px 8px rgba(0, 0, 0, .06);
        }

        .card-body .display-4 {
            transition: all 0.3s ease;
        }

        .card:hover .card-body .display-4 {
            transform: scale(1.1);
        }
    </style>
@endsection

@section('page_content')
    <div class="container py-5">
        <div class="row row-cols-1 row-cols-md-4 g-4">
            <div class="col">
                <div class="card h-100 text-center shadow">
                    <div class="card-body">
                        <div class="display-4 text-primary mb-2">
                            <i class="bi bi-people"></i>
                        </div>
                        <h2 class="card-title mb-3">{{ $beneficiary_active_count }}</h2>
                        <p class="card-text text-muted">عدد المستفيدين</p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 text-center shadow">
                    <div class="card-body">
                        <div class="display-4 text-success mb-2">
                            <i class="bi bi-card-checklist"></i>
                        </div>
                        <h2 class="card-title mb-3" >{{ $beneficiary_inactive_count }}</h2>
                        <p class="card-text text-muted">عدد طلبات تسجيل مستفيدين</p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 text-center shadow">
                    <div class="card-body">
                        <div class="display-4 text-warning mb-2">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h2 class="card-title mb-3" >{{ $beneficiary_family_count }}</h2>
                        <p class="card-text text-muted">عدد أفراد أسر جميع االمستفيدين</p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 text-center shadow">
                    <div class="card-body">
                        <div class="display-4 text-danger mb-2">
                            <i class="bi bi-map"></i>
                        </div>
                        <h2 class="card-title mb-3" >{{ $areas_count }}</h2>
                        <p class="card-text text-muted">عدد المناطق المُضافة</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 text-center shadow">
                    <div class="card-body">
                        <div class="display-4 text-danger mb-2">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h2 class="card-title mb-3">{{ $aids_count }}</h2>
                        <p class="card-text text-muted">عدد أنواع المساعدات المُضافة</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
