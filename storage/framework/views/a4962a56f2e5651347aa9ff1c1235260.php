<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Guru PPLG</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/data-guru.css')); ?>">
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

                <a href="<?php echo e(route('data.guru')); ?>" class="active">
                    Data Guru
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


        <!-- CONTENT DATA GURU -->
        <main class="content">

            <!-- JUDUL -->
            <div class="heading">

                <div class="teacher-icon">
                    <svg viewBox="0 0 100 85"
                         xmlns="http://www.w3.org/2000/svg">

                        <circle cx="25" cy="19" r="13" fill="#171717"/>
                        <circle cx="75" cy="19" r="13" fill="#171717"/>
                        <circle cx="50" cy="27" r="14" fill="#171717"/>

                        <path d="M4 58 C4 40 13 34 25 34
                                 C37 34 43 43 43 58
                                 L43 73 L4 73 Z"
                              fill="#171717"/>

                        <path d="M57 58 C57 43 63 34 75 34
                                 C87 34 96 40 96 58
                                 L96 73 L57 73 Z"
                              fill="#171717"/>

                        <path d="M28 62 C28 43 36 39 50 39
                                 C64 39 72 43 72 62
                                 L72 82 L28 82 Z"
                              fill="#171717"/>

                    </svg>
                </div>

                <div class="heading-text">
                    <h1>Data Guru</h1>
                    <p>Daftar guru pengajar di jurusan PPLG</p>
                </div>

            </div>


            <!-- TABEL DATA GURU -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th>Mata Pelajaran</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>Bu lisye</td>
                            <td>1987001</td>
                            <td>Android</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Bu suminar</td>
                            <td>1987002</td>
                            <td>BRD</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Pa bintang</td>
                            <td>1987003</td>
                            <td>Laravel</td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>Pa andi</td>
                            <td>1987004</td>
                            <td>Figma</td>
                        </tr>

                        <tr>
                            <td>5</td>
                            <td>Pa adi</td>
                            <td>1987005</td>
                            <td>CSS</td>
                        </tr>

                        <tr>
                            <td>6</td>
                            <td>Pa deni</td>
                            <td>1987006</td>
                            <td>Database</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </main>

    </div>

</body>
</html>
<?php /**PATH C:\Users\USER\project-ujiandysha1-laravel13\resources\views/portofolio/data-guru.blade.php ENDPATH**/ ?>