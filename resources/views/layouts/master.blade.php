<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title') | {{ config('app.name', 'Laravel') }}</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        .swal2-popup { font-family: 'Nunito', sans-serif !important; border-radius: 15px !important; }
        .sticky-footer { padding: 1.5rem 0; }
    </style>
    
    @stack('css')
</head>

<body id="page-top">
    <div id="wrapper">
        @include('layouts.partials.sidebar')

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                @include('layouts.partials.topbar')

                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; 2026 <b>{{ config('app.name', 'BeautyMall World') }}</b></span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const togglers = document.querySelectorAll('#sidebarToggle, #sidebarToggleTop')
            const sidebar = document.querySelector('.sidebar')
            
            if (window.innerWidth < 768) {
                document.body.classList.add('sidebar-toggled')
                sidebar.classList.add('toggled')
            }

            togglers.forEach(btn => {
                btn.addEventListener('click', () => {
                    document.body.classList.toggle('sidebar-toggled')
                    sidebar.classList.toggle('toggled')
                })
            })

            const navLinks = document.querySelectorAll('.nav-item .nav-link[data-toggle="collapse"]')
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault()
                    const targetId = this.getAttribute('data-target') || this.getAttribute('href')
                    const target = document.querySelector(targetId)
                    const isShowing = target.classList.contains('show')

                    navLinks.forEach(otherLink => {
                        const otherTargetId = otherLink.getAttribute('data-target') || otherLink.getAttribute('href')
                        const otherTarget = document.querySelector(otherTargetId)
                        
                        if (otherTarget !== target) {
                            otherLink.classList.add('collapsed')
                            otherLink.setAttribute('aria-expanded', 'false')
                            otherTarget.classList.remove('show')
                        }
                    })

                    if (!isShowing) {
                        this.classList.remove('collapsed')
                        this.setAttribute('aria-expanded', 'true')
                        target.classList.add('show')
                    } else {
                        this.classList.add('collapsed')
                        this.setAttribute('aria-expanded', 'false')
                        target.classList.remove('show')
                    }
                })
            })

            const dropdownToggle = document.querySelectorAll('.dropdown-toggle')
            dropdownToggle.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault()
                    const parent = this.parentElement
                    const menu = parent.querySelector('.dropdown-menu')
                    
                    document.querySelectorAll('.dropdown.show').forEach(openDropdown => {
                        if (openDropdown !== parent) {
                            openDropdown.classList.remove('show')
                            openDropdown.querySelector('.dropdown-menu').classList.remove('show')
                        }
                    })

                    parent.classList.toggle('show')
                    menu.classList.toggle('show')
                })
            })

            window.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown.show').forEach(d => {
                        d.classList.remove('show')
                        d.querySelector('.dropdown-menu').classList.remove('show')
                    })
                }
            })
        })

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer
                toast.onmouseleave = Swal.resumeTimer
            }
        })

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            })
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            })
        @endif

        function deleteData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4e73df',
                cancelButtonColor: '#e74a3b',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit()
                }
            })
        }
    </script>

    @stack('js')
</body>
</html>