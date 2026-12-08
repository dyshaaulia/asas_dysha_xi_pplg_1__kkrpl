<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard PPLG</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/dashboard.css')); ?>">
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
                <a href="<?php echo e(route('dashboard')); ?>" class="active">
                    <span>⌂</span> Dashboard
                </a>

                <a href="<?php echo e(route('data.guru')); ?>">
                     <span>♟</span> Data Guru
                </a>

               <a href="<?php echo e(route('about')); ?>">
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


        <!-- DASHBOARD CONTENT -->
        <main class="hero">

            <div class="hero-content">

                <div class="content-left">

                    <p class="subtitle">JURUSAN PPLG</p>

                    <h1>
                        Pengembangan<br>
                        Perangkat Lunak dan Gim<br>
                        (PPLG)
                    </h1>

                    <p class="description">
                        Jurusan PPLG hadir untuk mencetak generasi kreatif
                        di bidang teknologi dan pemrograman.
                    </p>

                    <a href="#" class="btn">
                        Selengkapnya <span>→</span>
                    </a>

                </div>


                <!-- ILUSTRASI LAPTOP -->
                <div class="laptop">

                    <svg viewBox="0 0 320 260"
                         xmlns="http://www.w3.org/2000/svg">

                        <defs>
                            <linearGradient id="screen" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#b5a8ff"/>
                                <stop offset="100%" stop-color="#3998f5"/>
                            </linearGradient>

                            <linearGradient id="body" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#20d7df"/>
                                <stop offset="100%" stop-color="#1675d5"/>
                            </linearGradient>
                        </defs>

                        <!-- Layar laptop -->
                        <path d="M115 20 L260 95 L260 205 L115 130 Z"
                              fill="#173d9b"
                              stroke="#263c9b"
                              stroke-width="6"
                              stroke-linejoin="round"/>

                        <path d="M123 29 L253 97 L253 193 L123 126 Z"
                              fill="url(#screen)"/>

                        <!-- Badan laptop -->
                        <path d="M115 130 L260 205 L185 247 L30 168 Z"
                              fill="url(#body)"/>

                        <!-- Keyboard -->
                        <path d="M115 137 L239 202 L183 232 L59 168 Z"
                              fill="#0759ad"
                              stroke="#063e91"
                              stroke-width="2"/>

                        <g stroke="#37b8e9" stroke-width="2">
                            <path d="M104 146 L216 205"/>
                            <path d="M92 153 L204 212"/>
                            <path d="M80 160 L192 219"/>
                            <path d="M70 166 L181 224"/>
                            <path d="M128 144 L83 168"/>
                            <path d="M151 156 L106 180"/>
                            <path d="M174 168 L129 192"/>
                            <path d="M197 180 L152 204"/>
                            <path d="M220 192 L175 216"/>
                        </g>

                        <!-- Touchpad -->
                        <path d="M125 194 L165 215 L140 229 L100 208 Z"
                              fill="#0865b8"/>

                    </svg>

                </div>

            </div>


            <!-- KARTU MENU -->
            <div class="features">

                <a href="#" class="feature-card">

                    <div class="feature-icon">
                        <svg viewBox="0 0 50 50">
                            <path d="M3 17L25 7L47 17L25 27Z" fill="#10104e"/>
                            <path d="M10 22V32C18 40 32 40 40 32V22L25 29Z" fill="#10104e"/>
                            <path d="M45 19V34" stroke="#10104e" stroke-width="3"/>
                        </svg>
                    </div>

                    <div class="feature-text">
                        <h3>Profil Jurusan</h3>
                        <p>kenali lebih dekat jurusan PPLG</p>
                    </div>

                </a>


                <a href="#" class="feature-card">

                    <div class="feature-icon">
                        <svg viewBox="0 0 50 50">
                            <path d="M5 43H45M9 39V20H41V39M5 17H45L25 6Z"
                                  fill="#10104e"/>
                            <path d="M15 23V36M23 23V36M31 23V36M39 23V36"
                                  stroke="white" stroke-width="2"/>
                        </svg>
                    </div>

                    <div class="feature-text">
                        <h3>Fasilitas Laboratorium</h3>
                        <p>Laboratorium komputer modern</p>
                    </div>

                </a>


                <a href="#" class="feature-card">

                    <div class="feature-icon">
                        <svg viewBox="0 0 50 50">
                            <circle cx="17" cy="15" r="8" fill="#171717"/>
                            <circle cx="34" cy="15" r="8" fill="#171717"/>
                            <circle cx="25" cy="10" r="8" fill="#171717"/>
                            <path d="M3 39C3 27 12 23 20 25C24 26 27 29 28 34V42H3Z"
                                  fill="#171717"/>
                            <path d="M23 34C25 25 33 23 40 26C45 28 48 33 48 42H25Z"
                                  fill="#171717"/>
                        </svg>
                    </div>

                    <div class="feature-text">
                        <h3>Data Guru</h3>
                        <p>Daftar guru dan mata pelajaran</p>
                    </div>

                </a>

            </div>

            <!-- LOGOUT -->
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="logout-form">
                <?php echo csrf_field(); ?>
                <button type="submit">Logout</button>
            </form>

        </main>

    </div>

</body>
</html>
<?php /**PATH C:\Users\USER\project-ujiandysha1-laravel13\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>