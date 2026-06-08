document.getElementById("form").addEventListener("submit", function(e) {
    e.preventDefault();
    
    var code = document.getElementById("code").value;
    var name = document.getElementById("name").value;
    var course = document.getElementById("course").value;
    var gender = document.querySelector('input[name="gender"]:checked');
    
    var msg = document.getElementById("message");
    
    if (code == "" || name == "" || course == "Select Course" || !gender) {
        msg.innerHTML = "Please fill all fields";
        msg.className = "error";
        return;
    }
    
    if (code.length < 3) {
        msg.innerHTML = "Code must be at least 3 characters";
        msg.className = "error";
        return;
    }
    
    var formData = new FormData(this);
    
    fetch("register.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            msg.innerHTML = "Student added successfully";
            msg.className = "success";
            document.getElementById("form").reset();
            setTimeout(function() {
                window.location.href = "students.php";
            }, 2000);
        } else {
            msg.innerHTML = data.message;
            msg.className = "error";
        }
    })
    .catch(error => {
        msg.innerHTML = "Error: " + error;
        msg.className = "error";
    });
});