<?php

$currentPage = basename($_SERVER['PHP_SELF']);

$seoData = [

    /* HOME */
    "index.php" => [
        "title" => "Aradhya Health Centre | Multi-Speciality Clinic in Ujjain",
        "description" => "Aradhya Health Centre provides expert healthcare services including General Medicine, Diabetes Care, Women's Health, Pregnancy Care, Infertility & IUI, and advanced diagnostics in Ujjain.",
        "keywords" => "Aradhya Health Centre, clinic in Ujjain, general physician Ujjain, gynecologist Ujjain, diabetes doctor Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* ABOUT */
    "about-us.php" => [
        "title" => "About Aradhya Health Centre | Trusted Healthcare in Ujjain",
        "description" => "Learn about Aradhya Health Centre, dedicated to providing quality healthcare with experienced doctors, modern facilities, and compassionate patient care.",
        "keywords" => "about Aradhya Health Centre, healthcare Ujjain, clinic Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* ALL SERVICES */
    "all-services.php" => [
        "title" => "Our Medical Services | Aradhya Health Centre",
        "description" => "Explore comprehensive healthcare services including General Medicine, Diabetes Care, Hypertension, Women's Health, Pregnancy Care, Infertility & IUI, and Diagnostic Services.",
        "keywords" => "medical services Ujjain, healthcare services, clinic services",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* GENERAL MEDICINE */
    "general-medicine.php" => [
        "title" => "General Medicine Specialist in Ujjain | Aradhya Health Centre",
        "description" => "Expert diagnosis and treatment for fever, infections, chronic diseases, and general health concerns by experienced physicians.",
        "keywords" => "general physician Ujjain, medicine specialist Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* DIABETES */
    "diabetes-care.php" => [
        "title" => "Diabetes Care & Management in Ujjain | Aradhya Health Centre",
        "description" => "Comprehensive diabetes diagnosis, treatment, lifestyle counseling, and blood sugar management by experienced specialists.",
        "keywords" => "diabetes doctor Ujjain, diabetes treatment Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* HYPERTENSION */
    "hypertension-treatment.php" => [
        "title" => "Hypertension Treatment in Ujjain | Aradhya Health Centre",
        "description" => "Effective diagnosis and management of high blood pressure with personalized treatment and preventive care.",
        "keywords" => "hypertension treatment Ujjain, blood pressure doctor Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* WOMEN'S HEALTH */
    "womens-health.php" => [
        "title" => "Women's Health Clinic in Ujjain | Aradhya Health Centre",
        "description" => "Comprehensive women's healthcare including gynecology, menstrual disorders, reproductive health, and preventive care.",
        "keywords" => "women's health Ujjain, gynecology clinic Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* PREGNANCY */
    "pregnancy-care.php" => [
        "title" => "Pregnancy Care in Ujjain | Aradhya Health Centre",
        "description" => "Complete antenatal care, pregnancy monitoring, fetal health assessment, and expert pregnancy consultation.",
        "keywords" => "pregnancy care Ujjain, antenatal care Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* HIGH RISK */
    "high-risk-pregnancy.php" => [
        "title" => "High-Risk Pregnancy Care in Ujjain | Aradhya Health Centre",
        "description" => "Specialized care for high-risk pregnancies with advanced monitoring and expert obstetric management.",
        "keywords" => "high risk pregnancy Ujjain, obstetrician Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* INFERTILITY */
    "infertility-iui.php" => [
        "title" => "Infertility & IUI Treatment in Ujjain | Aradhya Health Centre",
        "description" => "Expert infertility evaluation, fertility counseling, ovulation monitoring, and IUI treatment for couples.",
        "keywords" => "IUI treatment Ujjain, infertility specialist Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* DIAGNOSTICS */
    "diagnostic-services.php" => [
        "title" => "Diagnostic Services in Ujjain | Aradhya Health Centre",
        "description" => "Advanced diagnostic facilities including Laboratory, Sonography, ECG, 2D Echo, CTG, and other investigations.",
        "keywords" => "diagnostic centre Ujjain, laboratory Ujjain, ECG, Sonography",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* FACILITIES */
    "facilities.php" => [
        "title" => "Facilities | Aradhya Health Centre",
        "description" => "Explore our modern facilities including Pharmacy, Laboratory, Sonography, ECG, 2D Echo, CTG, Lift Facility, and more.",
        "keywords" => "hospital facilities Ujjain, pharmacy, laboratory",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* GALLERY */
    "gallery.php" => [
        "title" => "Gallery | Aradhya Health Centre",
        "description" => "Explore the gallery of Aradhya Health Centre showcasing our clinic, facilities, doctors, and patient care environment.",
        "keywords" => "Aradhya Health Centre gallery, clinic photos Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* BLOG */
    "blog.php" => [
        "title" => "Health Tips & Medical Articles | Aradhya Health Centre",
        "description" => "Read expert health tips, pregnancy advice, diabetes management, women's health articles, and wellness blogs.",
        "keywords" => "health blog Ujjain, medical articles, health tips",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* CONTACT */
    "contact-us.php" => [
        "title" => "Contact Aradhya Health Centre | Book an Appointment",
        "description" => "Contact Aradhya Health Centre in Ujjain for appointments, consultations, and healthcare services.",
        "keywords" => "contact Aradhya Health Centre, appointment Ujjain",
        "canonical" => "",
        "robots" => "index, follow"
    ]

];

/* DEFAULT SEO */

$defaultMeta = [
    "title" => "Aradhya Health Centre | Trusted Healthcare in Ujjain",
    "description" => "Aradhya Health Centre provides quality healthcare services with experienced specialists and advanced diagnostic facilities in Ujjain.",
    "keywords" => "Aradhya Health Centre, hospital Ujjain, clinic Ujjain, healthcare services",
    "canonical" => "",
    "robots" => "index, follow"
];

$pageMeta = $seoData[$currentPage] ?? $defaultMeta;

?>