@php

    $fullName = "Arjay Cabiles";
    $gender = "Male"; 
    $age = 27;
    $birthDate = "15 December 1999";
    $nationality = "Filipino";
    $address = "Binalonan Pangasinan, Philippines 8080";
    $phone = "0912 345 6789";
    $email = "arjay.cabiles@email.com";
    $position = "Software Developer";
    $linkedIn = "linkedin.com/in/arjaycabiles";
    $gitLab = "gitlab.com/arjaycabiles";

    
    if ($age == 21) {
        $ageText = "(Dalawampu’t Isa)"; 
    } elseif ($age >= 22 && $age <= 23) {
        $ageText = "(Dua a Pulo ket Dua / Tulo)"; 
    } elseif ($age >= 24) {
        // Updated logic to catch 27
        $ageText = "(Dua ya Pulo tan Pito)"; 
    } else {
        $ageText = "";
    }

    $profileImage = ($gender == "Female") ? "female.png" : "male.png";
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata </title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #fff; color: #333; line-height: 1.4; }
        
        /* HEADER */
        .header { display: flex; background: #0b5fa5; color: white; min-height: 220px; }
        .photo-container { width: 220px; background: #ccc; display: flex; justify-content: center; align-items: center; }
        .photo-container img { width: 100%; height: 100%; object-fit: cover; }
        .header-info { flex: 1; padding: 25px 35px; }
        .header-info h1 { margin: 0; font-size: 40px; font-weight: 500; }
        .job-title { font-size: 20px; display: block; margin-bottom: 25px; opacity: 0.9; }
        
        .contact-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 8px 20px; font-size: 13px; }
        .contact-item strong { display: inline-block; width: 85px; font-weight: 600; }

        /* CONTENT */
        .container { padding: 40px 50px; }
        .summary { margin-bottom: 30px; font-size: 15px; border-left: 4px solid #0b5fa5; padding-left: 15px; }
        .section-title { color: #0b5fa5; font-size: 18px; border-bottom: 1.5px solid #444; margin: 30px 0 15px; text-transform: uppercase; letter-spacing: 1px; }
        
        .row { display: flex; margin-bottom: 15px; }
        .row-date { width: 160px; font-weight: bold; color: #555; font-size: 14px; }
        .row-content { flex: 1; }
        .row-content h3 { margin: 0; font-size: 16px; color: #111; }
        .row-content em { display: block; color: #666; font-size: 14px; margin-bottom: 5px; }
        ul { padding-left: 18px; margin: 5px 0; }
        li { margin-bottom: 4px; }
    </style>
</head>
<body>

<header class="header">
    <div class="photo-container">
        <img src="{{ asset('images/' . $profileImage) }}" alt="Profile">
    </div>
    <div class="header-info">
        <h1>{{ $fullName }}</h1>
        <span class="job-title">{{ $position }}</span>

        <div class="contact-grid">
            <div class="contact-item"><strong>Phone:</strong> {{ $phone }}</div>
            <div class="contact-item"><strong>Address:</strong> {{ $address }}</div>
            <div class="contact-item"><strong>Email:</strong> {{ $email }}</div>
            <div class="contact-item"><strong>Date of Birth:</strong> {{ $birthDate }}</div>
            <div class="contact-item"><strong>LinkedIn:</strong> {{ $linkedIn }}</div>
            <div class="contact-item"><strong>Gender:</strong> {{ $gender }}</div>
            <div class="contact-item"><strong>GitLab:</strong> {{ $gitLab }}</div>
            <div class="contact-item"><strong>Nationality:</strong> {{ $nationality }}</div>
        </div>
    </div>
</header>

<div class="container">
    <div class="summary">
        Driven software engineer with a focus on building efficient, scalable applications. 
        Passionate about clean code and improving user experience.
    </div>

    <h2 class="section-title">Age</h2>
    <div class="row">
        <div class="row-date">Current Age</div>
        <div class="row-content">
            <strong>{{ $age }} Years Old</strong> 
            <span style="color: #0b5fa5; margin-left: 10px;">{{ $ageText }}</span>
        </div>
    </div>

    <h2 class="section-title">Education</h2>
    <div class="row">
        <div class="row-date">2020 – Present</div>
        <div class="row-content">
            <h3>Bachelor of Science in Information Technology</h3>
            <h13>Pangasinan State University, Philippines</h3>
            <em>Major in Web and Mobile Application Development</em>
        </div>
    </div>

    <h2 class="section-title">Experience</h2>
    <div class="row">
        <div class="row-date">June 2022 – Present</div>
        <div class="row-content">
            <h3>Freelance Software Developer</h3>
            <em>Self-Employed, Manila</em>
            <ul>
                <li>Developed web solutions using Laravel and MySQL.</li>
                <li>Created responsive UI using modern CSS frameworks.</li>
            </ul>
        </div>
    </div>

    <h2 class="section-title">Skills</h2>
    <div class="row">
        <div class="row-date">Technical</div>
        <div class="row-content">
            <ul style="display: grid; grid-template-columns: 1fr 1fr; list-style-type: square;">
                <li>PHP & Laravel</li>
                <li>HTML / CSS / JS</li>
                <li>MySQL Database</li>
                <li>Flutter (Basic)</li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>