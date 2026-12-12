let home=document.getElementById("ho");
let homeT=document.getElementById("home");
home.addEventListener("click", function(event){
    event.preventDefault();

    homeT.scrollIntoView({
        behavior: "smooth"});
});

let about=document.getElementById("ab");
let aboutT=document.getElementById("about");
about.addEventListener("click", function(event){
    event.preventDefault();
    
    aboutT.scrollIntoView({
        behavior: "smooth"});
});

let education=document.getElementById("ed");
let educationT=document.getElementById("education");
education.addEventListener("click", function(event){
    event.preventDefault();
    
    educationT.scrollIntoView({
        behavior: "smooth"});
});

let skill=document.getElementById("sk");
let skillT=document.getElementById("skills");
skill.addEventListener("click", function(event){
    event.preventDefault();
    
    skillT.scrollIntoView({
        behavior: "smooth"});
});

let project=document.getElementById("pr");
let projectT=document.getElementById("projects");
project.addEventListener("click", function(event){
    event.preventDefault();
    
    projectT.scrollIntoView({
        behavior: "smooth"});
});

let contact=document.getElementById("co");
let contactT=document.getElementById("contact");
contact.addEventListener("click", function(event){
    event.preventDefault();
    
    contactT.scrollIntoView({
        behavior: "smooth"});
});
