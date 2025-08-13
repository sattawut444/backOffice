@extends('layouts')

<style>
    /* Your styles here */
</style>

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>เลือก form Product</h4>
                            <p class="f-m-light mt-1">กรุณาเลือก form Product</p>
                        </div>
                        <div class="card-body">
                            <form id="search-form" class="card-body needs-validation" novalidate>
                                <div class="row g-3">
                                    <div class="col-sm-12">
                                        <div class="card-wrapper border rounded-3 light-card checkbox-checked">
                                            <h6 class="sub-title">form Product</h6>
                                            <div class="col-12">
                                                <select class="form-control" id="form_product" name="form_product" required>
                                                    <option value="" selected disabled>-- กรุณาเลือก form Product --</option>
                                                    @foreach ($list as $item)
                                                        <option value="{{ $item->form_product_id }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">
                                                    <div class="text-danger">กรุณาเลือก form Product</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('search-form');

            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();

                var form_product = document.getElementById('form_product');
                
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                } else {
                    var url = "{{ route('type_form_product_step2', '') }}/" + form_product.value;
                    window.location.href = url; // Use href for redirection
                }
            }, false);
        });
    </script>
@endsection
