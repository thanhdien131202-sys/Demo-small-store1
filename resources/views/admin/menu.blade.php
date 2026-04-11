<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Thực đơn</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
</head>
<body>
    <div class="admin-dashboard">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">F</div>
                <div>
                    <p class="brand-label">FoodFlow</p>
                    <p class="brand-subtitle">Quản trị</p>
                </div>
            </div>
            <nav class="menu">
                <div class="menu-section">
                    <h2>Tổng quan</h2>
                    <a href="{{ url('/admin') }}" class="menu-link">Dashboard</a>
                </div>
                <div class="menu-section">
                    <h2>Cửa hàng</h2>
                    <a href="{{ url('/admin/menu') }}" class="menu-link active">Thực đơn</a>
                    <a href="{{ url('/admin/inventory') }}" class="menu-link">Kho nguyên liệu</a>
                    <a href="{{ url('/admin/tables') }}" class="menu-link">Sơ đồ bàn</a>
                </div>
                <div class="menu-section">
                    <h2>Nhân sự</h2>
                    <a href="{{ url('/admin/personnel') }}" class="menu-link">Nhân viên</a>
                    <a href="{{ url('/admin/schedule') }}" class="menu-link">Lịch ca</a>
                </div>
                <div class="menu-section">
                    <h2>Kinh doanh</h2>
                    <a href="{{ url('/admin/business') }}" class="menu-link">Báo cáo</a>
                    <a href="{{ url('/admin/promotion') }}" class="menu-link">Khuyến mãi</a>
                    <a class="menu-link">Khách hàng</a>
                </div>
            </nav>
            <div class="profile-card">
                <div class="profile-avatar">NV</div>
                <div>
                    <p class="profile-name">Nguyễn Văn A</p>
                    <p class="profile-role">Chủ quán</p>
                </div>
            </div>
        </aside>

        <main class="workspace">
            <header class="topbar">
                <div>
                    <p class="headline">Thực đơn</p>
                    <p class="subhead">Quản lý danh sách món ăn và trạng thái bán hàng</p>
                </div>
                <div class="topbar-actions">
                    <button class="button-secondary button-refresh">Làm mới</button>
                    <button class="button-primary">Thêm món</button>
                </div>
            </header>

            <section class="menu-header">
                <div class="category-tabs">
                    <button class="tab active">Tất cả món<span>38</span></button>
                    <button class="tab"><a href="{{ route('menu.filter', 1) }}">Trà sữa</a><span>10</span></button>
                    <button class="tab"><a href="{{ route('menu.filter', 2) }}">Cà Phê</a><span>10</span></button>
                    <button class="tab"><a href="{{ route('menu.filter', 3) }}">Bánh ngọt</a><span>8</span></button>
                    <button class="tab"><a href="{{ route('menu.filter', 4) }}">Món chính</a><span>12</span></button>
                </div>

                <div class="control-row">
                    <label class="search-field">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Tìm kiếm món ăn..." />
                    </label>
                    <div class="filter-actions">
                        <button class="button-secondary">Sắp xếp: Nhiều người mua</button>
                        <button class="button-secondary">Bộ lọc</button>
                    </div>
                </div>
            </section>

            <section class="item-grid">
             @foreach ($menus as $menu)
                <article class="item-card">
                   <div class="item-image" 
     style="background-image:url('https://source.unsplash.com/300x300/?{{ urlencode($menu->name) }}');">
</div>
                    <div class="item-body">
                        <p class="item-name">{{ $menu->name }}</p>
                        <div class="item-meta">
                            <span class="item-price">{{ number_format($menu->price, 0, ',', '.') }}₫</span>
                        </div>
                        <div class="item-tags">
                            <span class="badge badge-status">Đang bán</span>
                            <span class="item-note">Sữa</span>
                        </div>
                    </div>
                </article>
            @endforeach
            </section>

            <footer class="pagination-row">
                <p>Hiển thị 1 - 8 trên tổng số 36 món</p>
                <div class="pagination-controls">
                    <button class="page-button">‹</button>
                    <button class="page-button active">1</button>
                    <button class="page-button">2</button>
                    <button class="page-button">›</button>
                </div>
            </footer>
        </main>
    </div>
    <script src="{{ asset('js/admin/refresh.js') }}"></script>
</body>
</html>
