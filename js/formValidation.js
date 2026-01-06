var arr = new Array(6).fill(false);
function checkUsername() {
  var username = document.getElementById("usernameField").value;
  if (username.includes(" ")) {
    document.getElementById("messageUsername").style.color = "red";
    document.getElementById("messageUsername").innerHTML =
      "Λάθος όνομα χρήστη! Πρέπει να μην περιέχει κενά.";
    arr[0]=false;
    
    return;
  }
  arr[0]=true;
  
  document.getElementById("messageUsername").innerHTML = "";
  
}

function checkPassword() {
  var password = String(document.getElementById("passwordField").value);
  if (password.length < 7 || password.includes(" ")) {
    document.getElementById("message").style.color = "red";
    document.getElementById("message").innerHTML =
      "Λάθος κωδικός! Πρέπει να είναι πάνω από 6 χαρακτήρες χωρίς κενά.";
      arr[1]=false;
    return;
  }
  arr[1]=true;
  document.getElementById("message").innerHTML = "";
}

function checkPassword2() {
  var password = String(document.getElementById("passwordField").value);
  var password2 = String(document.getElementById("secondPasswordField").value);

  if (password == password2) {
    document.getElementById("message2").style.color = "green";
    document.getElementById("message2").innerHTML = "Matching";
    arr[2]=true;
    return;
  }
  if (password != password2) {
    document.getElementById("message2").style.color = "red";
    document.getElementById("message2").innerHTML = "Not matching";
    arr[2]=false;
    return;
  }
}

function checkEmail() {
  var pattern = /^\w+@[a-zA-Z_]+?\.[a-zA-Z]{2,3}$/;
  var email = String(document.getElementById("emailField").value);
  var symbol = email.split("@");
  if (email.match(pattern)) {
    document.getElementById("messageEmail").innerHTML = "";
    arr[3]=true;
    return;
  }
  document.getElementById("messageEmail").style.color = "red";
  document.getElementById("messageEmail").innerHTML = "Invalid email";
  arr[3]=false;
}

function checkPhone() {
  var phone = Number(String(document.getElementById("phoneField").value));
  if (Number.isInteger(phone)) {
    document.getElementById("messagePhone").innerHTML = "";
    arr[4]=true;
    return;
  }
  arr[4]=false;
  document.getElementById("messagePhone").style.color = "red";
  document.getElementById("messagePhone").innerHTML = "Invalid phone format";
}

function checkAmka() {
  var amka = String(document.getElementById("amkaField").value);
  if (amka.length == 11 && Number.isInteger(Number(amka))) {
    document.getElementById("messageAmka").innerHTML = "";
    arr[5]=true;
    return;
  }
  arr[5]=false;
  document.getElementById("messageAmka").style.color = "red";
  document.getElementById("messageAmka").innerHTML = "Invalid ΑΜΚΑ";
}

function checkAfm() {
  var afm = String(document.getElementById("afmField").value);
  if (afm.length == 9 && Number.isInteger(Number(afm))) {
    document.getElementById("messageAfm").innerHTML = "";
    arr[5]=true;
    return;
  }
  document.getElementById("messageAfm").style.color = "red";
  document.getElementById("messageAfm").innerHTML = "Invalid ΑΦΜ";
  arr[5]=false;
}

function checkAll(){
  if( arr.every(element => element === true)){
    return true;
  }else{
    
    document.getElementById("messageLog").style.color="red";
    document.getElementById("messageLog").innerHTML="ΔΩΣΕ ΣΩΣΤΟ FORMAT";
    console.log(arr[0]);
    console.log(arr[1]);
    console.log(arr[2]);
    console.log(arr[3]);
    console.log(arr[4]);
    console.log(arr[5]);
    event.preventDefault();
    


    return false;
  }
}
function checkAllDoctor(){
  if( arr.every(element => element === true)){
    return true;
  }else{
    
    document.getElementById("messageLog").style.color="red";
    document.getElementById("messageLog").innerHTML="ΔΩΣΕ ΣΩΣΤΟ FORMAT";
    console.log(arr[0]);
    console.log(arr[1]);
    console.log(arr[2]);
    console.log(arr[3]);
    console.log(arr[4]);
    console.log(arr[5]);
    event.preventDefault();
    


    return false;
  }
}


