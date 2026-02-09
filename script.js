document.addEventListener("DOMContentLoaded", function() {
    const courseList = document.getElementById('course-list');
    
    // Simulated course data
    const courses = [
        { title: "Introduction à la programmation", description: "Apprenez les bases de la programmation." },
        { title: "Développement Web", description: "Créez des sites web dynamiques." },
        // Ajoutez d'autres cours ici
    ];

    courses.forEach(course => {
        const courseDiv = document.createElement('div');
        courseDiv.classList.add('course');
        courseDiv.innerHTML = `
            <h3>${course.title}</h3>
            <p>${course.description}</p>
            <button>S'inscrire</button>
        `;
        courseList.appendChild(courseDiv);
    });
});