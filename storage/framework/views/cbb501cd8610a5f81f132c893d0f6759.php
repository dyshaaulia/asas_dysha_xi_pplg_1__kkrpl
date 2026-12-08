<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About - PPLG</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/about.css')); ?>">
</head>
<body>

    <div class="container">

        <!-- NAVBAR -->
        <header class="navbar">

            <div class="brand">
                <div class="logo">
                    <span class="logo-line"></span>
                    <span class="logo-circle"></span>
                </div>

                <h3>
                    PENGEMBANGAN PERANGKAT<br>
                    LUNAK DAN GIM
                </h3>
            </div>

            <div class="separator"></div>

            <nav class="menu">

                <a href="<?php echo e(route('dashboard')); ?>">
                    Dashboard
                </a>

                <a href="<?php echo e(route('data.guru')); ?>">
                    Data Guru
                </a>

                <a href="<?php echo e(route('about')); ?>" class="active">
                    About
                </a>

            </nav>

            <div class="search">
                <svg viewBox="0 0 24 24">
                    <circle cx="10.5" cy="10.5" r="6.5"/>
                    <path d="M15.5 15.5L21 21"/>
                </svg>
            </div>

        </header>


        <!-- KONTEN ABOUT -->
        <main class="content">

            <!-- JUDUL -->
            <div class="heading">

                <div class="info-icon">
                    <span>i</span>
                </div>

                <div class="heading-text">
                    <h1>Tentang Pembuat</h1>
                    <p>Profil singkat pembuatan aplikasi ini</p>
                </div>

            </div>


            <!-- PROFIL PEMBUAT -->
            <div class="profile-section">

                <!-- FOTO PROFIL -->
                <div class="profile-photo">
    <img
        src="<?php echo e(asset('images/profil.png')); ?>"
        alt="Foto profil pembuat aplikasi">
</div>


                <!-- INFORMASI PROFIL -->
                <div class="profile-card">

                    <div class="profile-item">

                        <div class="profile-icon">
                            <svg viewBox="0 0 50 50">
                                <circle cx="25" cy="14" r="10"
                                        fill="#082e50"/>
                                <path d="M7 44C7 29 14 23 25 23
                                         C36 23 43 29 43 44Z"
                                      fill="#082e50"/>
                            </svg>
                        </div>

                        <p>Nama : <span>Dysha aulia</span></p>

                    </div>


                    <div class="profile-item">

                        <div class="profile-icon">
                            <svg viewBox="0 0 50 50">
                                <path d="M3 16L25 6L47 16L25 27Z"
                                      fill="#10104e"/>
                                <path d="M10 22V33C18 40 32 40 40 33V22L25 30Z"
                                      fill="#10104e"/>
                                <path d="M45 18V34"
                                      stroke="#10104e" stroke-width="3"/>
                            </svg>
                        </div>

                        <p>Kelas : <span>XI PPLG 1</span></p>

                    </div>


                    <div class="profile-item">

                        <div class="profile-icon">
                            <svg viewBox="0 0 50 50">
                                <path d="M5 43H45M9 39V20H41V39
                                         M5 17H45L25 5Z"
                                      fill="#10104e"/>
                                <path d="M15 23V36M23 23V36
                                         M31 23V36M39 23V36"
                                      stroke="white" stroke-width="2"/>
                            </svg>
                        </div>

                        <p>Sekolah : <span>SMKN 4 TASIKMALAYA</span></p>

                    </div>


                    <div class="profile-item">

                        <div class="profile-icon">
                            <svg viewBox="0 0 50 50">
                                <circle cx="15" cy="13" r="6"
                                        fill="#082e50"/>
                                <path d="M5 34C5 24 10 21 16 21
                                         C22 21 26 25 26 34V39H5Z"
                                      fill="#082e50"/>
                                <path d="M25 25L42 18L46 30L30 37Z"
                                      fill="none" stroke="#082e50"
                                      stroke-width="2"/>
                                <path d="M29 42H47M33 37V42"
                                      stroke="#082e50" stroke-width="2"/>
                                <path d="M28 11H43V23H28Z"
                                      fill="none" stroke="#082e50"
                                      stroke-width="2"/>
                                <path d="M32 17L35 20L40 14"
                                      fill="none" stroke="#082e50"
                                      stroke-width="2"/>
                            </svg>
                        </div>

                        <p>
                            Jurusan :
                            <span>
                                Pengembangan<br>
                                perangkat lunak dan gim
                            </span>
                        </p>

                    </div>

                </div>

            </div>

        </main>

    </div>

</body>
</html>
<?php /**PATH C:\Users\USER\project-ujiandysha1-laravel13\resources\views/portofolio/about.blade.php ENDPATH**/ ?>