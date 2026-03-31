<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit();
}

$fullname  = htmlspecialchars($_POST['fullname'] ?? 'Name Not Provided');
$email     = htmlspecialchars($_POST['email'] ?? '');
$phone     = htmlspecialchars($_POST['phone'] ?? '');
$address   = htmlspecialchars($_POST['address'] ?? '');
$summary   = htmlspecialchars($_POST['summary'] ?? '');
$education = htmlspecialchars($_POST['education'] ?? '');
$skills    = htmlspecialchars($_POST['skills'] ?? '');

$photoData = "";
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
    $imgBinary = file_get_contents($_FILES['profile_pic']['tmp_name']);
    $photoData = "data:" . $_FILES['profile_pic']['type'] . ";base64," . base64_encode($imgBinary);
} else {
    $photoData = "https://ui-avatars.com/api/?name=" . urlencode($fullname) . "&size=300&background=800000&color=fff";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $fullname; ?> | Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --maroon-deep: #4a0404;
            --maroon-main: #800000;
            --maroon-light: #fdf2f2;
            --bg: #111827;
            --card-bg: rgba(31, 41, 55, 0.8);
            --text-white: #f9fafb;
            --text-dim: #d1d5db;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            background-image: radial-gradient(circle at 10% 10%, rgba(128, 0, 0, 0.2) 0%, transparent 40%),
                              radial-gradient(circle at 90% 90%, rgba(128, 0, 0, 0.1) 0%, transparent 40%);
            color: var(--text-white);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 1000px;
            width: 100%;
        }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(128, 0, 0, 0.2);
            border-radius: 28px;
            padding: 35px;
            transition: 0.3s ease;
        }

        .card:hover { border-color: var(--maroon-main); transform: scale(1.01); }

        .hero { grid-column: span 3; display: flex; flex-direction: column; justify-content: center; }
        .profile { grid-column: span 1; padding: 10px; }
        .details { grid-column: span 2; }
        .contact { grid-column: span 2; }
        .full-width { grid-column: span 4; }

        .profile-img {
            width: 100%; height: 200px;
            object-fit: cover; border-radius: 20px;
            border: 2px solid var(--maroon-main);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 52px;
            color: var(--maroon-light);
            margin-bottom: 5px;
        }

        .accent-text {
            color: var(--maroon-main);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 3px;
            font-size: 14px;
            margin-bottom: 15px;
            display: block;
        }

        .skills-flex { display: flex; flex-wrap: wrap; gap: 10px; }
        .skill-pill {
            background: rgba(128, 0, 0, 0.15);
            color: #ff9999;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(128, 0, 0, 0.3);
        }

        .info-label { font-size: 13px; color: var(--maroon-main); font-weight: 800; margin-bottom: 10px; display: block; }
        .info-text { color: var(--text-dim); line-height: 1.6; white-space: pre-line; }

        .btn-group { margin-top: 40px; display: flex; gap: 15px; }
        .btn {
            padding: 14px 30px; border-radius: 12px; font-weight: 700;
            text-decoration: none; font-size: 14px; cursor: pointer; transition: 0.3s;
        }
        .btn-maroon { background: var(--maroon-main); color: white; border: none; }
        .btn-outline { background: transparent; color: white; border: 1px solid var(--maroon-main); }

        @media (max-width: 800px) {
            .bento-grid { grid-template-columns: 1fr; }
            .hero, .profile, .details, .contact, .full-width { grid-column: span 1; }
        }

        @media print {
            body { background: white; color: black; padding: 0; }
            .bento-grid { display: block; }
            .card { background: white; border: 1px solid #ccc; color: black; margin-bottom: 15px; }
            .btn-group { display: none; }
        }
    </style>
</head>
<body>

    <div class="bento-grid">
        <header class="card hero">
            <span class="accent-text">Professional Identity</span>
            <h1><?php echo $fullname; ?></h1>
            <p style="color: var(--text-dim);">Designing and building modern digital experiences.</p>
        </header>

        <div class="card profile">
            <img src="<?php echo $photoData; ?>" alt="Profile" class="profile-img">
        </div>

        <div class="card details">
            <span class="info-label">Executive Summary</span>
            <p class="info-text"><?php echo $summary; ?></p>
        </div>

        <div class="card contact">
            <span class="info-label">Contact Details</span>
            <div class="info-text">
                <p><i class="fa-solid fa-envelope"></i> <?php echo $email; ?></p>
                <p><i class="fa-solid fa-phone"></i> <?php echo $phone; ?></p>
                <p><i class="fa-solid fa-location-dot"></i> <?php echo $address; ?></p>
            </div>
        </div>

        <div class="card full-width">
            <span class="info-label">Education & Qualifications</span>
            <p class="info-text"><?php echo $education; ?></p>
        </div>

        <div class="card full-width">
            <span class="info-label">Technical Expertise</span>
            <div class="skills-flex">
                <?php 
                $skillsArr = explode(',', $skills);
                foreach($skillsArr as $skill) {
                    if(trim($skill) != "") {
                        echo '<span class="skill-pill">' . htmlspecialchars(trim($skill)) . '</span>';
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <div class="btn-group">
        <button class="btn btn-maroon" onclick="window.print()">Export Portfolio</button>
        <a href="index.html" class="btn btn-outline">Modify Data</a>
    </div>

</body>
</html>
