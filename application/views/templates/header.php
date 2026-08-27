<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'GUL GOATRY FARMING' ?></title>
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/light/common.css') ?>">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ===== RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
        }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 240px;
            background: #ffffff;
            z-index: 1050;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            overflow-y: auto;
            transition: all 0.3s ease;
        }
        
        .sidebar-brand {
            padding: 20px 20px;
            text-align: center;
            border-bottom: 1px solid #eef0f3;
        }
        
        .sidebar-brand h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a2e;
            margin: 0;
        }
        
        .sidebar-brand h3 i {
            color: #4B49AC;
            margin-right: 8px;
        }
        
        .sidebar-brand small {
            font-size: 11px;
            color: #999;
            display: block;
            margin-top: 2px;
        }
        
        .sidebar-menu {
            padding: 15px 0;
        }
        
        .sidebar-menu .menu-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #aaa;
            padding: 10px 20px 5px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .sidebar-menu .menu-item a {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu .menu-item a:hover {
            background: #f7f8fa;
            color: #4B49AC;
        }
        
        .sidebar-menu .menu-item a.active {
            background: #f0f2ff;
            color: #4B49AC;
            border-left-color: #4B49AC;
            font-weight: 500;
        }
        
        .sidebar-menu .menu-item a i {
            width: 20px;
            margin-right: 12px;
            font-size: 15px;
            text-align: center;
        }
        
        .sidebar-menu .menu-item a .badge {
            margin-left: auto;
            background: #ff4757;
            color: #fff;
            font-size: 10px;
            padding: 1px 8px;
            border-radius: 10px;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
        }
        
        /* ===== HEADER ===== */
        .top-header {
            background: #ffffff;
            padding: 0 25px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #eef0f3;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        .top-header .left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .top-header .left .toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: #333;
            cursor: pointer;
        }
        
        .top-header .left h4 {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a2e;
            margin: 0;
        }
        
        .top-header .left h4 small {
            font-weight: 400;
            color: #999;
            font-size: 13px;
            margin-left: 6px;
        }
        
        .top-header .right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .top-header .right .search-box {
            position: relative;
        }
        
        .top-header .right .search-box input {
            padding: 6px 12px 6px 35px;
            border: 1px solid #eef0f3;
            border-radius: 6px;
            font-size: 13px;
            background: #f7f8fa;
            outline: none;
            width: 180px;
            transition: all 0.3s;
            color: #333;
        }
        
        .top-header .right .search-box input:focus {
            border-color: #4B49AC;
            background: #fff;
            width: 220px;
        }
        
        .top-header .right .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 13px;
        }
        
        .top-header .right .notif-btn {
            position: relative;
            background: none;
            border: none;
            font-size: 18px;
            color: #555;
            cursor: pointer;
            padding: 5px;
        }
        
        .top-header .right .notif-btn .dot {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 7px;
            height: 7px;
            background: #ff4757;
            border-radius: 50%;
        }
        
        .top-header .right .user-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            transition: all 0.2s;
            border: none;
            background: none;
        }
        
        .top-header .right .user-dropdown:hover {
            background: #f7f8fa;
        }
        
        .top-header .right .user-dropdown .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #4B49AC;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
        }
        
        .top-header .right .user-dropdown .name {
            font-size: 13px;
            font-weight: 500;
            color: #333;
        }
        
        .top-header .right .user-dropdown .arrow {
            font-size: 11px;
            color: #aaa;
        }
        
        /* ===== DROPDOWN MENU ===== */
        .dropdown-menu-custom {
            position: absolute;
            top: 50px;
            right: 0;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            min-width: 180px;
            padding: 6px 0;
            display: none;
            z-index: 1060;
            border: 1px solid #eef0f3;
        }
        
        .dropdown-menu-custom.show {
            display: block;
        }
        
        .dropdown-menu-custom a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 18px;
            color: #333;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.2s;
        }
        
        .dropdown-menu-custom a:hover {
            background: #f7f8fa;
            color: #4B49AC;
        }
        
        .dropdown-menu-custom a i {
            width: 16px;
            font-size: 14px;
            color: #888;
        }
        
        .dropdown-menu-custom .divider {
            height: 1px;
            background: #eef0f3;
            margin: 4px 0;
        }
        
        .dropdown-menu-custom .danger:hover {
            background: #fee;
            color: #dc3545;
        }
        
        .dropdown-menu-custom .danger i {
            color: #dc3545;
        }
        
        /* ===== CONTENT ===== */
        .content-wrapper {
            padding: 25px;
            min-height: calc(100vh - 60px);
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .top-header .left .toggle {
                display: block;
            }
        }
        
        @media (max-width: 576px) {
            .top-header .right .search-box {
                display: none;
            }
            .top-header .right .user-dropdown .name {
                display: none;
            }
            .top-header {
                padding: 0 15px;
            }
            .content-wrapper {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.3);z-index:1045;"></div>