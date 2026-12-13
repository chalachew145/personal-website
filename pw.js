function validateForm(){
let name=document.getElementById("name").value.trim();
if(name === ""){
    alert("please enter your name");
    return false;
}
else if(name.length < 2 || name.length > 100){
    alert("please enter valid name, the name is between two and one hundred characters");
    return false;
}
let email=document.getElementById("email").value.trim();
let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
if(email === ""){
    alert("please enter your email");
    return false;
}
else if(!emailPattern.test(email)){
    alert("please enter your valid email");
    return false;
}
let message=document.getElementById("message").value.trim();
if(message === ""){
    alert("please enter your message");
    return false;
}
return true;
}

//smooth scrolling for anchor tags
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function(e){
        e.preventDefault();
        document.querySelector(this.getAttribute("href")).scrollIntoView({
            behavior: "smooth"
        });
    });
});