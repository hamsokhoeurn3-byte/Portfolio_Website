<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $data = [
            'name'    => 'Ham Sokhoeurn',
            'title'   => 'Full Stack Developer | IT Student | Hospitality Technology Specialist',
            'tagline' => 'Building technology that solves real business problems.',
            'bio'     => 'Passionate Full Stack Developer and IT student with a strong interest in building modern web applications, business management systems, and digital solutions for the hospitality industry. I combine academic knowledge with practical industry experience to create technology that solves real-world business challenges.',
            'about'   => "Technology has always fascinated me because of its ability to solve complex problems and improve everyday experiences. Throughout my academic journey and professional career, I have developed a strong passion for software development, system analysis, and business process improvement.\n\nMy experience in the hospitality industry has allowed me to understand how businesses operate, manage customer relationships, and handle daily operational challenges. This unique combination of technical and business knowledge enables me to build applications that are not only functional but also practical and valuable for end users.\n\nI enjoy learning new technologies, working on challenging projects, and continuously improving my development skills. Whether designing user interfaces, building backend systems, managing databases, or solving technical issues, I am committed to delivering quality solutions that create meaningful impact.",

            'email'    => 'hamsokhoeurn3@gmail.com',
            'phone'    => '+855 87 762 902',
            'location' => 'Siem Reap, Cambodia',
            'github'   => 'https://github.com/hamsokhoeurn3-byte',
            'linkedin' => 'https://www.linkedin.com/in/sokhoeurn-ham-12b013346',
            'twitter'  => null,

            'avatar' => 'images/avatar.jpg',

            'stats' => [
                ['num' => '3+',  'label' => 'Years Hospitality Exp.'],
                ['num' => '1+',  'label' => 'Year Customer Service'],
                ['num' => '4',   'label' => 'Certifications'],
                ['num' => '2027','label' => 'Expected Graduation'],
            ],

            'skills' => [
                // Backend
                ['name' => 'PHP',                  'level' => 85, 'category' => 'Backend'],
                ['name' => 'Laravel Framework',     'level' => 85, 'category' => 'Backend'],
                ['name' => 'Node.js',               'level' => 65, 'category' => 'Backend'],
                ['name' => 'RESTful APIs',          'level' => 75, 'category' => 'Backend'],
                // Frontend
                ['name' => 'JavaScript',            'level' => 75, 'category' => 'Frontend'],
                ['name' => 'Next.js',               'level' => 65, 'category' => 'Frontend'],
                ['name' => 'HTML5 / CSS3',          'level' => 90, 'category' => 'Frontend'],
                ['name' => 'Bootstrap 5',            'level' => 85, 'category' => 'Frontend'],
                // Database
                ['name' => 'MySQL',                 'level' => 85, 'category' => 'Database'],
                ['name' => 'PostgreSQL',             'level' => 70, 'category' => 'Database'],
                // Tools
                ['name' => 'Git / GitHub',           'level' => 80, 'category' => 'Tools'],
                ['name' => 'Figma',                  'level' => 75, 'category' => 'Tools'],
            ],

            'services' => [
                ['icon' => 'code-2',       'title' => 'Full Stack Web Development', 'desc' => 'Building scalable web applications using Laravel, PHP, JavaScript, and Next.js.'],
                ['icon' => 'building-2',   'title' => 'Hospitality Technology',     'desc' => 'Designing digital solutions tailored for hotel operations, guest services, and business workflows.'],
                ['icon' => 'database',     'title' => 'Database Design',           'desc' => 'Data modeling, query optimization, and database architecture with MySQL and PostgreSQL.'],
                ['icon' => 'layout',       'title' => 'UI/UX Design',               'desc' => 'Designing intuitive, user-friendly interfaces using Figma and modern frontend practices.'],
                ['icon' => 'workflow',     'title' => 'Business Process Automation','desc' => 'Building management systems that improve productivity and streamline operations.'],
                ['icon' => 'network',      'title' => 'System & Network Support',   'desc' => 'CCNA-certified networking knowledge for infrastructure, routing, and troubleshooting.'],
            ],

            'experience' => [
                [
                    'role'    => 'Hospitality Operations & System Support',
                    'company' => 'Hospitality Industry',
                    'period'  => '3+ Years',
                    'desc'    => 'Assisted with daily hospitality operations and guest services, provided technical support for operational systems, resolved guest concerns, coordinated across departments, and supported digital management tools used in hotel operations.',
                    'skills'  => ['Problem Solving', 'System Troubleshooting', 'Communication', 'Operational Management'],
                ],
                [
                    'role'    => 'Customer Service Officer',
                    'company' => 'Customer Service',
                    'period'  => '1 Year',
                    'desc'    => 'Responded to customer inquiries, resolved issues professionally, maintained high satisfaction standards, and managed communications across multiple channels while collaborating with internal teams on complex cases.',
                    'skills'  => ['Customer Service Excellence', 'Conflict Resolution', 'Time Management'],
                ],
            ],

            'education' => [
                [
                    'school'  => 'University of South-East Asia (USEA)',
                    'degree'  => 'Bachelor of Information Technology (Current)',
                    'period'  => 'Expected Graduation: 2027',
                    'desc'    => 'Pursuing a focus on software development, system analysis, database management, and information systems through academic coursework and practical projects.',
                    'extra'   => ['System Analysis & Design', 'Software Engineering', 'Database Management', 'Web Development', 'Computer Networks', 'Data Structures & Algorithms'],
                ],
                [
                    'school'  => 'Journey Within Our Community (JWOC)',
                    'degree'  => 'Certificate of Completion',
                    'period'  => 'Leadership & Community Development',
                    'desc'    => 'Completed training programs focused on leadership, communication, teamwork, and community engagement, strengthening the ability to work effectively with diverse groups.',
                    'extra'   => ['Leadership Skills', 'Communication', 'Team Collaboration', 'Critical Thinking'],
                ],
            ],

            'certifications' => [
                ['title' => 'CCNA I',  'subtitle' => 'Cisco Certified Network Associate', 'desc' => 'Network Fundamentals, Routing & Switching, IP Addressing, Network Security Basics.'],
                ['title' => 'CCNA II', 'subtitle' => 'Cisco Certified Network Associate', 'desc' => 'Network Infrastructure, Routing Technologies, Switching Technologies, Troubleshooting.'],
                ['title' => 'Hardware Fundamentals', 'subtitle' => 'Computer Hardware', 'desc' => 'Computer components, hardware installation, maintenance, and troubleshooting.'],
                ['title' => 'JWOC Certificate', 'subtitle' => 'Leadership Development', 'desc' => 'Leadership and professional development program completion.'],
            ],

            'languages' => [
                ['name' => 'Khmer',   'level' => 100, 'desc' => 'Native Proficiency'],
                ['name' => 'English', 'level' => 65,  'desc' => 'Intermediate Professional Proficiency'],
            ],

            'interests' => [
                'Full Stack Web Development', 'Software Engineering', 'Hospitality Technology',
                'Business Management Systems', 'Digital Transformation', 'UI/UX Design',
                'Database Systems', 'System Analysis', 'Enterprise Applications',
                'Cloud Computing', 'Artificial Intelligence Applications',
            ],

            'careerObjective' => "My objective is to become a highly skilled Full Stack Developer and Software Engineer capable of designing, developing, and managing modern enterprise applications. I am particularly interested in hospitality technology, business management systems, and digital transformation solutions that help organizations improve efficiency and customer experiences.\n\nOver the next several years, I aim to strengthen my expertise in software architecture, cloud technologies, modern frontend frameworks, and scalable backend systems while contributing to innovative projects that create measurable business value.",
        ];

        return view('portfolio.index', $data);
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        // Mail::to(config('portfolio.contact_email'))->send(new ContactMail($validated));

        return back()->with('success', "Message sent! I'll get back to you soon.");
    }
}
