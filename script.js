
function addPatient(){
   return alert("Patient added");
}

function addDoctor(){
   return alert("Doctor added");
}

function addAppointment(){
   return alert("Appointment booked");
}

function deleteAppointment(){
     confirm("Are you sure you want to delete this appointment?");
}

function logout(){
   let answer = confirm("Are you sure you want to log out?");
   if(answer){
    window.location.href="login.html";
   }
   else{

   }
}