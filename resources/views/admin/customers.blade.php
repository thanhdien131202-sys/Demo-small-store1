<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Khách hàng</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin/customers.css') }}" />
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
          <a href="{{ url('/admin/promotion') }}" class="menu-link">Khuyến mãi</a>
        </div>

        <div class="menu-section">
          <h2>KINH DOANH</h2>
          <a href="{{ url('/admin/business') }}" class="menu-link">Báo cáo</a>
          <a href="#" class="menu-link active">Khách hàng</a>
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
        <h1 class="headline">Khách hàng</h1>
        <p class="subhead">Quản lý danh sách và thông tin khách hàng</p>
      </div>

      <div class="toolbar-actions">
        <button class="button-new">+ Thêm khách hàng</button>
        <div class="action-group">
          <button class="icon-button" aria-label="Thông báo">🔔</button>
          <div class="profile-mini">
            <img src="https://i.pravatar.cc/32?img=1" alt="Avatar" class="profile-mini-avatar" />
            <div>
              <div class="profile-mini-name">Nguyễn Văn A</div>
              <div class="profile-mini-role">Chủ quản</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="metrics-grid">
      <div class="metric-card">
        <div class="metric-icon icon-teal">👥</div>
        <div class="metric-content">
          <div class="metric-label">Tổng khách hàng</div>
          <div class="metric-value">1,248</div>
          <div class="metric-change positive">↑ 12% so với tháng trước</div>
        </div>
      </div>
      <div class="metric-card">
        <div class="metric-icon icon-purple">👤</div>
        <div class="metric-content">
          <div class="metric-label">Khách hàng thân thiết</div>
          <div class="metric-value">328</div>
          <div class="metric-change neutral">26% khách hàng này</div>
        </div>
      </div>
      <div class="metric-card">
        <div class="metric-icon icon-gold">👑</div>
        <div class="metric-content">
          <div class="metric-label">VIP</div>
          <div class="metric-value">68</div>
          <div class="metric-change neutral">5% tổng khách hàng</div>
        </div>
      </div>
      <div class="metric-card">
        <div class="metric-icon icon-green">📊</div>
        <div class="metric-content">
          <div class="metric-label">Doanh thu từ KH</div>
          <div class="metric-value">278.650.000đ</div>
          <div class="metric-change positive">↑ 18% so với tháng trước</div>
        </div>
      </div>
    </div>

    <div class="filter-bar">
      <label class="search-field-compact">
        <span class="search-icon">🔍</span>
        <input type="text" placeholder="Tìm kiếm khách hàng..." />
      </label>
      <div class="filter-group">
        <select class="filter-select">
          <option>Tất cả nhóm</option>
          <option>VIP</option>
          <option>Thành viên</option>
          <option>Mới</option>
        </select>
        <select class="filter-select">
          <option>Tất cả trạng thái</option>
          <option>Hoạt động</option>
          <option>Không hoạt động</option>
        </select>
        <select class="filter-select">
          <option>Sắp xếp: Mới nhất</option>
          <option>Sắp xếp: Cũ nhất</option>
          <option>Sắp xếp: Tên A-Z</option>
        </select>
      </div>
      <button class="button-filter">Lọc</button>
    </div>

    <div class="customers-layout">
      <div class="customers-table-container">
        <div class="customers-table">
          <div class="table-header">
            <input type="checkbox" class="select-all" />
            <span>KHÁCH HÀNG</span>
            <span>NHÓM KHÁCH</span>
            <span>SĐT</span>
            <span>TỔNG CHI TIÊU</span>
            <span>LẦN MUA</span>
            <span>TRẠNG THÁI</span>
            <span>NGÀY TẠO</span>
            <span></span>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=5" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Nguyễn Hoàng Nam</span>
            </div>
            <span class="badge badge-vip">VIP</span>
            <span>0987 654 321</span>
            <span>15.680.000đ</span>
            <span>1,568</span>
            <span class="status active">Hoạt động</span>
            <span>20/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=3" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Trần Thu Hà</span>
            </div>
            <span class="badge badge-member">Thành viết</span>
            <span>0901 234 567</span>
            <span>8.450.000đ</span>
            <span>845</span>
            <span class="status active">Hoạt động</span>
            <span>19/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=2" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Lê Minh Tuấn</span>
            </div>
            <span class="badge badge-member">Thành viết</span>
            <span>0932 765 432</span>
            <span>7.260.000đ</span>
            <span>726</span>
            <span class="status active">Hoạt động</span>
            <span>18/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=4" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Phạm Quỳnh Anh</span>
            </div>
            <span class="badge badge-member">Thành viết</span>
            <span>0912 345 678</span>
            <span>6.890.000đ</span>
            <span>689</span>
            <span class="status active">Hoạt động</span>
            <span>16/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=6" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Bùi Quốc Huy</span>
            </div>
            <span class="badge badge-vip">VIP</span>
            <span>0978 123 456</span>
            <span>12.500.000đ</span>
            <span>1,250</span>
            <span class="status active">Hoạt động</span>
            <span>15/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=7" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Đỗ Mai Phương</span>
            </div>
            <span class="badge badge-new">Mới</span>
            <span>0334 567 890</span>
            <span>980.000đ</span>
            <span>98</span>
            <span class="status active">Hoạt động</span>
            <span>14/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=8" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Võ Thành Đạt</span>
            </div>
            <span class="badge badge-new">Mới</span>
            <span>0356 789 123</span>
            <span>750.000đ</span>
            <span>75</span>
            <span class="status inactive">Không hoạt động</span>
            <span>10/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>

          <div class="table-row">
            <input type="checkbox" class="row-check" />
            <div class="customer-cell">
              <img src="https://i.pravatar.cc/40?img=9" alt="Avatar" class="customer-avatar" />
              <span class="customer-name">Nguyễn Thảo Vy</span>
            </div>
            <span class="badge badge-new">Mới</span>
            <span>0378 246 135</span>
            <span>560.000đ</span>
            <span>56</span>
            <span class="status inactive">Không hoạt động</span>
            <span>05/04/2024</span>
            <button class="action-menu">⋯</button>
          </div>
        </div>

        <div class="pagination">
          <span class="pagination-info">Hiển thị 1 - 8 trên tổng số 1,248 khách hàng</span>
          <div class="pagination-controls">
            <button class="pagination-btn">‹</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <button class="pagination-btn">...</button>
            <button class="pagination-btn">156</button>
            <button class="pagination-btn">›</button>
          </div>
          <select class="per-page-select">
            <option>8 / trang</option>
            <option>10 / trang</option>
            <option>20 / trang</option>
            <option>50 / trang</option>
          </select>
        </div>
      </div>

      <aside class="customer-detail-panel">
        <button class="close-panel">✕</button>
        
        <div class="customer-header">
          <img src="https://i.pravatar.cc/80?img=1" alt="Avatar" class="customer-detail-avatar" />
          <div class="customer-header-info">
            <h3 class="customer-header-name">Nguyễn Hoàng Nam</h3>
            <div class="customer-header-badge">
              <span class="badge-vip-large">VIP</span>
            </div>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="detail-title">THÔNG TIN LIÊN HỆ</h4>
          <div class="detail-field">
            <span class="detail-label">Điện thoại</span>
            <span class="detail-value">0987 654 321</span>
          </div>
          <div class="detail-field">
            <span class="detail-label">Email</span>
            <span class="detail-value">namnguyenhoang@gmail.com</span>
          </div>
          <div class="detail-field">
            <span class="detail-label">Ngày sinh</span>
            <span class="detail-value">23/08/1990</span>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="detail-title">TỔNG QUẢN</h4>
          <div class="detail-stat">
            <div class="stat-item">
              <span class="stat-label">Tổng chi tiêu</span>
              <span class="stat-value">15.680.000đ</span>
            </div>
            <div class="stat-item">
              <span class="stat-label">Lần mua</span>
              <span class="stat-value">1.568 đơn</span>
            </div>
          </div>
          <div class="detail-stat">
            <div class="stat-item">
              <span class="stat-label">Ngày tham gia</span>
              <span class="stat-value">20/04/2024</span>
            </div>
            <div class="stat-item">
              <span class="stat-label">Lần mua gần nhất</span>
              <span class="stat-value">24 lần</span>
            </div>
          </div>
        </div>

        <div class="detail-section">
          <h4 class="detail-title">GHI CHÚ</h4>
          <div class="detail-note">
            Khách quan, thường xuyên gọi trà sữa và cà phê đen trên nấc
          </div>
        </div>

        <div class="detail-actions">
          <button class="btn-secondary">Chỉnh sửa</button>
          <button class="btn-secondary">Xem lịch sử</button>
        </div>

        <div class="detail-section">
          <h4 class="detail-title">LỊCH SỬ ĐƠN HÀNG</h4>
          <div class="order-timeline">
            <div class="order-item">
              <span class="order-date">20/04/2024</span>
              <span class="order-ref">#HD4020-0156</span>
              <span class="order-value">450.000đ</span>
            </div>
            <div class="order-item">
              <span class="order-date">18/04/2024</span>
              <span class="order-ref">#HD4018-0298</span>
              <span class="order-value">150.000đ</span>
            </div>
            <div class="order-item">
              <span class="order-date">16/04/2024</span>
              <span class="order-ref">#HD4016-0077</span>
              <span class="order-value">210.000đ</span>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </main>
</div>
</body>
</html>
