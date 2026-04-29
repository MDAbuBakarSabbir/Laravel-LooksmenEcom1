@php
    use App\Models\GeneralWebSettings;

    $webConfig = GeneralWebSettings::first()->pluck('value', 'name', 'status')->toArray();
@endphp
@extends('layouts.AdminLays.master')
@section('title')
    FROUD CHECK
@endsection
@section('content')
    <style>
        /* Navbar height fix (your admin navbar is fixed, so we push content down) */
        .fraud-page-wrapper {
            padding-top: 85px !important;
            /* Adjust if necessary */
        }

        .fraud-header {
            background: linear-gradient(90deg, #304ffe, #7c4dff);
            padding: 22px 28px;
            border-radius: 8px;
            color: #fff;
            margin-bottom: 30px;
        }

        .inst-box {
            background: #fff;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 12px;
            border-left: 6px solid;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
        }
    </style>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h3>BD Courier</h3>
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Api-Key</label>
                            <input type="text" class="form-control" value="{{$webConfig['fraud_check_api_key']}}" name="api_key" placeholder="Enter BD Courier API Key">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Base Url (Optional)</label>
                            <input type="text" class="form-control" value="{{$webConfig['fraud_check_api_url']}}" name="base_url" placeholder="Enter BD Courier Base URL">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body text-dark">
                    <h5 class="mb-3">🔎 API Key কিভাবে পাবেন?</h5>

                    <div class="inst-box" style="border-color:#10b981;">
                        <strong>ধাপ ১: রেজিস্ট্রেশন</strong>
                        <p class="small mb-0">BDCourier.com এ রেজিস্টার করুন এবং লগইন করুন।</p>
                    </div>

                    <div class="inst-box" style="border-color:#3b82f6;">
                        <strong>ধাপ ২: সেটিংস</strong>
                        <p class="small mb-0">Panel → Developer/API → নতুন API Key কপি করুন।</p>
                    </div>

                    <div class="inst-box" style="border-color:#ef4444;"><strong>ধাপ ৪: নিরাপত্তা</strong>
                        <p class="small mb-0">API Key/Secret Key কোথাও পাবলিকলি শেয়ার করবেন না।</p>
                    </div>

                    <div class="p-3 rounded bg-light mt-3 small">
                        ✅ টিপ: প্রথমে টেস্ট মোডে পরীক্ষা করুন, তারপর লাইভ ব্যবহার করুন।
                    </div>

                    <a href="https://bdcourier.com" target="_blank" class="btn btn-primary btn-sm mt-3">
                        🌐 BDCourier.com এ যান
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
