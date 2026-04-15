<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salwa Plants - Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .portfolio-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .main-card {
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 40px;
        }

        .green-header {
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
            text-align: center;
            color: white;
        }

        .green-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .about-box {
            background: #f1f8e9;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 8px solid #2e7d32;
        }

        .about-box h2 {
            color: #2e7d32;
            font-size: 1.8rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .skills-section {
            margin-bottom: 40px;
        }

        .skills-section h2 {
            color: #2e7d32;
            font-size: 1.8rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .skill-list {
            list-style: none;
            padding: 0;
        }

        .skill-list li {
            background: white;
            padding: 12px 20px;
            margin-bottom: 10px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border: 1px solid #c8e6c9;
        }

        .skill-list li i {
            color: #2e7d32;
            font-size: 1.2rem;
        }

        .experiences-section h2 {
            color: #2e7d32;
            font-size: 1.8rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 0;
            top: 10px;
            bottom: 10px;
            width: 3px;
            background: #2e7d32;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-left: 25px;
        }

        .timeline-item:before {
            content: '';
            position: absolute;
            left: -37px;
            top: 5px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #2e7d32;
            border: 3px solid #a5d6a7;
        }

        .timeline-date {
            color: #2e7d32;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .timeline-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 8px;
        }

        .timeline-desc {
            color: #555;
            line-height: 1.5;
        }

        .timeline-place {
            color: #888;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .contacts-section {
            background: #f1f8e9;
            border-radius: 20px;
            padding: 25px;
            margin-top: 40px;
        }

        .contacts-section h2 {
            color: #2e7d32;
            font-size: 1.8rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #c8e6c9;
        }

        .contact-item i {
            font-size: 1.8rem;
            width: 45px;
            color: #2e7d32;
        }

        .contact-item .contact-label {
            font-weight: 600;
            width: 100px;
            color: #333;
        }

        .contact-item .contact-value {
            color: #555;
        }

        @media (max-width: 768px) {
            .main-card {
                padding: 20px;
            }
            .green-header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="portfolio-container">
        <div class="main-card">
            
            <!-- Header -->
            <div class="green-header">
                <h1>Salwa</h1>
                <p></p>
            </div>

            <!-- ABOUT ME -->
            <div class="about-box">
                <h2>
                    <i class="fas fa-user-circle"></i>
                    ABOUT ME
                </h2>
                <p>Perkenalkan nama saya Salwa. Saya lahir di tasikmalaya, 12 desember 2008. Saya adalah pribadi yang disiplin, bertanggung jawab, dan senang mempelajari hal-hal baru. Dalam kehidupan sehari-hari saya berusaha bersikap jujur, sopan, dan menghargai orang lain.  
Saya juga senang belajar bekerja sama dengan teman-teman dan selalu berusaha memberikan yang terbaik dalam setiap tugas yang saya kerjakan.
Saya berharap dapat terus belajar, menambah pengalaman, dan meraih cita-cita yang saya inginkan di masa depan..</p>
                <small class="text-muted">📍 Tasikmalaya | 🎂 12 Desember 2008</small>
            </div>

            <!-- MY SKILLS -->
            <div class="skills-section">
                <h2>
                    <i class="fas fa-tools"></i>
                    MY SKILLS
                </h2>
                <ul class="skill-list"></li>
                    <li><i class="fas fa-check-circle"></i> Memiliki kemampuan menjelaskan ulang materi komputer kepada pemula dengan bahasa yang mudah dipahami.
                    <li><i class="fas fa-check-circle"></i> Konsisten belajar 30–60 menit setiap hari dengan metode Pomodoro.</li>
                    <li><i class="fas fa-check-circle"></i>Aktif di komunitas online untuk diskusi dan troubleshooting. </li>
                </ul>
            </div>

            <!-- EXPERIENCES -->
            <div class="experiences-section">
                <h2>
                    <i class="fas fa-briefcase"></i>
                    EXPERIENCES
                </h2>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-date">
                            <i class="far fa-calendar-alt"></i> 10 Januari 2022 – Sekarang
                        </div>
                        <div class="timeline-title">Menguasai Microsoft Office (Word, Excel, PowerPoint) untuk keperluan tugas sekolah dan administrasi data pribadi.</div>
                        <div class="timeline-desc">Membuat proyek sederhana seperti anggaran rumah tangga di Excel dan presentasi interaktif di PowerPoint.</div>
                        <div class="timeline-place">📍 Rumaiah</div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-date">
                            <i class="far fa-calendar-alt"></i> 15 Maret 2022 – 20 Juni 2022
                        </div>
                        <div class="timeline-title">Belajar tentang kepahaman computer</div>
                        <div class="timeline-desc">Melatih kemampuan menjelaskan materi komputer dengan menjadi mentor informal untuk adik kelas.
                            Teknologi
Frontend: HTML5, CSS3, JavaScript, Bootstrap 5

Backend: PHP (atau Node.js/Express)

Database: MySQL (opsional untuk form kontak)

Version Control: Git & GitHub

Hosting: Vercel / Netlify (frontend statis) atau Hostinger (dinamis)



</div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-date">
                            <i class="far fa-calendar-alt"></i> 5 Juli 2023 – Sekarang
                        </div>
                        <div class="timeline-title">Mencatat lebih dari 50 halaman ringkasan teknis dan langkah-langkah troubleshooting untuk dokumentasi pribadi.

</div>
                        <div class="timeline-desc">Menyelesaikan mini project: membuat database sederhana dengan Google Forms + Sheets, dan desain poster menggunakan Canva.</div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-date">
                            <i class="far fa-calendar-alt"></i> 10 Agustus 2023 – Sekarang
                        </div>
                        <div class="timeline-title">Map out processes, flows</div>
                        <div class="timeline-desc">Map out processes, flows, and your most outstanding features of Windows</div>
                    </div>
                </div>
            </div>

            <!-- CONTACTS -->
            <div class="contacts-section">
                <h2>
                    <i class="fas fa-envelope"></i>
                    CONTACTS
                </h2>
                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <span class="contact-label">WhatsApp:</span>
                    <span class="contact-value">08xxxxxxxxxx</span>
                </div>
                <div class="contact-item">
                    <i class="fab fa-instagram"></i>
                    <span class="contact-label">Instagram:</span>
                    <span class="contact-value">@salwa</span>
                </div>
            </div>

        </div>
    </div>
</body>
</html>