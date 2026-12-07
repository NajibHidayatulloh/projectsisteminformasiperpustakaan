
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Perpustakaan')</title>

 
 
    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #334155;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 21px;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 1px solid #334779;
        }

        .sidebar p {
            font-size: 11px;
            color: #94a3b8;
            margin: 20px 12px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 7px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        /* MAIN AREA */
        .main-area {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* HEADER */
        .topbar {
            height: 75px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
            border-bottom: 1px solid #e2e8f0;
        }

        .topbar h3 {
            color: #1e293b;
            font-size: 18px;
        }

        .user-info {
            font-size: 14px;
            color: #475569;
        }

        .logout-btn {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 9px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-left: 15px;
        }

        .logout-btn:hover {
            background: #fecaca;
        }

        /* CONTENT */
        .main-content {
            padding: 30px 35px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            min-height: 400px;
        }

        h1 {
            color: #1e293b;
            font-size: 24px;
            margin-bottom: 25px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
            text-align: left;
            padding: 15px;
            font-size: 13px;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        /* FORM */
        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        label {
            font-size: 14px;
            font-weight: bold;
            color: #334155;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main-area {
                margin-left: 190px;
            }

            .main-content {
                padding: 20px 15px;
            }

            .topbar {
                padding: 0 15px;
            }

            .content-card {
                overflow-x: auto;
            }
        }

/* DETAIL PAGE */
.detail-header {
    margin-bottom: 25px;
}

.detail-header p {
    color: #64748b;
    font-size: 14px;
    margin-top: -12px;
}

.detail-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.detail-card-header {
    background: #eff6ff;
    padding: 18px 22px;
    border-bottom: 1px solid #dbeafe;
}

.detail-card-header h3 {
    color: #1e40af;
    font-size: 16px;
}

.detail-card-body {
    padding: 20px;
}

.detail-row {
    display: grid;
    grid-template-columns: 180px 1fr;
    padding: 16px 10px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    color: #64748b;
    font-weight: bold;
}

.detail-value {
    color: #1e293b;
}

.detail-actions {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

@media (max-width: 600px) {
    .detail-row {
        grid-template-columns: 1fr;
        gap: 7px;
    }
}

        .pagination-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }
 
        .pagination-info {
            font-size: 13px;
            color: #64748b;
        }
 
        .pagination-list {
            display: flex;
            gap: 5px;
            list-style: none;
        }
 
        .pagination-list a,
        .pagination-list span {
            display: block;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            background: #e2e8f0;
            color: #334155;
        }
 
        .pagination-list a:hover {
            background: #cbd5e1;
        }
 
        .pagination-list .active span {
            background: #2563eb;
            color: white;
        }
 
        .pagination-list .disabled span {
            opacity: 0.5;
        }
 
 

    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h2>LIBRARY SYSTEM</h2>

        <p>Menu Utama</p>

        <a href="{{ route('dashboard') }}">Dashboard</a>

        <p>Manajemen Perpustakaan</p>

        <a href="{{ route('books.index') }}">Data Buku</a>
        <a href="{{ route('categories.index') }}">Kategori</a>
        <a href="{{ route('members.index') }}">Data Anggota</a>
        <a href="{{ route('borrowings.index') }}">Peminjaman</a>

        @auth
            @if(auth()->user()->role === 'admin')
                <p>Pengaturan</p>
                <a href="{{ route('users.index') }}">Manajemen Pengguna</a>
            @endif
        @endauth

    </aside>

    <!-- MAIN AREA -->
    <div class="main-area">

        <!-- HEADER -->
        <header class="topbar">

            <h3>@yield('title', 'Dashboard')</h3>

            <div class="user-info">

                @auth
                    {{ auth()->user()->name }}

                    <form action="{{ route('logout') }}"
                          method="POST"
                          style="display:inline;">
                        @csrf

                        <button type="submit" class="logout-btn">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>

        </header>

        <!-- CONTENT -->
        <main class="main-content">

            <div class="content-card">
                @yield('content')
            </div>

        </main>

        <!-- FOOTER -->
        <footer class="footer">
            &copy; 2026 Sistem Perpustakaan
        </footer>

    </div>

</body>
</html>
