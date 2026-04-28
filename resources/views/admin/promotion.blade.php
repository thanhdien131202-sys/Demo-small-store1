<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Khuyến mãi</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin/promotion.css') }}" />
</head>
<body>
<div class="admin-dashboard">
  <aside class="sidebar">
    <div>
      <div class="brand">
        <div class="brand-icon">F</div>
        <div>
          <p class="brand-label">FoodFlow</p>
          <p class="brand-subtitle">Quản trị</p>
        </div>
      </div>

      <div class="menu">
        <div class="menu-section">
          <h2>TỔNG QUAN</h2>
          <a href="{{ url('/admin/dashboard') }}" class="menu-link">Dashboard</a>
        </div>

        <div class="menu-section">
          <h2>CỬA HÀNG</h2>
          <a href="{{ url('/admin/menu') }}" class="menu-link">Thực đơn</a>
          <a href="{{ url('/admin/inventory') }}" class="menu-link">Kho nguyên liệu</a>
          <a href="{{ url('/admin/tables') }}" class="menu-link">Sơ đồ bàn</a>
        </div>

        <div class="menu-section">
          <h2>NHÂN SỰ</h2>
          <a href="{{ url('/admin/personnel') }}" class="menu-link">Nhân viên</a>
          <a href="{{ url('/admin/promotion') }}" class="menu-link active">Khuyến mãi</a>
        </div>

        <div class="menu-section">
          <h2>KINH DOANH</h2>
          <a href="{{ url('/admin/business') }}" class="menu-link">Báo cáo</a>
          <a href="{{ url('/admin/customers') }}" class="menu-link">Khách hàng</a>
        </div>
      </div>
    </div>

    <div class="profile-card">
      <div class="profile-avatar">NV</div>
      <div>
        <p class="profile-name">Nguyễn Văn A</p>
        <p class="profile-role">Chủ quản</p>
      </div>
    </div>
  </aside>

  <main class="workspace">
    <div class="page-header">
      <div class="page-title-block">
        <h1 class="headline">Khuyến mãi</h1>
        <p class="subhead">Quản lý chương trình ưu đãi, doanh thu và hiệu quả chiến dịch.</p>
      </div>

      <div class="toolbar-actions">
        <button class="button-new">Tấm khuyến mãi</button>
        <div class="action-group">
          <button class="button-secondary">
            Tất cả
            <span class="filter-pill">4</span>
          </button>
          <button class="button-refresh">Xuất báo cáo</button>
          <button class="icon-button" aria-label="Thông báo">🔔</button>
        </div>
      </div>
    </div>

    <div class="filter-row">
      <label class="search-field">
        <span class="search-icon">🔍</span>
        <input type="text" placeholder="Tìm kiếm khuyến mãi..." />
      </label>
      <div class="select-group">
        <select>
          <option>Trạng thái: Tất cả</option>
          <option>Đang chạy</option>
          <option>Đã kết thúc</option>
          <option>Chưa kích hoạt</option>
        </select>
      </div>
      <button class="button-primary">Lọc</button>
    </div>

    <div class="dashboard-grid">
      <section class="table-card">
        <div class="card-header">
          <div>
            <h2>Danh sách khuyến mãi</h2>
            <p class="card-subtitle">Theo dõi chương trình, lượt sử dụng và doanh thu của mỗi chiến dịch.</p>
          </div>
          <div class="page-size">
            <span>10 / trang</span>
          </div>
        </div>

        <div class="promo-table">
          <div class="promo-row header-row">
            <span>#</span>
            <span>Chương trình</span>
            <span>Thời gian</span>
            <span>Sử dụng</span>
            <span>Doanh thu</span>
            <span></span>
          </div>

          <div class="promo-row">
            <span>1</span>
            <div class="promo-info">
              <div class="promo-badge promo-green">%</div>
              <div class="promo-info-text">
                <div class="promo-name">Giảm 20% đồ uống</div>
                <div class="promo-note">Giảm giá 60%</div>
              </div>
            </div>
            <span>01/04/2024 – 30/04/2024</span>
            <span>540</span>
            <span class="revenue-pill">208 tr</span>
            <button class="action-button">⋯</button>
          </div>

          <div class="promo-row">
            <span>2</span>
            <div class="promo-info">
              <div class="promo-badge promo-gold">🛒</div>
              <div class="promo-info-text">
                <div class="promo-name">Mua 2 tặng 1</div>
                <div class="promo-note">Với meat · Chở sả đi vân</div>
              </div>
            </div>
            <span>01/04/2024 – 30/04/2024</span>
            <span>340</span>
            <span class="revenue-pill">156 tr</span>
            <button class="action-button">⋯</button>
          </div>

          <div class="promo-row">
            <span>3</span>
            <div class="promo-info">
              <div class="promo-badge promo-sand">C</div>
              <div class="promo-info-text">
                <div class="promo-name">Combo bữa sáng</div>
                <div class="promo-note">Nhập + Xuất 30%</div>
              </div>
            </div>
            <span>01/04/2024 – 10/04/2024</span>
            <span>240</span>
            <span class="revenue-pill">104 tr</span>
            <button class="action-button">⋯</button>
          </div>

          <div class="promo-row">
            <span>4</span>
            <div class="promo-info">
              <div class="promo-badge promo-blue">F</div>
              <div class="promo-info-text">
                <div class="promo-name">Freeship</div>
                <div class="promo-note">Mua đãi tối 20%</div>
              </div>
            </div>
            <span>01/04/2024 – 10/03/2024</span>
            <span>320</span>
            <span class="revenue-pill">52 tr</span>
            <button class="action-button">⋯</button>
          </div>

          <div class="promo-row">
            <span>5</span>
            <div class="promo-info">
              <div class="promo-badge promo-purple">★</div>
              <div class="promo-info-text">
                <div class="promo-name">Ưu đãi thành viên</div>
                <div class="promo-note">Giảm giá hưu 18 thâm 5%</div>
              </div>
            </div>
            <span>31/07/2024</span>
            <span>30</span>
            <span class="revenue-pill">18 tr</span>
            <button class="action-button">⋯</button>
          </div>
        </div>

        <div class="pagination-bar">
          <span>Hiển thị 1 - 3 trên tổng số 8 khuyến mãi</span>
          <div class="pagination-controls">
            <button class="page-button">‹</button>
            <button class="page-button active">1</button>
            <button class="page-button">2</button>
            <button class="page-button">3</button>
            <button class="page-button">›</button>
          </div>
        </div>
      </section>

      <aside class="top-card">
        <div class="card-header">
          <h2>Top chương trình KM</h2>
        </div>
        <div class="top-card-list">
          <div class="top-card-item">
            <div class="top-card-rank">1</div>
            <div>
              <div class="top-card-title">Giảm 20% đồ uống</div>
              <div class="top-card-subtitle">208 tr</div>
            </div>
          </div>
          <div class="top-card-item">
            <div class="top-card-rank">2</div>
            <div>
              <div class="top-card-title">Mua 2 tặng 1</div>
              <div class="top-card-subtitle">156 tr</div>
            </div>
          </div>
          <div class="top-card-item">
            <div class="top-card-rank">3</div>
            <div>
              <div class="top-card-title">Combo bữa sáng</div>
              <div class="top-card-subtitle">104 tr</div>
            </div>
          </div>
          <div class="top-card-item active">
            <div class="top-card-rank">4</div>
            <div>
              <div class="top-card-title">Freeship</div>
              <div class="top-card-subtitle">52 tr</div>
            </div>
          </div>
          <div class="top-card-item">
            <div class="top-card-rank">5</div>
            <div>
              <div class="top-card-title">Ưu đãi thành viên</div>
              <div class="top-card-subtitle">18 tr</div>
            </div>
          </div>
        </div>
      </aside>
    </div>

    <section>
      <div class="section-header">
        <div>
          <h2>TRÌNH NĂNG</h2>
        </div>
      </div>
      <div class="card-grid">
        <article class="feature-card">
          <div class="card-icon icon-green">👥</div>
          <div class="card-content">
            <p class="card-title">Khách hàng thân thiết</p>
            <p class="card-description">Chiết khấu theo hàng, voucher</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
        <article class="feature-card">
          <div class="card-icon icon-gold">💰</div>
          <div class="card-content">
            <p class="card-title">Ưu đãi đơn hàng</p>
            <p class="card-description">Giảm giá hóa đơn, miễn phí thêm</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
        <article class="feature-card">
          <div class="card-icon icon-blue">🧺</div>
          <div class="card-content">
            <p class="card-title">Combo sản phẩm</p>
            <p class="card-description">Mua 2 tặng 1 mua sản phẩm tặng kèm</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
        <article class="feature-card">
          <div class="card-icon icon-purple">🚚</div>
          <div class="card-content">
            <p class="card-title">Freeship</p>
            <p class="card-description">Freeship toàn đơn, đơn trên nấc</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
      </div>
    </section>

    <section>
      <div class="section-header">
        <div>
          <h2>CHỨC NĂNG</h2>
        </div>
      </div>
      <div class="card-grid">
        <article class="feature-card">
          <div class="card-icon icon-green">👥</div>
          <div class="card-content">
            <p class="card-title">Nhóm khách hàng</p>
            <p class="card-description">+9 nhóm</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
        <article class="feature-card">
          <div class="card-icon icon-gold">🎟️</div>
          <div class="card-content">
            <p class="card-title">Phiếu giảm giá</p>
            <p class="card-description">+50 mã code</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
        <article class="feature-card">
          <div class="card-icon icon-blue">🔔</div>
          <div class="card-content">
            <p class="card-title">Thông báo khuyến mãi</p>
            <p class="card-description">Thông báo, quét SMS, Zalo</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
        <article class="feature-card">
          <div class="card-icon icon-purple">👁️</div>
          <div class="card-content">
            <p class="card-title">Ẩn hiện khuyến mãi</p>
            <p class="card-description">Ẩn/hiện chương trình</p>
          </div>
          <div class="card-arrow">›</div>
        </article>
      </div>
    </section>
  </main>
</div>
</body>
</html>
