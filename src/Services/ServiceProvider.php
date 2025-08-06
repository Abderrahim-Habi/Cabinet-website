<?php

namespace App\Services;

/**
 * ServiceProvider class provides a list of medical services with details.
*/

class ServiceProvider
{
    public function getServices(): array
    {
        return [
            'general-care' => [
                'title' => "Everyday health support that's personal",
                'subtitle' => 'What makes it work',
                'image1' => '/services/general-care.png',
                'paragraphs' => [
                    "General care is your go-to for checkups, ongoing health management, and everyday wellness. Whether you're managing a cold or tracking your health long term, we've got you.",
                    "We focus on full-body wellness with preventive screenings, lifestyle advice, and early treatments that stop issues before they start. It's personalized care for your whole life.",
                    "Routine checkups, early screenings, and health advice all play a role in your ongoing wellness. Our general care team provides dependable medical support for life's everyday concerns and long-term goals. We focus on prevention, clarity, and personalized attention in every visit you make.",
                ],
                'list_items' => [
                    'Preventive exams and general checkups',
                    'Lab work, screenings, and diagnostics',
                    'Chronic condition support and management',
                    'Health advice and lifestyle counseling',
                    'Referrals to specialists when needed',
                ],
                'doctor_name' => 'William Hayes',
                'doctor_role' => 'Physician',
                'doctor_bio' => 'General care physician offering routine checkups, preventive screenings, and support for a wide range of services.',
                'image_doctor' => '/logo_cabinet.png',
            ],

            'cardiology' => [
                'title' => "Advanced heart care tailored to you",
                'subtitle' => 'What makes our cardiology unique',
                'image1' => '/services/cardiology1.png',
                'paragraphs' => [
                    "Cardiology focuses on the diagnosis and treatment of heart and blood vessel disorders.",
                    "From stress testing to echocardiograms and medication management, we support heart health at every stage.",
                    "Your heart deserves proactive attention. We’re here with expert diagnostics, follow-ups, and lifestyle interventions.",
                ],
                'list_items' => [
                    'Cardiac risk assessments',
                    'Heart disease management',
                    'Echocardiograms and EKGs',
                    'Blood pressure and cholesterol monitoring',
                    'Post-surgical cardiac care',
                ],
                'doctor_name' => 'Dr. Sarah Lang',
                'doctor_role' => 'Cardiologist',
                'doctor_bio' => 'Specialist in cardiovascular diseases and preventive heart health.',
                'image_doctor' => '/logo_cabinet.png',
            ],

            'orthopedics' => [
                'title' => "Strong bones, strong life",
                'subtitle' => 'What makes our orthopedics effective',
                'image1' => '/services/orthopedics1.png',
                'paragraphs' => [
                    "Orthopedics focuses on your bones, joints, ligaments, tendons, and muscles.",
                    "We help patients regain mobility, reduce pain, and prevent future injuries with advanced care and rehabilitation.",
                    "From sports injuries to joint replacements, our specialists create personalized plans to support your movement.",
                ],
                'list_items' => [
                    'Joint and spine assessments',
                    'Fracture and trauma care',
                    'Arthritis and chronic pain management',
                    'Sports injury rehabilitation',
                    'Orthopedic surgery referrals',
                ],
                'doctor_name' => 'Dr. James Carter',
                'doctor_role' => 'Orthopedic Surgeon',
                'doctor_bio' => 'Expert in joint care, fracture healing, and movement rehabilitation.',
                'image_doctor' => '/logo_cabinet.png',
            ],

            'gastroenterology' => [
                'title' => "Digestive health that works for you",
                'subtitle' => 'What makes our GI care essential',
                'image1' => '/services/gastro1.png',
                'paragraphs' => [
                    "Gastroenterology is the branch of medicine focused on the digestive system and its disorders.",
                    "From heartburn to complex intestinal issues, we provide diagnosis, treatments, and ongoing support.",
                    "Your gut health impacts your entire well-being. We offer personalized care and endoscopic procedures to keep it in check.",
                ],
                'list_items' => [
                    'Digestive disorder diagnostics',
                    'Colonoscopy and endoscopy procedures',
                    'IBS and IBD management',
                    'Liver and pancreas health assessments',
                    'Nutritional and dietary counseling',
                ],
                'doctor_name' => 'Dr. Sofia Ahmed',
                'doctor_role' => 'Gastroenterologist',
                'doctor_bio' => 'Specialist in digestive health and endoscopic care.',
                'image_doctor' => '/logo_cabinet.png',
            ],

            'neurology' => [
                'title' => "Advanced care for your brain and nerves",
                'subtitle' => 'What makes our neurology special',
                'image1' => '/services/neurology1.png',
                'paragraphs' => [
                    "Neurology focuses on the diagnosis and treatment of disorders of the nervous system.",
                    "We help manage chronic neurological conditions and perform advanced diagnostic testing.",
                    "Our goal is to support cognitive health and neurological function through compassionate, ongoing care.",
                ],
                'list_items' => [
                    'Neurological evaluations and EMGs',
                    'Migraine and headache management',
                    'Seizure and epilepsy care',
                    'Stroke prevention and recovery',
                    'Memory and cognition support',
                ],
                'doctor_name' => 'Dr. Kevin Zhou',
                'doctor_role' => 'Neurologist',
                'doctor_bio' => 'Dedicated to diagnosing and treating neurological conditions with precision.',
                'image_doctor' => '/logo_cabinet.png',
            ],

            'pediatrics' => [
                'title' => "Gentle care for growing minds and bodies",
                'subtitle' => 'What makes our pediatrics trusted',
                'image1' => '/services/pediatrics1.png',
                'paragraphs' => [
                    "Pediatrics is the branch of medicine that involves the medical care of infants, children, and adolescents.",
                    "We offer well-child visits, immunizations, developmental screenings, and support for parents at every stage.",
                    "Your child's health is our top priority—from first steps to teenage years, we’re here to help them grow strong.",
                ],
                'list_items' => [
                    'Newborn and infant care',
                    'Vaccinations and health checks',
                    'Growth and developmental monitoring',
                    'Pediatric nutrition and sleep counseling',
                    'Parental guidance and education',
                ],
                'doctor_name' => 'Dr. Amina El Fassi',
                'doctor_role' => 'Pediatrician',
                'doctor_bio' => 'Caring for children with expertise, patience, and heart.',
                'image_doctor' => '/logo_cabinet.png',
            ],
        ];
    }

    public function getImages(): array {
    return [
        'general-care' => [
            'title' => 'Soins Généraux',
            'description' => 'Des soins complets et personnalisés pour toute la famille.',
            'icon' => 'fas fa-stethoscope',
            'images' => [
                'image1' => '/services/general-care.png',
                'image2' => '/services/general-care.png',
            ],
        ],
        'cardiology' => [
            'title' => 'Cardiologie',
            'description' => 'Spécialistes du cœur pour votre santé cardiovasculaire.',
            'icon' => 'fas fa-heartbeat',
            'images' => [
                'image1' => '/services/cardio.png',
                'image2' => '/services/cardio.png',
            ],
        ],
        'orthopedics' => [
            'title' => 'Orthopédie',
            'description' => 'Prise en charge des troubles musculo-squelettiques.',
            'icon' => 'fas fa-bone',
            'images' => [
                'image1' => '/services/orthopedics.png',
                'image2' => '/services/orthopedics.png',
            ],
        ],
        'gastroenterology' => [
            'title' => 'Gastroentérologie',
            'description' => 'Soins spécialisés des troubles digestifs.',
            'icon' => 'fas fa-procedures',
            'images' => [
                'image1' => '/services/gastro.png',
                'image2' => '/services/gastro.png',
            ],
        ],
        'neurology' => [
            'title' => 'Neurologie',
            'description' => 'Diagnostic et traitement des maladies neurologiques.',
            'icon' => 'fas fa-brain',
            'images' => [
                'image1' => '/services/neurology.png',
                'image2' => '/services/neurology.png',
            ],
        ],
        'pediatrics' => [
            'title' => 'Pédiatrie',
            'description' => 'Soins médicaux dédiés aux enfants et adolescents.',
            'icon' => 'fas fa-baby',
            'images' => [
                'image1' => '/services/pediatrics.png',
                'image2' => '/services/pediatrics.png',
            ],
        ],
    ];
}

    

}
