<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="personal  website">
    <meta name="author" content="chalachew">
    <title>personal website</title>
    <link rel="stylesheet" href="pw.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script type="text/javascript" src="pw.js" defer></script>
  </head>
  <body>
    <header>
      <nav>
        <div class="logo">Chalachew.</div>
        <ul class="nav-links">
          <li><a href="#home" id="ho">Home</a></li>
          <li><a href="#about" id="ab">About</a></li>
          <li><a href="#education" id="ed">Education</a></li>
          <li><a href="#skills" id="sk">Skills</a></li>
          <li><a href="#projects" id="pr">Projects</a></li>
          <li><a href="#contact" id="co">Contact</a></li>
        </ul>
      </nav>
    </header>
    
    <section class="homes" id="home">
      <div class="profile">
        <img src="image.png" alt="chalachew profile picture">
      </div>
      <div class="homes-content">
        <p><span style="color: hwb(175 13% 11%);">welcome to my personal website</span></p>
        <h1>Hey,I'm  <span>chalachew Alebel</span></h1>
        <p>Software Engineering Student</p>
        <p id="para">I'm learning to build modern,responsive websites and turn ideas into useful projects through programming.</p>
        <a href="#skills" class="t-skills">My skills</a>
        <a href="#contact" class="t-contact">contact me</a>
        <a href="#about" class="t-about">About me</a>
      </div>
    </section>
    
     <section id="about" class="about">
      <h2>About me</h2>
      <div class="about-text">
        <p>
          Hello, I'm <strong>Chalachew Alebel</strong>,
          a Software Engineering student at Bahir Dar
          University, Ethiopia.
        </p>
        <p>
          I come from a small village in Ethiopia.
          My educational journey began at Gulim Primary
          School, followed by Bure Shikudad secondary and Preparatory
          School. After successfully completing the
          Ethiopian University Entrance Examination,
          I joined Bahir Dar University in 2016 E.C.
        </p>
        <p>
          Software Engineering was not my original
          academic plan. When I first joined university,
          I had limited exposure to technology.
          However, during my freshman year, I discovered
          the power of technology and how it can solve
          real-world problems. That experience inspired
          me to pursue this field.
        </p>
        <p>
          Currently, I am developing my programming
          and problem-solving skills. I am particularly
          interested in frontend web development and
          building useful, responsive websites.
          I also practice programming through personal
          projects such as a Calculator, ATM
          System, and railway Ticket Booking System.
        </p>
        <p>
          My long-term ambition is to become a skilled
          Software Engineer and eventually specialize
          in Artificial Intelligence Engineering.
          I want to use technology to create meaningful
          solutions that make a positive difference
          in society.
        </p>
      </div>
      </section>
      
    <section class="edu" id="education">
      <h2>Education</h2> 
      <P>
        My educational journey has played an important role in shaping my knowledge, skills, and personal development.
         Throughout my academic life, I have continued learning, exploring new ideas, and preparing myself for future opportunities.
      </P>
      <br>
      <p>
        Bahir Dar University Bachelor of Science in Software Engineering<br>
         I am currently pursuing my degree in Software Engineering at Bahir Dar University.
         My studies are helping me develop knowledge in programming, software development, and problem-solving. 
        I am also improving my practical skills through programming exercises and personal projects.
      </p>
      <br>
      <p>
        Bure Shikudad secondary and Preparatory School.<br>Preparatory Education completed my preparatory education at Bure Shikudad Preparatory School.
         During this period, I strengthened my academic foundation and prepared for the Ethiopian University Entrance Examination.
      </p>
      <br>
      <p>
        Gulim Primary School<br>Primary Education This is where my educational journey began.
         I completed my primary education at Gulim Primary School,
          where I developed the basic knowledge and learning foundation that supported my future academic progress.
      </P>
    </section>

    <section class="skills" id="skills">
      <h2>My Skills</h2>
      <div class="skills-grid">
       <div class="e-skills">
         <img src="Screenshot 2026-11-04 082535456.png" alt="C++">
         <p>C++</p> 
       </div>
       <div class="e-skills">
         <i class="fa-brands fa-java"></i>
         <p>Java</p>
       </div>
       <div class="e-skills">
         <i class="fa-brands fa-html5"></i>
         <p>HTML</p>
       </div>
       <div class="e-skills">
         <i class="fa-brands fa-css3-alt"></i>
         <p>CSS</p>
       </div>
       <div class="e-skills">
         <i class="fa-brands fa-js"></i>
         <p>JavaScript</p>
       </div>
       <div class="e-skills">
         <img src="Screenshot 2026-11-04 082535.png" alt="data structure and algorithm">
         <p>Data structure and Algorithm</p>
       </div>
       <div class="e-skills">
         <img src="Screenshot 2026-11-04 082535.png" alt="DataBase">
         <p>DataBase</p>
       </div>
       <div class="e-skills">
         <i class="fa-brands fa-github"></i>
         <p>git and GitHub</p>
       </div>
     </div>
    </section>
    
    <section class="projects" id="projects">
      <h2>My Projects</h2>
      <div class="projects-grid">
       <div class="e-projects">
         <img src="calculator.png" alt="ATM system">
         <p>clear and well UI ethio ATM SYSTEM in many languages</p>
        </div>
        <div class="e-projects">
         <img src="railway.png" alt="railway ticket Booking system">
         <p>this system make easy the booking system of railway ticket by show all necessary information ,like available seat, available railway with departure and arival time.</p>
        </div>
      </div>
    </section>
    
    <section class="contact" id="contact">
      <h2>Contact Me</h2>
      <form action="contactProcess.php" method="post" id="contact-form" onsubmit="return validateForm()">
        <input type="text" name="name" id="name" placeholder="your name">
        <input type="email" name="email" id="email" placeholder="your Email">
        <textarea name="message" id="message" placeholder="your message"></textarea>
        <button type="submit" name="send_message"id="submit">send your message</button>
      </form>
    </section>
    <footer>
      <p>&copy; chalachew alebel. built with HTML, CSS and JS.</p> 
      <a href="#home" id="scroll">go to up ^</a>
      <p>>> Email me via  chalachewalebel015@gmail.com</p>
    </footer>
  </body>
</html>
