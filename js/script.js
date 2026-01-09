function validateRegistration() {
    let password = document.getElementById("password").value;
    let phone = document.getElementById("phone").value;
    
    if(password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }
    
    if(phone.length < 10) {
        alert("Please enter a valid phone number.");
        return false;
    }
    
    return true;
}

function validateJobPost() {
    let salary = document.getElementById("salary").value;
    let employees = document.getElementById("employees_required").value;
    
    if(salary < 0) {
        alert("Salary cannot be negative.");
        return false;
    }
    
    if(employees < 1) {
        alert("At least one employee must be required.");
        return false;
    }
    
    return true;
}
