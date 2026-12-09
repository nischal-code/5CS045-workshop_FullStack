<?php 
$subject = 6;
$modules = 120;
$ques = 40;


$courses = [
    [
        "src" => "https://picsum.photos/seed/webdev/600/400",
        "alt" => "Laptop showing lines of web code",
        "Name" => "Web Development Basic Course",
        "desc" => "Build pages with HTML and CSS, then add layout and responsive design.",
        "modules" => "8 modules",
        "lvl" => "Beginner level",
        "durationHr" => 9
    ],
    [
        "src" => "https://picsum.photos/seed/python/600/400",
        "alt" => "Student writing Python code at a desk",
        "Name" => "Python Programming",
        "desc" => "Learn variables, loops, functions and small projects to practise each idea.",
        "modules" => "10 modules",
        "lvl" => "Beginner level",
        "durationHr" => 1
    ],
    [
        "src" => "https://picsum.photos/seed/cyber/600/400",
        "alt" => "Padlock icon over a digital network background",
        "Name" => "Cyber Security Essentials",
        "desc" => "Learn passwords, networks, common attacks and how to stay safe online.",
        "modules" => "7 modules",
        "lvl" => "Intermediate level",
        "durationHr" => 10
    ],
    [
        "src" => "https://picsum.photos/seed/database/600/400",
        "alt" => "Rows of servers in a data centre",
        "Name" => "Databases and SQL",
        "desc" => "Design tables, write queries and understand how data is stored.",
        "modules" => "6 modules",
        "lvl" => "Intermediate level",
        "durationHr" => 7
    ],
    [
        "src" => "https://picsum.photos/seed/javascript/600/400",
        "alt" => "JavaScript code displayed on a computer screen",
        "Name" => "JavaScript Fundamentals",
        "desc" => "Understand variables, functions, arrays, objects and DOM manipulation.",
        "modules" => "12 modules",
        "lvl" => "Beginner level",
        "durationHr" => 8
    ],
    [
        "src" => "https://picsum.photos/seed/react/600/400",
        "alt" => "React development workspace on a laptop",
        "Name" => "React JS Development",
        "desc" => "Build interactive user interfaces using components, props, state and hooks.",
        "modules" => "14 modules",
        "lvl" => "Intermediate level",
        "durationHr" => 12
    ],
    [
        "src" => "https://picsum.photos/seed/java/600/400",
        "alt" => "Java programming code on a monitor",
        "Name" => "Java Programming",
        "desc" => "Learn object-oriented programming, classes, inheritance and polymorphism.",
        "modules" => "11 modules",
        "lvl" => "Beginner level",
        "durationHr" => 10
    ],
    [
        "src" => "https://picsum.photos/seed/php/600/400",
        "alt" => "PHP code editor on a computer",
        "Name" => "PHP Web Development",
        "desc" => "Create dynamic websites using PHP, forms, sessions and database connections.",
        "modules" => "9 modules",
        "lvl" => "Intermediate level",
        "durationHr" => 9
    ],
    [
        "src" => "https://picsum.photos/seed/nodejs/600/400",
        "alt" => "Backend server development workspace",
        "Name" => "Node.js and Express",
        "desc" => "Develop backend applications, REST APIs and server-side functionality.",
        "modules" => "13 modules",
        "lvl" => "Intermediate level",
        "durationHr" => 14
    ],
    [
        "src" => "https://picsum.photos/seed/uiux/600/400",
        "alt" => "Designer creating a user interface prototype",
        "Name" => "UI UX Design",
        "desc" => "Explore wireframing, prototyping, user research and interface design.",
        "modules" => "8 modules",
        "lvl" => "Beginner level",
        "durationHr" => 6
    ],
    [
        "src" => "https://picsum.photos/seed/flutter/600/400",
        "alt" => "Mobile application development on a laptop",
        "Name" => "Flutter App Development",
        "desc" => "Build cross-platform mobile applications using Dart and Flutter widgets.",
        "modules" => "15 modules",
        "lvl" => "Advanced level",
        "durationHr" => 18
    ],
    [
        "src" => "https://picsum.photos/seed/git/600/400",
        "alt" => "Git version control terminal on a computer",
        "Name" => "Git and GitHub",
        "desc" => "Learn version control, branching, merging and collaborative development.",
        "modules" => "6 modules",
        "lvl" => "Beginner level",
        "durationHr" => 4
    ],
    [
        "src" => "https://picsum.photos/seed/machinelearning/600/400",
        "alt" => "Machine learning data visualization on a screen",
        "Name" => "Machine Learning Basics",
        "desc" => "Understand datasets, algorithms, model training and basic predictions.",
        "modules" => "12 modules",
        "lvl" => "Advanced level",
        "durationHr" => 16
    ],
    [
        "src" => "https://picsum.photos/seed/networking/600/400",
        "alt" => "Network cables connected to server equipment",
        "Name" => "Computer Networking",
        "desc" => "Study IP addresses, protocols, routing and network architecture.",
        "modules" => "9 modules",
        "lvl" => "Intermediate level",
        "durationHr" => 11
    ],
    [
        "src" => "https://picsum.photos/seed/cpp/600/400",
        "alt" => "C++ source code on a programming monitor",
        "Name" => "C++ Programming",
        "desc" => "Learn syntax, pointers, functions, classes and memory management.",
        "modules" => "13 modules",
        "lvl" => "Intermediate level",
        "durationHr" => 15
    ],
    [
        "src" => "https://picsum.photos/seed/datascience/600/400",
        "alt" => "Data analytics charts displayed on a computer",
        "Name" => "Data Science with Python",
        "desc" => "Explore data cleaning, analysis, visualization and statistical techniques.",
        "modules" => "14 modules",
        "lvl" => "Advanced level",
        "durationHr" => 20
    ],
    [
        "src" => "https://picsum.photos/seed/htmlcss/600/400",
        "alt" => "HTML and CSS website design on a screen",
        "Name" => "HTML and CSS Masterclass",
        "desc" => "Master semantic HTML, CSS selectors, flexbox, grid and responsive layouts.",
        "modules" => "10 modules",
        "lvl" => "Beginner level",
        "durationHr" => 7
    ],
    [
        "src" => "https://picsum.photos/seed/docker/600/400",
        "alt" => "Docker containers and development environment",
        "Name" => "Docker and DevOps",
        "desc" => "Learn containers, Docker images, CI CD pipelines and deployment workflows.",
        "modules" => "11 modules",
        "lvl" => "Advanced level",
        "durationHr" => 17
    ],
    [
        "src" => "https://picsum.photos/seed/seo/600/400",
        "alt" => "SEO analytics dashboard with search performance charts",
        "Name" => "Search Engine Optimization",
        "desc" => "Understand keywords, on-page SEO, technical SEO and website ranking.",
        "modules" => "8 modules",
        "lvl" => "Beginner level",
        "durationHr" => 6
    ],
    [
        "src" => "https://picsum.photos/seed/algorithms/600/400",
        "alt" => "Algorithm flowchart and programming notes",
        "Name" => "Data Structures and Algorithms",
        "desc" => "Study arrays, linked lists, stacks, queues, trees and sorting algorithms.",
        "modules" => "16 modules",
        "lvl" => "Advanced level",
        "durationHr" => 22
    ]
];
 ?>