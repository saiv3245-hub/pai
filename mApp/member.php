<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* จัดการความสูงของหน้าเว็บให้ Footer อยู่ล่างสุดเสมอ */
        body {
            display: flex;
            flex-direction: column;
            min-vh-100;
            overflow-x: hidden;
        }
        /* ปรับแต่ง Sidebar */
        .sidebar {
            width: 250px;
            min-height: calc(100vh - 56px); /* หักความสูงของ Top Navbar ออก */
            transition: all 0.3s;
        }
        /* เมื่อแสดงผลบนหน้าจอขนาดเล็ก (มือถือ) ให้ซ่อน Sidebar ไว้ก่อน */
        @media (max-width: 767.98px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.active {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container-fluid">
            <button class="btn btn-dark d-md-none me-2" id="sidebarToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            
            <a class="navbar-brand fw-bold" href="#"><i class="fa-solid fa-layer-group me-2"></i>MyDashboard</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="topNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fa-solid fa-bell me-1"></i> แจ้งเตือน</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle me-1"></i> ผู้ใช้งาน
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-menu-item dropdown-item" href="#">โปรไฟล์</a></li>
                            <li><a class="dropdown-menu-item dropdown-item" href="#">ตั้งค่า</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-menu-item dropdown-item text-danger" href="#">ออกจากระบบ</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="d-flex flex-grow-1">
        
        <div class="sidebar bg-white border-end shadow-sm" id="sidebarMenu">
            <div class="p-3">
                <span class="text-muted text-uppercase fw-bold fs-7">เมนูหลัก</span>
                <ul class="nav flex-column mt-2">
                    <li class="nav-item mb-1">
                        <a href="index.php" class="nav-link text-dark bg-light rounded p-2">
                            <i class="fa-solid fa-house me-2 text-primary"></i> หน้าแรก
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="bmi.php" class="nav-link text-dark p-2">
                            <i class="fa-solid fa-chart-line me-2 text-success"></i> ดัชนีมวลกาย
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="member.php" class="nav-link text-dark p-2">
                            <i class="fa-solid fa-chart-line me-2 text-success"></i> สมาชิก
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="contact.php" class="nav-link text-dark p-2">
                            <i class="fa-solid fa-circle me-2 text-secondary"></i> ผู้พัฒนา
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="flex-grow-1 p-4">

            <form name="form1" action="member_exc.php" method="POST">
            <table border="1" align="center" width="80%">
                <tr>
                    <td>บัตรประชาชน</td>
                    <td><input type="text" id="member_cid" name="member_cid" ></td>
                </tr>
                <tr>
                    <td>ชื่อ</td>
                    <td><input type="text" id="member_fname" name="member_fname" ></td>
                </tr>
                <tr>
                    <td>นามสกุล</td>
                    <td><input type="text" id="member_lname" name="member_lname" ></td>
                </tr>
                <tr>
                    <td>วันเดือนปีเกิด</td>
                    <td><input type="date" id="member_birthday" name="member_birthday" ></td>
                </tr>
                <tr>
                    <td>อายุ</td>
                    <td><input type="number" id="member_age" name="member_age" ></td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" id="member_sex" name="member_sex" value="M" >
                        <label for="M">ชาย</label><br>
                        <input type="radio" id="member_sex" name="member_sex" value="F">
                        <label for="F">หญิง</label><br>
                        <input type="radio" id="member_sex" name="member_sex" value="N">
                        <label for="N">ไม่ระบุ</label><br>
                    </td>
                </tr>
                <tr>
                    <td>ที่อยู่</td>
                    <td><textarea id="member_address" name="member_address" rows="5" cols="30" ></textarea></td>
                </tr>
                <tr>
                    <td>ตำบล</td>
                    <td>
                        <select id="member_subdistric" name="member_subdistric" >
                            <option value="sdt1">นครปฐม</option>
                            <option value="sdt2">หนองปากโลง</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>อำเภอ</td>
                    <td>
                        <select id="member_distric" name="member_distric" >
                            <option value="dt1">เมืองนครปฐม</option>
                            <option value="dt2">นครชัยศรี</option>
                            <option value="dt3">สามพราน</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>จังหวัด</td>
                    <td>
                        <select id="member_province" name="member_province" >
                            <option value="pv1">กรุงเทพมหานคร</option>
                            <option value="pv2">นครปฐม</option>
                            <option value="pv3">ราชบุรี</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>รหัสไปรษณีย์</td>
                    <td><input type="text" id="member_postcode" name="member_postcode" ></td>
                </tr>
                <tr>
                    <td>เบอร์โทร</td>
                    <td><input type="text" id="member_mobile" name="member_mobile" ></td>
                </tr>
                <tr>
                    <td>สถานะ</td>
                    <td>
                        <input type="radio" id="member_status" name="member_status" value="S" >
                        <label for="M">โสด</label><br>
                        <input type="radio" id="member_status" name="member_status" value="M">
                        <label for="M">สมรส</label><br>
                        <input type="radio" id="member_status" name="member_status" value="D">
                        <label for="M">หย่าร้าง</label><br>
                    </td>

                </tr>
                <tr>
                    <td><input type="hidden" id="chk" name="chk" value="insert"></td>
                    <td><input type="submit" name="Submit" value="ประมวลผล" /></td>
                </tr>
            </table>
            </form>
        </div>

    </div>

    <footer class="bg-dark text-white-50 text-center py-3 border-top mt-auto">
        <div class="container">
            <small>&copy; 2026 Paisan.CS. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebarMenu').classList.toggle('active');
        });
    </script>
</body>
</html>