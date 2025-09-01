<div class="sidebar-wrapper" data-layout="stroke-svg">
    <div>
        <div class="logo-wrapper"><a href="{{ route('dashboard') }}"><img class="img-fluid"
                    src="{{ asset('assets/images/logo/Logo-NOOXS.svg') }}" alt=""></a>
            <div class="back-btn"><i class="fa fa-angle-left"></i></div>
            <div class="toggle-sidebar">
                <svg class="stroke-icon sidebar-toggle status_toggle middle">
                    <use href="{{ asset('assets/svg/icon-sprite.svg#toggle-icon') }}"></use>
                </svg>
                <svg class="fill-icon sidebar-toggle status_toggle middle">
                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-toggle-icon') }}"></use>
                </svg>
            </div>
        </div>
        <div class="logo-icon-wrapper"><a href="{{ route('dashboard') }}"><img class="img-fluid"
                    src="{{ asset('assets/images/logo/logo-icon.png') }}" alt=""></a></div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn"><a href="{{ route('dashboard') }}"><img class="img-fluid"
                                src="{{ asset('assets/images/logo/logo-icon.png') }}" alt=""></a>
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                aria-hidden="true"></i></div>
                    </li>

                    <li class="sidebar-main-title">
                        <div>
                            <h6 class="lan-8">Dashboard</h6>
                        </div>
                    </li>

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                            href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-user') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-user') }}"></use>
                            </svg><span>Users</span></a>
                        <ul class="sidebar-submenu">
                            @if ($user = Auth::user())
                            @if ($user->type == 1 || $user->type == 2)
                            <li><a href="{{ route('userdashboard') }}">All Users</a></li>
                            <li><a href="{{ route('role_dashboard') }}">Role</a></li>
                            @endif
                            @endif
                            <li><a href="{{ route('users_view_dashboard') }}">User View</a></li>
                            <li><a href="{{ route('hoteluserdashboard') }}">User Hotel</a></li>
                            <li><a href="{{ route('users_company_dashboard') }}">Operator</a></li>
                            <li><a href="{{ route('users_trip_dashboard') }}">User Trip</a></li>
                            <li><a href="{{ route('rate_point_dashboard') }}">Rate Point</a></li>
                            <li><a href="{{ route('record_point_dashboard') }}">Record Point</a></li>
                            <li><a href="{{ route('withdrawals_dashboard') }}">Withdrawals</a></li>
                            {{-- <li><a href="{{ route('record_point_dashboard') }}">Record Point</a>
                    </li> --}}
                    <li><a href="{{ route('sign_in_user_dashboard') }}">Sign-In User(session)</a></li>
                </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                            <use href="../assets/svg/icon-sprite.svg#stroke-ecommerce"></use>
                        </svg>
                        <svg class="fill-icon">
                            <use href="../assets/svg/icon-sprite.svg#fill-ecommerce"></use>
                        </svg><span>Product management</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('dashboardlinktivity') }}">Linktivity</a></li>
                        <li><a href="{{ route('dashboardnta') }}">NTA</a></li>
                        <li><a href="{{ route('dashboardjtr') }}">JTR</a></li>
                        <li><a href="{{ route('dashboardAiralo') }}">Airalo</a></li>
                        <li><a href="{{ route('dashboardVacay') }}">Vacay</a></li>
                        <li><a href="{{ route('hotel_hokuto_dashboard') }}">Hotel Hakuto</a></li>
                        <li><a href="{{ route('attraction_dashboard') }}">Product Attraction </a></li>
                        <li><a href="{{ route('dashboardproducts') }}">Product</a></li>
                        <li><a href="{{ route('main_product_type_dashboard') }}">Product Type</a></li>
                        <!-- <li><a href="{{ route('products_group_price_dashboard') }}">Group Product Package Price
                                    Group</a></li> -->
                        <li><a href="{{ route('products_group_combo_dashboard') }}">Product Group Combo</a></li>
                        <li><a href="{{ route('addproductcustomize') }}">Product Customize</a></li>
                        <li><a href="{{ route('package_chat_dachboard') }}">Package Chat</a></li>
                        <!-- <li><a href="{{ route('addproductHotel') }}">Hotel form</a></li> -->

                    </ul>
                </li>

                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Product recommend</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('popular_products_dashboard') }}">List Product Recommend</a></li>
                        <li><a href="{{ route('popular_trip_dashboard') }}">Popular Trip Dashboard</a></li>
                        <li><a href="{{ route('recommend_trip_dashboard') }}">Popular Trip Dashboard</a></li>
                    </ul>
                </li>

                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Package management</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('package_product_dashboard') }}">Package Product </a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">

                        </svg>
                        <svg class="fill-icon">
                            <use href="../assets/svg/icon-sprite.svg#fill-ecommerce"></use>
                        </svg><span>Excel Report</span></a>
                    <ul class="sidebar-submenu">
                        {{-- <li><a href="{{ route('sales_report_customer_dashboard') }}">Sales Report Customer</a>
                </li>
                <li><a href="{{ route('sales_report_date_dashboard') }}">Sales Report Date</a></li>
                <li><a href="{{ route('sales_report_product_dashboard') }}">Sales Report Product</a></li>
                --}}
                <li><a href="{{ route('sales_ticket_issuance_report_dashboard') }}">รายงานการออกตั๋ว</a>
                </li>
                <li><a
                        href="{{ route('sales_summary_report_by_product_type_dashboard') }}">รายงานสรุปยอดขายตามประเภทสินค้า</a>
                </li>
                <li><a
                        href="{{ route('sales_order_report_by_product_code_dashboard') }}">รายงานใบสั่งขายตามรหัสสินค้า</a>
                </li>
                <li><a
                        href="{{ route('sales_summary_report_by_payment_method_dashboard') }}">รายงานสรุปยอดขายตามประเภทชำระเงิน</a>
                </li>
                <li><a href="{{ route('sales_type_dashboard') }}">ProductSystemJapXNooxs</a>
                </li>

                <li><a href="{{ route('coupons_dashboard') }}">Coupon</a>
                </li>
                </ul>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">

                        </svg>
                        <svg class="fill-icon">
                            <use href="../assets/svg/icon-sprite.svg#fill-ecommerce"></use>
                        </svg><span>Mac5 Report</span></a>
                    <ul class="sidebar-submenu">

                        <li><a href="{{ route('Mac5_purchase_order_dashboard') }}">ใบสั่งซื้อ</a>
                        </li>
                        <li><a href="{{ route('Mac5_no_vat_dashboard') }}">No Vat</a>
                        </li>
                        <li><a href="{{ route('Mac5_vat_dashboard') }}">Vat</a>
                        </li>
                        <li><a href="{{ route('Debtor_Code_dashboard') }}">Debtor Code</a>
                        </li>

                    </ul>


                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use href="{{ asset('assets/svg/icon-sprite.svg#fill-file') }}"></use>
                        </svg><span>Log</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('dashboard_price_product') }}">Log Product Price</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Coupon</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('dashboard_coupon') }}">List Coupon</a></li>
                        <!-- <li><a href="{{ route('dashboard_category') }}">All Category</a></li> -->
                    </ul>
                </li>
                <!-- <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Rewards</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('rewards_dashboard') }}">Rewards</a></li>
                        <li><a href="{{ route('eki_dashboard') }}">Eki</a></li>
                        <li><a href="{{ route('users_ranking_dashboard') }}">Ranking</a></li>
                        <li><a href="{{ route('stamp_check_dashboard') }}">Stamp Check</a></li>
                    </ul>
                </li> -->
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Form Products</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('dashboard_formproduct') }}">Manage Form Products</a></li>
                        <li><a href="{{ route('type_form_product') }}">list product of Form</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Orders</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('order_dashboard_all') }}"> All Orders</a></li>
                        <li><a href="{{ route('order_dashboard') }}">Pending Orders</a></li>
                        <li><a href="{{ route('order_dashboard_voucher') }}">Order Vouchers</a></li>
                        <li><a href="{{ route('orderdashboar_eticket') }}">Order E-Ticket</a></li>
                        <li><a href="{{ route('order_account_dashboard') }}">Order Account</a></li>
                        <li><a href="{{ route('currency_daily_list') }}">ตารางเปรียบเทียบค่าเงิน</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Product Categorys</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('maincategories_dashboard') }}">Regions & Provinces</a></li>
                        <li>
                            <a href="{{ route('mainsubcategories_dashboard1') }}">Product types</a>
                        </li>
                    </ul>

                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Trip Planner</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('region_trip_dashboard') }}">Region Trip</a></li>
                        <li><a href="{{ route('province_trip_dashboard') }}">Province Trip</a></li>
                        <li><a href="{{ route('city_trip_dashboard') }}">city Trip</a></li>
                        {{-- <li><a href="{{ route('attribute_trip_dashboard') }}">Attribute Trip</a>
                </li> --}}
                <li><a href="{{ route('tourism_trip_dashboard') }}">Tourism Trip</a></li>
                {{-- <li><a href="{{ route('hotel_trip_dashboard') }}">Hotel Trip</a></li> --}}
                {{-- <li><a href="{{ route('travel_type_dashboard') }}">Travel Type Trip</a></li> --}}
                {{-- <li><a href="{{ route('train_station_trip_dashboard') }}">Train Station Trip</a></li>
                --}}
                <li><a href="{{ route('transport_trip_dashboard') }}">Transport Trip</a></li>
                <li><a href="{{ route('trip_planner_model_dashboard') }}">Trip Planner Model</a></li>
                <li><a href="{{ route('trip_planner_model_esim_dashboard') }}">Product Esim Model</a></li>
                </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>E-Sim</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('OrderAiralo') }}">Order Airalo</a></li>
                        <li><a href="{{ route('OrderVacay') }}">Order Vacay</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>hotel_hokuto</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('order_hotels') }}">hotels</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Setting</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('country_dashboard') }}">Country</a></li>
                        <li><a href="{{ route('gallery.index') }}">Gallery</a></li>

                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Banners</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('home_page_dashboard') }}">Home Page</a></li>
                        <li><a href="{{ route('travel_page_dashboard') }}">Travel Page</a></li>
                        <li><a href="{{ route('attraction_page_dashboard') }}">Attraction Page</a></li>
                        <li><a href="{{ route('promotion_page_dashboard') }}">Promotion Page</a></li>
                        <li><a href="{{ route('flashsale_page_dashboard') }}">Flashsale Page</a></li>
                        <li><a href="{{ route('coupon_page_dashboard') }}">Coupon Page</a></li>
                        <li><a href="{{ route('onlinefair_page_dashboard') }}">Onlinefair Page</a></li>
                        <li><a href="{{ route('tripplanner_page_dashboard') }}">Tripplanner Page</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Language Variables</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('variable_dashboard') }}">Variables</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Online Fair</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('online_fair_dashboard') }}">List Online Fair</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Articles</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('article_website_template') }}">Website template</a></li>
                        <li><a href="{{ route('article_dashboard') }}">All articles</a></li>
                        <li><a href="{{ route('scraper_page') }}">AI for scraping articles</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>Discounts</span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('discount_code_dashboard') }}">All Discounts</a></li>
                    </ul>
                </li>
                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                        href="javascript:void(0)">
                        <svg class="stroke-icon">
                        </svg>
                        <svg class="fill-icon">
                            <use></use>
                        </svg><span>chatbot</span></a>
                    <ul class="sidebar-submenu">
                        {{-- <li><a href="{{ route('setline') }}">ตั้งค่า line chatbot</a>
                </li> --}}
                <li><a href="{{ route('product_data_dashboard') }}">จัดการข้อมูลสินค้า line chatbot</a></li>

                </ul>
                </li>

                </li>
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>
