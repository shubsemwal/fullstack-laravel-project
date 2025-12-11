<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo Start -->
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/t_and_a.png') }}" alt="Logo" class="img-fluid" style="max-height: 40px;">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>                         
                            <li class="nav-item dropdown position-static d-none d-lg-block">
                                <a class="nav-link" href="{{ route('showAllProducts') }}">Products</a>
                                <div class="nav-link dropdown-menu mt-1">
                                    <div class="container">
                                        <div class="row">
                                            <!-- LEFT SIDE: Main Categories Navigation -->
                                            <div class="col-md-3 border-end">
                                                <ul class="nav flex-column main-category-nav subcategory-list">
                                                    @if(isset($mainCategories) && $mainCategories->count())
                                                        @foreach ($mainCategories as $main)
                                                            <li class="nav-item main-category-item" data-id="main-{{ $main->id }}">
                                                                <a class="nav-link" href="{{ route('products.by-main-category', $main->slug) }}">
                                                                    {{ $main->name }}
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    @else
                                                        <li class="nav-item text-muted px-3"></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            <!-- RIGHT SIDE: Product Categories and Subcategories Content -->
                                            <div class="col-md-9">
                                                @if(isset($mainCategories) && $mainCategories->count())
                                                    @foreach ($mainCategories as $main)
                                                        <div class="main-category-content d-none" id="main-{{ $main->id }}">
                                                            <div class="row">
                                                                @if($main->productCategories && $main->productCategories->count())
                                                                    @foreach ($main->productCategories as $category)
                                                                        <div class="col-md-4  text-center">
                                                                            <a href="{{ route('products.by-category', ['mainCategorySlug' => $main->slug, 'categorySlug' => $category->slug]) }}" class="text-decoration-none text-dark">
                                                                                <div style="height: 140px;">
                                                                                    @if (!empty($category->image))                                                                              
                                                                                        <img src="{{ asset('storage/' . $category->image) }}" class="img-fluid" style="max-height: 140px;">
                                                                                    @else
                                                                                        <img src="{{ asset('images/t_and_a.png') }}" class="img-fluid" style="max-width: 140px; margin-top: 50px;" >
                                                                                    @endif
                                                                                </div>
                                                                                <h6 class="fw-bold category-link" style="font-size: 15px;">{{ $category->name }}</h6>
                                                                            </a>                                                                           
                                                                            @if($category->subcategories && $category->subcategories->count())
                                                                                <ul class="list-unstyled subcategory-list d-inline-block text-start">
                                                                                    @foreach ($category->subcategories as $sub)
                                                                                        <li>
                                                                                            <a href="{{ route('products.by-subcategory', ['mainCategorySlug' => $main->slug, 'categorySlug' => $category->slug, 'subCategorySlug' => $sub->slug,]) }}" class="text-muted">
                                                                                                {{ \Illuminate\Support\Str::limit($sub->name , 23,'..') }}
                                                                                            </a>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            @else
                                                                                <p class="text-muted"></p>
                                                                            @endif
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    <div class="col-12">
                                                                        <p class="text-muted"></p>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="col-12">
                                                        <p class="text-muted"></p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li> 
                            {{-- Mobile Menu – Products Dropdown --}}
                            <li class="nav-item d-lg-none">
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ route('showAllProducts') }}" class="nav-link menu-link">Products</a>
                                    <span class="toggle-icon" >&#x25BC; </span>
                                </div>
                                <ul class="list-group" >
                                    @foreach ($mainCategories as $main)
                                        <li class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="{{ route('products.by-main-category', $main->slug) }}" class="main-category-link">
                                                    {{ \Illuminate\Support\Str::limit($main->name, 25, '...') }}
                                                </a>
                                                @if ($main->productCategories->count())
                                                    <span class="toggle-icon">&#x25BC;</span>
                                                @endif
                                            </div>
                                            @if ($main->productCategories->count())
                                                <ul class="list-group">
                                                    @foreach ($main->productCategories as $category)
                                                        <li class="list-group-item border-none">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <a href="{{ route('products.by-category', ['mainCategorySlug' => $main->slug, 'categorySlug' => $category->slug]) }}" class="sub-category-link">
                                                                    {{ \Illuminate\Support\Str::limit($category->name, 30, '..') }}
                                                                </a>
                                                                @if ($category->subcategories->count())
                                                                    <span class="toggle-icon">&#x25BC;</span>
                                                                @endif
                                                            </div>
                                                            @if ($category->subcategories->count())
                                                                <ul class="list-group">
                                                                    @foreach ($category->subcategories as $subcategory)
                                                                        <li class="list-group-item border-none">
                                                                            <a href="{{ route('products.by-subcategory', ['mainCategorySlug' => $main->slug, 'categorySlug' => $category->slug, 'subCategorySlug' => $subcategory->slug,]) }}" class="sub-category-link">
                                                                                {{ \Illuminate\Support\Str::limit($subcategory->name, 25, '...') }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </li>                                           
                            <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('oem.odm') }}">OEM & ODM</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('blog') }}">Blog</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact Us</a></li>
                            <!-- <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Gallery</a></li> -->
                        </ul>
                    </div>
                    <div class="align-items-center ">
                        <form action="{{ route('search.products') }}" method="GET" onsubmit="return false;" class="search-form d-flex align-items-center">
                            <input type="text" name="search" id="searchInput" class="search-input" placeholder="Search..." autocomplete="off">
                            <button type="button" class="search-toggle" id="searchToggle">
                                <i class="fa fa-search text-dark"></i>
                            </button>
                            <div id="liveResults" class="result-box bg-white shadow rounded d-none position-absolute mt-2"></div>
                        </form>
                    </div>
                </div>
                <!-- Mobile -->
                <div class="d-lg-none d-flex align-items-center">
                    <form action="{{ route('search.products') }}" method="GET" onsubmit="return false;" 
                        class="search-form1 d-flex align-items-center position-relative">
                        
                        <input type="text" name="search" id="searchInput1" class="search-input1" 
                            placeholder="Search..." autocomplete="off">
                        
                        <button type="button" class="search-toggle1" id="searchToggle1">
                            <i class="fa fa-search text-dark fs-5"></i>
                        </button>

                    </form>
                    <div class="navbar-toggle"></div>
                </div>
                <div id="liveResults1" 
                    class="result-box1 bg-white shadow rounded d-none position-absolute mt-2">
                </div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const items = document.querySelectorAll(".main-category-item");
        const contents = document.querySelectorAll(".main-category-content");

        // Function to show the matching category
        const showCategory = (id) => {
            contents.forEach(c => c.classList.add("d-none"));
            const target = document.getElementById(id);
            if (target) target.classList.remove("d-none");

            items.forEach(i => {
                const link = i.querySelector('.nav-link');
                link.classList.remove("active");
            });
            
            const activeItem = Array.from(items).find(i => i.getAttribute("data-id") === id);
            if (activeItem) {
                const activeLink = activeItem.querySelector('.nav-link');
                activeLink.classList.add("active");
            }
        };

        // Show first by default
        if (items.length) {
            const firstId = items[0].getAttribute("data-id");
            showCategory(firstId);
        }

        // Change on hover
        items.forEach(item => {
            item.addEventListener("mouseenter", function () {
                const id = this.getAttribute("data-id");
                showCategory(id);
            });
        });

        // Prevent links from triggering dropdown toggle
        document.querySelectorAll('.main-category-link, .sub-category-link, .menu-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        const $form = $('.search-form');
        const $input = $('#searchInput');
        const $toggle = $('#searchToggle');
        const $results = $('#liveResults');

         let debounce;
        let autoCloseTimeout;

        const closeSearch = () => {
            $form.removeClass('expanded');
            $input.val('');
            $results.empty().addClass('d-none').removeClass('show');
        };

        const startAutoCloseTimer = () => {
            clearTimeout(autoCloseTimeout);
            autoCloseTimeout = setTimeout(() => {
                if ($input.val().trim() === '') {
                    closeSearch();
                }
            }, 3000); // 3 seconds
        };

        $toggle.on('click', function () {
            $form.addClass('expanded');
            $input.focus();

            if ($input.val().trim() === '') {
                startAutoCloseTimer();
            }
        });

        $input.on('keyup', function () {
            clearTimeout(debounce);
            clearTimeout(autoCloseTimeout);

            const query = $input.val().trim();

            if (query.length === 0) {
                startAutoCloseTimer();
            }

            debounce = setTimeout(() => {
                if (query.length >= 1) {
                    $.ajax({
                        url: "{{ route('search.products') }}",
                        type: "GET",
                        data: { search: query },
                        beforeSend: () => {
                            $results
                                .removeClass('show d-none')
                                .html('<div class="p-2 text-muted">Searching...</div>');

                            void $results[0].offsetWidth;
                            $results.addClass('show');
                        },
                        success: (response) => {
                            $results
                                .removeClass('show')
                                .html(response);

                            // Force animation replay
                            void $results[0].offsetWidth;
                            $results.addClass('show');
                        },
                        error: () => {
                            $results
                                .removeClass('show')
                                .html('<div class="text-danger p-2">Something went wrong.</div>');

                            void $results[0].offsetWidth;
                            $results.addClass('show');
                        }
                    });
                } else {
                    $results.empty().addClass('d-none').removeClass('show');
                }
            }, 300);
        });
        // Close results when clicking outside
        $(document).on('click', function (event) {
            const isClickInside = $(event.target).closest('#liveResults, #searchInput, #searchToggle').length > 0;
            if (!isClickInside) {
                closeSearch();
            }
        });
    });
</script>
<script>
    $(document).ready(function () {
        const $form = $('.search-form1');
        const $input = $('#searchInput1');
        const $toggle = $('#searchToggle1');
        const $results = $('#liveResults1');

        let debounce;
        let autoCloseTimeout;

        const closeSearch = () => {
            $form.removeClass('expanded');
            $input.val('');
            $results.empty().addClass('d-none').removeClass('show');
        };

        const startAutoCloseTimer = () => {
            clearTimeout(autoCloseTimeout);
            autoCloseTimeout = setTimeout(() => {
                if ($input.val().trim() === '') {
                    closeSearch();
                }
            }, 3000); // 3 seconds
        };

        $toggle.on('click', function () {
            $form.addClass('expanded');
            $input.focus();

            if ($input.val().trim() === '') {
                startAutoCloseTimer();
            }
        });

        $input.on('keyup', function () {
            clearTimeout(debounce);
            clearTimeout(autoCloseTimeout);

            const query = $input.val().trim();

            if (query.length === 0) {
                startAutoCloseTimer();
            }

            debounce = setTimeout(() => {
                if (query.length >= 1) {
                    $.ajax({
                        url: "{{ route('search.products') }}",
                        type: "GET",
                        data: { search: query },
                        beforeSend: () => {
                            $results
                                .removeClass('d-none')
                                .html('<div class="p-2 text-muted">Searching...</div>');

                            void $results[0].offsetWidth;
                            $results.addClass('show');
                        },
                        success: (response) => {
                            $results
                                .removeClass('d-none')
                                .html(`
                                    <div class="d-flex justify-content-end p-2 border-bottom">
                                        <button type="button" id="closeLiveResults1" class="btn-close" aria-label="Close"></button>
                                    </div>
                                    ${response}
                                `);
                            void $results[0].offsetWidth;
                            $results.addClass('show');
                        },
                        error: () => {
                            $results
                                .removeClass('d-none')
                                .html(`
                                    <div class="d-flex justify-content-end p-2 border-bottom">
                                        <button type="button" id="closeLiveResults1" class="btn-close" aria-label="Close"></button>
                                    </div>
                                    <div class="text-danger p-2">Something went wrong.</div>
                                `);
                            void $results[0].offsetWidth;
                            $results.addClass('show');
                        }
                    });
                } else {
                    $results.empty().addClass('d-none').removeClass('show');
                }
            }, 300);
        });

        $(document).on('click', '#closeLiveResults1', function () {
            closeSearch();
        });
    });
</script>