@extends('layouts')
@section('css')
<style>
    /* Card styles */
    .min-h-screen {
        min-height: 100vh;
    }
    
    .bg-gray-50 {
        background-color: #f9fafb;
    }
    
    .p-6 {
        padding: 1.5rem;
    }
    
    .max-w-4xl {
        max-width: 56rem;
    }
    
    .mx-auto {
        margin-left: auto;
        margin-right: auto;
    }
    
    .mb-6 {
        margin-bottom: 1.5rem;
    }
    
    .text-3xl {
        font-size: 1.875rem;
        line-height: 2.25rem;
    }
    
    .font-bold {
        font-weight: 700;
    }
    
    .text-gray-900 {
        color: #111827;
    }
    
    .text-gray-600 {
        color: #4b5563;
    }
    
    .mt-2 {
        margin-top: 0.5rem;
    }
    
    .space-y-6 > * + * {
        margin-top: 1.5rem;
    }
    
    /* Card styling */
    .card {
        background-color: #ffffff;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        border: 1px solid #e5e7eb;
    }
    
    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #111827;
        margin: 0;
    }
    
    .card-content {
        padding: 1.5rem;
    }
    
    .space-y-4 > * + * {
        margin-top: 1rem;
    }
    
    /* Form elements */
    .form-group {
        margin-bottom: 1rem;
    }
    
    .form-label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: #374151;
        font-size: 0.875rem;
    }
    
    .form-input {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-textarea {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        resize: vertical;
        min-height: 80px;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .form-textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Form control styling for file upload */
    .form-control {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        background-color: #ffffff;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .col-form-label {
        margin-bottom: 0.5rem;
    }
    
    .col-form-label h5 {
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin: 0 0 0.5rem 0;
    }
    
    .font-danger {
        color: #ef4444;
    }
    
    /* Grid layout */
    .grid {
        display: grid;
    }
    
    .grid-cols-1 {
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }
    
    .grid-cols-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    
    .grid-cols-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    
    .gap-4 {
        gap: 1rem;
    }
    
    @media (min-width: 768px) {
        .md\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        
        .md\:grid-cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        
        .md\:col-span-2 {
            grid-column: span 2 / span 2;
        }
    }
    
    /* Button styling */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.375rem;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        text-decoration: none;
        gap: 0.5rem;
    }
    
    .btn-primary {
        background-color: #3b82f6;
        color: #ffffff;
        border-color: #3b82f6;
    }
    
    .btn-primary:hover {
        background-color: #2563eb;
        border-color: #2563eb;
    }
    
    .btn-outline {
        background-color: transparent;
        color: #374151;
        border-color: #d1d5db;
    }
    
    .btn-outline:hover {
        background-color: #f9fafb;
        border-color: #9ca3af;
    }
    
    .btn-danger {
        background-color: #ef4444;
        color: #ffffff;
        border-color: #ef4444;
    }
    
    .btn-danger:hover {
        background-color: #dc2626;
        border-color: #dc2626;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Badge styling */
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 9999px;
        background-color: #f3f4f6;
        color: #374151;
    }
    
    .badge-secondary {
        background-color: #f3f4f6;
        color: #374151;
    }
    
    /* Image upload styling */
    .image-upload-container {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-top: 0.5rem;
    }
    
    .image-preview {
        width: 120px;
        height: 120px;
        border-radius: 0.5rem;
        object-fit: cover;
        border: 1px solid #e5e7eb;
    }
    
    .image-preview-small {
        width: 80px;
        height: 80px;
        border-radius: 0.5rem;
        object-fit: cover;
        border: 2px solid #e5e7eb;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .image-preview-small:hover {
        border-color: #3b82f6;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transform: scale(1.02);
    }
    
    .upload-placeholder {
        width: 120px;
        height: 120px;
        border: 2px dashed #d1d5db;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
    }
    
    .upload-placeholder-small {
        width: 80px;
        height: 80px;
        border: 2px dashed #d1d5db;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
    }
    
    /* File upload preview styling */
    .image-container {
        display: inline-block;
        margin: 0.5rem;
        position: relative;
        border-radius: 0.5rem;
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }
    
    .preview-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        display: block;
    }
    
    .delete-button {
        position: absolute;
        top: 0.25rem;
        right: 0.25rem;
        background-color: #ef4444;
        color: white;
        border: none;
        border-radius: 0.25rem;
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        cursor: pointer;
        transition: background-color 0.15s ease-in-out;
    }
    
    .delete-button:hover {
        background-color: #dc2626;
    }
    
    /* Package item styling */
    .package-item {
        border-left: 4px solid #3b82f6;
        margin-bottom: 1rem;
    }
    
    .package-item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }
    
    .package-item-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #111827;
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #6b7280;
    }
    
    /* Flex utilities */
    .flex {
        display: flex;
    }
    
    .flex-row {
        flex-direction: row;
    }
    
    .items-center {
        align-items: center;
    }
    
    .justify-between {
        justify-content: space-between;
    }
    
    .justify-end {
        justify-content: flex-end;
    }
    
    .gap-2 {
        gap: 0.5rem;
    }
    
    .gap-4 {
        gap: 1rem;
    }
    
    /* Text utilities */
    .text-lg {
        font-size: 1.125rem;
    }
    
    .text-center {
        text-align: center;
    }
    
    .py-8 {
        padding-top: 2rem;
        padding-bottom: 2rem;
    }
    
    /* Icons */
    .icon {
        width: 1rem;
        height: 1rem;
    }
    
    .icon-sm {
        width: 0.75rem;
        height: 0.75rem;
    }
    
    .icon-lg {
        width: 1.5rem;
        height: 1.5rem;
    }
    
    .icon-xl {
        width: 2rem;
        height: 2rem;
    }
    
    /* Margin utilities */
    .mb-3 {
        margin-bottom: 0.75rem;
    }
    
    /* Loading spinner */
    .spinner {
        width: 1rem;
        height: 1rem;
        border: 2px solid #ffffff;
        border-top: 2px solid transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">แก้ไขสถานที่ท่องเที่ยว</h1>
            <p class="text-gray-600 mt-2">แก้ไขข้อมูลสถานที่ท่องเที่ยวและสินค้าภายในแพ็คเกจ</p>
        </div>



        <form id="attractionForm" method="POST" action="{{ route('post_attraction_edit', $attraction->attraction_id) }}" class="space-y-6" enctype="multipart/form-data">
            @csrf
            
            <!-- Hidden input for user options data -->
            <input type="hidden" id="userOptionsData" value='[
                @foreach ($usershotel as $item)
                    {"value": "{{ $item->id }}", "text": "{{ $item->firstname }} {{ $item->lastname }} ({{ $item->hotel_name }})"}@if(!$loop->last),@endif
                @endforeach
            ]'>
            
            <!-- Hidden input for id_api -->
            <input type="hidden" id="id_api" name="id_api" value="{{ $attraction->attraction_id }}">
            
            <!-- ข้อมูลหลักของแพ็คเกจ -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">ข้อมูลหลักแพ็คเกจ</h2>
                </div>
                <div class="card-content space-y-4">
                    <!-- ภาพปกและรูปเเบบ ฟอร์มสินค้า -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- ภาพปกสถานที่ท่องเที่ยว -->
                        <div class="form-group">
                            <label for="cover_image" class="form-label">ภาพปกแพ็คเกจ</label>
                            <div class="image-upload-container">
                                <div id="coverImagePreview">
                                    @if($coverImage)
                                        <img src="{{ $coverImage->url_img }}" alt="Cover" class="image-preview-small">
                                    @else
                                        <div class="upload-placeholder-small">
                                            <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <div class="col-form-label">
                                        <input class="form-control" type="file" id="coverfileupload" name="attraction_url_img" accept=".webp" onchange="handleCoverFileUpload(this)">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- รูปเเบบ ฟอร์มสินค้า -->
                        <div class="form-group">
                            <label for="type_form" class="form-label">รูปเเบบ ฟอร์มสินค้า <span class="text-danger">*</span></label>

                            <select class="form-select" id="type_form" name="type_form" required>
                                <option selected disabled value="">-- กรุณาเลือก รูปเเบบ ฟอร์มสินค้า --</option>
                                @foreach ($type_form as $item)
                                    <option value="{{ $item->form_product_id }}" {{ ($product && $product->type_form_linktivity == $item->form_product_id) ? 'selected' : '' }}>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">กรุณาเลือกฟอร์มสินค้า</div>
                        </div>
                    </div>

                    <!-- ชื่อสถานที่ท่องเที่ยว -->
                    <div class="form-group">
                        <label for="attraction_name" class="form-label">ชื่อแพ็คเกจ</label>
                        <input type="text" name="attraction_name" id="attraction_name" class="form-input" placeholder="กรอกชื่อแพ็คเกจ" value="{{ $attraction->attraction_name }}" required>
                    </div>

                    <!-- รายละเอียดแบบย่อ -->
                    <div class="form-group">
                        <label for="attraction_detail" class="form-label">รายละเอียดแบบย่อ</label>
                        <textarea name="attraction_detail" id="attraction_detail" class="form-textarea" placeholder="กรอกรายละเอียดแบบย่อของสถานที่ท่องเที่ยว" rows="3">{{ $attraction->attraction_detail }}</textarea>
                    </div>

                    <!-- ราคาและ Discount -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-group">
                            <label for="attraction_price" class="form-label">ราคาที่ขายจริง (บาท)</label>
                            <input type="number" name="attraction_price" id="attraction_price" class="form-input" placeholder="0" value="{{ $attraction->attraction_price }}" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="attraction_original_price" class="form-label">ราคาก่อนลด (บาท)</label>
                            <input type="number" name="attraction_original_price" id="attraction_original_price" class="form-input" placeholder="0" value="{{ $attraction->attraction_original_price }}" step="0.01">
                        </div>
                        <div class="form-group">
                            <label class="form-label">ส่วนลด (%)</label>
                            <div class="mt-2">
                                <span class="badge badge-secondary" id="discountPercentage">
                                    ไม่มีส่วนลด
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- สถานที่ใช้งาน -->
                    <div class="form-group">
                        <label for="location" class="form-label">สถานที่ใช้งาน</label>
                        <input type="text" name="location" id="location" class="form-input" placeholder="กรอกสถานที่ใช้งาน" value="{{ $attraction->location }}">
                    </div>

                    <!-- จำนวนครั้งที่ใช้งานได้ -->
                    <div class="form-group">
                        <label for="usage_limit" class="form-label">จำนวนครั้งที่สามารถใช้งานได้</label>
                        <input type="number" name="usage_limit" id="usage_limit" class="form-input" placeholder="1" value="{{ $attraction->usage_limit }}" min="1" required>
                    </div>
                </div>
            </div>

            <!-- รูปภาพสถานที่ท่องเที่ยว -->
            <div class="card">
                <div class="card-header flex flex-row items-center justify-between">
                    <h2 class="card-title">รูปภาพสถานที่ท่องเที่ยว</h2>
                    <button type="button" class="btn btn-primary" onclick="addPackageItem()">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        เพิ่มรูปภาพ
                    </button>
                </div>
                <div class="card-content">
                    <div id="packageItems">

                        
                        <!-- Dynamic package items will be added here -->
                        @foreach($items as $index => $item)
                            <div class="card package-item" id="item_{{ $index + 1 }}">
                                <div class="card-content">
                                    <div class="package-item-header">
                                        <h4 class="package-item-title">รายการสินค้า #{{ $index + 1 }}</h4>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removePackageItem({{ $index + 1 }})">
                                            <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- ภาพสถานที่ท่องเที่ยว -->
                                        <div class="form-group">
                                            <label class="form-label">ภาพสินค้า</label>
                                            <div class="image-upload-container">
                                                <div id="itemImagePreview_{{ $index + 1 }}">
                                                    @if($item->attraction_list_img)
                                                        <img src="{{ $item->attraction_list_img }}" alt="Item" class="image-preview-small">
                                                    @else
                                                        <div class="upload-placeholder-small">
                                                            <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <div class="col-form-label">
                                                        <input class="form-control" type="file" id="itemfileupload_{{ $index + 1 }}" name="items[{{ $index + 1 }}][image]" accept=".webp" onchange="handleItemFileUpload({{ $index + 1 }}, this)" {{ !$item->attraction_list_img ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- คำอธิบายรูปภาพ -->
                                        <div class="form-group">
                                            <label class="form-label">คำอธิบายชื่อ</label>
                                            <input type="text" name="items[{{ $index + 1 }}][name]" class="form-input" placeholder="กรอกคำอธิบาย" value="{{ $item->attraction_list_name }}" required>
                                        </div>

                                        <!-- รายละเอียดแบบย่อ -->
                                        <div class="form-group md:col-span-2">
                                            <label class="form-label">รายละเอียดเพิ่มเติม</label>
                                            <textarea name="items[{{ $index + 1 }}][description]" class="form-textarea" placeholder="กรอกรายละเอียดเพิ่มเติม" rows="2">{{ $item->attraction_list_detail }}</textarea>
                                        </div>

                                        <!-- ราคาสินค้าจริง -->
                                        <div class="form-group">
                                            <label class="form-label">ราคาที่แสดงหน้าบ้าน (JPY)</label>
                                            <input type="number" name="items[{{ $index + 1 }}][price]" class="form-input" placeholder="0" value="{{ $item->attraction_list_price }}" step="0.01" required>
                                        </div>

                                        <!-- ราคาสินค้าJPY -->
                                        <div class="form-group">
                                            <label class="form-label">ราคาสินค้าต้นทุน (Net JPY)</label>
                                            <input type="number" name="items[{{ $index + 1 }}][price_jpy]" class="form-input" placeholder="0" value="{{ $item->attraction_list_price_jpy }}" step="0.01" required>
                                        </div>

                                        <!-- จำนวนชิ้น -->
                                        <div class="form-group">
                                            <label class="form-label">จำนวนชิ้น</label>
                                            <input type="number" name="items[{{ $index + 1 }}][quantity]" class="form-input" placeholder="1" value="{{ $item->attraction_list_quantity }}" min="1" required>
                                        </div>

                                         <!-- คำอธิบายรูปภาพ -->
                                         <div class="form-group">
                                            <label class="form-label">URL</label>
                                            <input type="text" name="items[{{ $index + 1 }}][url]" class="form-input" placeholder="https://www.example.com" value="{{ $item->attraction_list_url }}" required>
                                        </div>

                                        <!-- ผู้จัดการสถานที่ท่องเที่ยว -->
                                        <div class="form-group">
                                            <label class="form-label" for="validationTooltip04">User<span class="text-danger">*</span></label>
                                            <select class="form-select user-attraction-select" id="validationTooltip04_{{ $index + 1 }}" name="items[{{ $index + 1 }}][user_attraction_id]" onchange="checkDuplicateUserSelection(this); updateAvailableUserOptions();" required>
                                                <option selected="" disabled="" value="">-- Please select User --</option>
                                                @foreach ($usershotel as $user)
                                                    <option value="{{ $user->id }}" {{ $item->user_attraction_id == $user->id ? 'selected' : '' }}>{{ $user->firstname }} {{ $user->lastname }} ({{ $user->hotel_name }})</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select a User</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Empty state -->
                        <div id="emptyState" class="text-center py-8" style="display: {{ count($items) > 0 ? 'none' : 'block' }};">
                            <svg class="icon-xl mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-gray-500">ยังไม่มีรายการสินค้า</p>
                            <p class="text-gray-400 text-sm">คลิกปุ่ม "เพิ่มรูปภาพ" เพื่อเริ่มต้น</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit button -->
            <div class="flex justify-end">
                <button type="submit" id="submitBtn" class="btn btn-primary">
                    <span id="submitText">อัปเดตสถานที่ท่องเที่ยว</span>
                    <div id="submitSpinner" class="spinner" style="display: none;"></div>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Success/Error messages -->
<div id="successMessage" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50">
    <div class="flex items-center">
        <svg class="icon mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span id="successText"></span>
    </div>
</div>

<div id="errorMessage" class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50">
    <div class="flex items-center">
        <svg class="icon mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
        <span id="errorText"></span>
    </div>
</div>
@endsection

@section('javascript')
<script>
    let itemCounter = {{ count($items) }};

    // Calculate discount percentage
    function calculateDiscountPercentage() {
        const actualPrice = parseFloat(document.getElementById('attraction_price').value) || 0;
        const discountPrice = parseFloat(document.getElementById('attraction_original_price').value) || 0;
        
        if (discountPrice > 0 && actualPrice > 0) {
            const discount = ((discountPrice - actualPrice) / discountPrice) * 100;
            const percentage = Math.round(discount * 100) / 100;
            document.getElementById('discountPercentage').textContent = `ลด ${percentage}%`;
        } else {
            document.getElementById('discountPercentage').textContent = 'ไม่มีส่วนลด';
        }
    }

    // Function to check for duplicate user selections
    function checkDuplicateUserSelection(changedSelect) {
        const selectedValue = changedSelect.value;
        if (!selectedValue) return; // Skip if no value selected
        
        const allUserSelects = document.querySelectorAll('select[name*="[user_attraction_id]"]');
        let duplicateFound = false;
        
        allUserSelects.forEach(select => {
            if (select !== changedSelect && select.value === selectedValue) {
                duplicateFound = true;
            }
        });
        
        if (duplicateFound) {
            alert('User นี้ถูกเลือกไปแล้ว กรุณาเลือก User อื่น');
            changedSelect.value = ''; // Reset selection
            return false;
        }
        
        return true;
    }

    // Function to update available options based on selected users
    function updateAvailableUserOptions() {
        // Get user options from a hidden input or data attribute
        const userOptionsData = document.getElementById('userOptionsData').value;
        const userOptions = JSON.parse(userOptionsData);
        
        const allUserSelects = document.querySelectorAll('select[name*="[user_attraction_id]"]');
        const selectedValues = [];
        
        // Collect all selected values
        allUserSelects.forEach(select => {
            if (select.value) {
                selectedValues.push(select.value);
            }
        });
        
        // Update each select to rebuild options
        allUserSelects.forEach(select => {
            const currentValue = select.value;
            
            // Clear all options
            select.innerHTML = '';
            
            // Add placeholder option
            const placeholderOption = document.createElement('option');
            placeholderOption.selected = true;
            placeholderOption.disabled = true;
            placeholderOption.value = '';
            placeholderOption.textContent = '-- Please select User --';
            select.appendChild(placeholderOption);
            
            // Add available options
            userOptions.forEach(option => {
                // Show option if it's the current selection OR if it's not selected anywhere else
                if (option.value === currentValue || !selectedValues.includes(option.value)) {
                    const newOption = document.createElement('option');
                    newOption.value = option.value;
                    newOption.textContent = option.text;
                    select.appendChild(newOption);
                }
            });
            
            // Restore current selection
            if (currentValue) {
                select.value = currentValue;
            }
        });
    }

    // Add package item
    function addPackageItem() {
        itemCounter++;
        const itemsContainer = document.getElementById('packageItems');
        const emptyState = document.getElementById('emptyState');
        
        // Hide empty state
        emptyState.style.display = 'none';
        
        const itemHtml = `
            <div class="card package-item" id="item_${itemCounter}">
                <div class="card-content">
                    <div class="package-item-header">
                        <h4 class="package-item-title">รายการสินค้า #${itemCounter}</h4>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removePackageItem(${itemCounter})">
                            <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- ภาพสถานที่ท่องเที่ยว -->
                        <div class="form-group">
                            <label class="form-label">ภาพสินค้า</label>
                            <div class="image-upload-container">
                                <div id="itemImagePreview_${itemCounter}">
                                    <div class="upload-placeholder-small">
                                        <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="col-form-label">
                                        <input class="form-control" type="file" id="itemfileupload_${itemCounter}" name="items[${itemCounter}][image]" accept=".webp" onchange="handleItemFileUpload(${itemCounter}, this)" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- คำอธิบายรูปภาพ -->
                        <div class="form-group">
                            <label class="form-label">คำอธิบายชื่อ</label>
                            <input type="text" name="items[${itemCounter}][name]" class="form-input" placeholder="กรอกคำอธิบาย" required>
                        </div>

                        <!-- รายละเอียดแบบย่อ -->
                        <div class="form-group md:col-span-2">
                            <label class="form-label">รายละเอียดเพิ่มเติม</label>
                            <textarea name="items[${itemCounter}][description]" class="form-textarea" placeholder="กรอกรายละเอียดเพิ่มเติม" rows="2"></textarea>
                        </div>

                        <!-- ราคาสินค้าจริง -->
                        <div class="form-group">
                            <label class="form-label">ราคาที่แสดงหน้าบ้าน (JPY)</label>
                            <input type="number" name="items[${itemCounter}][price]" class="form-input" placeholder="0" step="0.01" required>
                        </div>

                        <!-- ราคาสินค้าJPY -->
                        <div class="form-group">
                            <label class="form-label">ราคาสินค้าต้นทุน (Net JPY)</label>
                            <input type="number" name="items[${itemCounter}][price_jpy]" class="form-input" placeholder="0" step="0.01" required>
                        </div>

                        <!-- จำนวนชิ้น -->
                        <div class="form-group">
                            <label class="form-label">จำนวนชิ้น</label>
                            <input type="number" name="items[${itemCounter}][quantity]" class="form-input" placeholder="1" value="1" min="1" required>
                        </div>
                        
                        <!-- url -->
                         <div class="form-group">
                            <label class="form-label">URL</label>
                            <input type="text" name="items[${itemCounter}][url]" class="form-input" placeholder="https://www.example.com" required>
                        </div>

                        <!-- ผู้จัดการสถานที่ท่องเที่ยว -->
                        <div class="form-group">
                            <label class="form-label" for="validationTooltip04">User<span class="text-danger">*</span></label>
                            <select class="form-select user-attraction-select" id="validationTooltip04_${itemCounter}" name="items[${itemCounter}][user_attraction_id]" onchange="checkDuplicateUserSelection(this); updateAvailableUserOptions();" required>
                                <option selected="" disabled="" value="">-- Please select User --</option>
                            </select>
                            <div class="invalid-feedback">Please select a User</div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        itemsContainer.insertAdjacentHTML('beforeend', itemHtml);
        
        // Populate the new select with available options
        populateUserSelectOptions();
        
        // Update available options for all selects
        updateAvailableUserOptions();
    }

    // Function to populate user select options
    function populateUserSelectOptions() {
        // Get user options from a hidden input or data attribute
        const userOptionsData = document.getElementById('userOptionsData').value;
        const userOptions = JSON.parse(userOptionsData);
        
        const allUserSelects = document.querySelectorAll('select[name*="[user_attraction_id]"]');
        const selectedValues = [];
        
        // Collect all selected values
        allUserSelects.forEach(select => {
            if (select.value) {
                selectedValues.push(select.value);
            }
        });
        
        // Populate each select with available options
        allUserSelects.forEach(select => {
            const currentValue = select.value;
            
            // Clear existing options except placeholder
            select.innerHTML = '';
            
            // Add placeholder option
            const placeholderOption = document.createElement('option');
            placeholderOption.selected = true;
            placeholderOption.disabled = true;
            placeholderOption.value = '';
            placeholderOption.textContent = '-- Please select User --';
            select.appendChild(placeholderOption);
            
            // Add available options
            userOptions.forEach(option => {
                // Show option if it's the current selection OR if it's not selected anywhere else
                if (option.value === currentValue || !selectedValues.includes(option.value)) {
                    const newOption = document.createElement('option');
                    newOption.value = option.value;
                    newOption.textContent = option.text;
                    select.appendChild(newOption);
                }
            });
            
            // Restore current selection
            if (currentValue) {
                select.value = currentValue;
            }
        });
    }

    // Remove package item
    function removePackageItem(itemId) {
        const itemElement = document.getElementById(`item_${itemId}`);
        if (itemElement) {
            itemElement.remove();
            
            // Update available options after removal
            updateAvailableUserOptions();
            
            // Show empty state if no items left
            const packageItems = document.getElementById('packageItems');
            if (packageItems.children.length === 0) {
                document.getElementById('emptyState').style.display = 'block';
            }
        }
    }

    // Handle cover file upload
    function handleCoverFileUpload(input) {
        const file = input.files[0];
        const previewContainer = document.getElementById('coverImagePreview');
        
        if (file) {
            // Validate file type
            if (file.type === 'image/webp') {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewContainer.innerHTML = `<img src="${event.target.result}" alt="Cover" class="image-preview-small">`;
                };
                reader.readAsDataURL(file);
            } else {
                showError("Only .webp images are allowed!");
                input.value = ''; // Reset the input
                previewContainer.innerHTML = `
                    <div class="upload-placeholder-small">
                        <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>
                `;
            }
        } else {
            previewContainer.innerHTML = `
                <div class="upload-placeholder-small">
                    <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                </div>
            `;
        }
    }

    // Handle item file upload
    function handleItemFileUpload(itemId, input) {
        const file = input.files[0];
        const previewContainer = document.getElementById(`itemImagePreview_${itemId}`);
        
        if (file) {
            // Validate file type
            if (file.type === 'image/webp') {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewContainer.innerHTML = `<img src="${event.target.result}" alt="Item" class="image-preview-small">`;
                };
                reader.readAsDataURL(file);
            } else {
                showError("Only .webp images are allowed!");
                input.value = ''; // Reset the input
                previewContainer.innerHTML = `
                    <div class="upload-placeholder-small">
                        <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>
                `;
            }
        } else {
            previewContainer.innerHTML = `
                <div class="upload-placeholder-small">
                    <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                </div>
            `;
        }
    }

    // Show success message
    function showSuccess(message) {
        const successMessage = document.getElementById('successMessage');
        const successText = document.getElementById('successText');
        successText.textContent = message;
        successMessage.classList.remove('translate-x-full');
        setTimeout(() => {
            successMessage.classList.add('translate-x-full');
        }, 3000);
    }

    // Show error message
    function showError(message) {
        const errorMessage = document.getElementById('errorMessage');
        const errorText = document.getElementById('errorText');
        errorText.textContent = message;
        errorMessage.classList.remove('translate-x-full');
        setTimeout(() => {
            errorMessage.classList.add('translate-x-full');
        }, 3000);
    }

    // Validate form
    function validateForm() {
        const form = document.getElementById('attractionForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return false;
        }
        return true;
    }

    // Submit form
    function submitForm() {
        if (!validateForm()) {
            return;
        }

        // Check for duplicate user selections before submitting
        const allUserSelects = document.querySelectorAll('select[name*="[user_attraction_id]"]');
        const selectedValues = [];
        let hasDuplicates = false;
        
        allUserSelects.forEach(select => {
            if (select.value) {
                if (selectedValues.includes(select.value)) {
                    hasDuplicates = true;
                } else {
                    selectedValues.push(select.value);
                }
            }
        });
        
        if (hasDuplicates) {
            alert('พบ User ID ที่ซ้ำกัน กรุณาตรวจสอบและแก้ไขก่อนส่งฟอร์ม');
            return;
        }

        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitSpinner = document.getElementById('submitSpinner');

        submitBtn.disabled = true;
        submitText.textContent = 'กำลังอัปเดต...';
        submitSpinner.style.display = 'inline-block';

        // Create FormData
        const formData = new FormData();
        
        // Add CSRF token
        formData.append('_token', document.querySelector('input[name="_token"]').value);
        
        // Add id_api
        var id_api = document.getElementById('id_api').value;
        formData.append('id_api', id_api);

        // Add main attraction data
        formData.append('attraction_name', document.getElementById('attraction_name').value);
        formData.append('type_form', document.getElementById('type_form').value);
        formData.append('attraction_detail', document.getElementById('attraction_detail').value);
        formData.append('attraction_price', document.getElementById('attraction_price').value);
        formData.append('attraction_original_price', document.getElementById('attraction_original_price').value);
        formData.append('location', document.getElementById('location').value);
        formData.append('usage_limit', document.getElementById('usage_limit').value);

        // Add cover image
        const coverFileInput = document.getElementById('coverfileupload');
        if (coverFileInput.files.length > 0) {
            formData.append('attraction_url_img', coverFileInput.files[0]);
        } else {
            // If no new cover image uploaded, send existing image path
            const existingCoverImage = document.querySelector('#coverImagePreview img');
            if (existingCoverImage && existingCoverImage.src) {
                // Extract the path from the full URL
                const url = new URL(existingCoverImage.src);
                const pathSegments = url.pathname.split('/');
                // Find the index of 'storage' and get everything after it
                const storageIndex = pathSegments.indexOf('storage');
                if (storageIndex !== -1 && storageIndex < pathSegments.length - 1) {
                    const imagePath = pathSegments.slice(storageIndex + 1).join('/');
                    formData.append('existing_cover_image', imagePath);
                }
            }
        }

        // Add package items
        const packageItems = document.getElementById('packageItems').children;
        let itemIndex = 1;
        
        for (let i = 0; i < packageItems.length; i++) {
            const item = packageItems[i];
            
            // Skip if not a package item (like empty state)
            if (!item.classList.contains('package-item')) {
                continue;
            }
            
            // Add item data
            formData.append(`items[${itemIndex}][name]`, item.querySelector('input[name*="[name]"]').value);
            formData.append(`items[${itemIndex}][description]`, item.querySelector('textarea[name*="[description]"]').value);
            formData.append(`items[${itemIndex}][price]`, item.querySelector('input[name*="[price]"]').value);
            formData.append(`items[${itemIndex}][price_jpy]`, item.querySelector('input[name*="[price_jpy]"]').value);
            formData.append(`items[${itemIndex}][quantity]`, item.querySelector('input[name*="[quantity]"]').value);
            formData.append(`items[${itemIndex}][url]`, item.querySelector('input[name*="[url]"]').value);
            formData.append(`items[${itemIndex}][user_attraction_id]`, item.querySelector('select[name*="[user_attraction_id]"]').value);
            
            // Add item image
            const itemImageInput = item.querySelector('input[name*="[image]"]');
            if (itemImageInput.files.length > 0) {
                formData.append(`items[${itemIndex}][image]`, itemImageInput.files[0]);
            } else {
                // If no new image uploaded, send existing image path
                const existingImagePreview = item.querySelector('img');
                if (existingImagePreview && existingImagePreview.src) {
                    // Extract the path from the full URL
                    const url = new URL(existingImagePreview.src);
                    const pathSegments = url.pathname.split('/');
                    // Find the index of 'storage' and get everything after it
                    const storageIndex = pathSegments.indexOf('storage');
                    if (storageIndex !== -1 && storageIndex < pathSegments.length - 1) {
                        const imagePath = pathSegments.slice(storageIndex + 1).join('/');
                        formData.append(`items[${itemIndex}][existing_image]`, imagePath);
                    }
                }
            }
            
            itemIndex++;
        }

        // Send request
        fetch('{{ route("post_attraction_edit", $attraction->attraction_id) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('อัปเดตสถานที่ท่องเที่ยวสำเร็จ');
                // Redirect to dashboard after 2 seconds
                setTimeout(() => {
                    window.location.href = '{{ route("attraction_dashboard") }}';
                }, 2000);
            } else {
                showError(data.message || 'เกิดข้อผิดพลาดในการอัปเดตข้อมูล');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('เกิดข้อผิดพลาดในการเชื่อมต่อ');
        })
        .finally(() => {
            // Reset loading state
            submitBtn.disabled = false;
            submitText.textContent = 'อัปเดตสถานที่ท่องเที่ยว';
            submitSpinner.style.display = 'none';
        });
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate discount percentage on input change
        document.getElementById('attraction_price').addEventListener('input', calculateDiscountPercentage);
        document.getElementById('attraction_original_price').addEventListener('input', calculateDiscountPercentage);
        
        // Form submit event listener
        const form = document.getElementById('attractionForm');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm();
        });
        
        // Initial calculation
        calculateDiscountPercentage();
        
        // Initialize user select options for existing items
        updateAvailableUserOptions();
    });
</script>
@endsection


