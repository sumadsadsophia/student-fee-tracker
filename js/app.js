// LOAD PAYMENTS (SAFE)
console.log("app.js loaded");
function load() {
    let t = document.getElementById("paymentTable");
    if (!t) return; // 🔥 prevents error on other pages

    fetch('api/api.php')
    .then(res => res.json())
    .then(data => {
        t.innerHTML = "";

        data.forEach(r => {
            t.innerHTML += `
            <tr>
                <td>${r.name}</td>
                <td>${r.course_name}</td>
                <td>${r.fee_name}</td>
                <td>${r.amount}</td>
                <td>${r.amount_paid}</td>
                <td>${r.status}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="del(${r.id})">
                        Delete
                    </button>
                </td>
            </tr>`;
        });
    });
}


// ADD PAYMENT (FIXED)
function addPayment(){
    fetch('backend/add_payment.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({
            student_id: document.getElementById("student").value,
            fee_id: document.getElementById("fee").value,
            amount_paid: document.getElementById("amount").value
        })
    }).then(()=>load());
}


// DELETE PAYMENT
function del(id){
    fetch('backend/delete_payment.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({id:id})
    }).then(()=>load());
}


// ONLY LOAD WHEN TABLE EXISTS
document.addEventListener("DOMContentLoaded", () => {
    if (document.getElementById("paymentTable")) {
        load();
    }
});


// LOGIN FUNCTION (CORRECT)
function loginStudent() {
    let student_id = document.getElementById("student_id").value;

    fetch("backend/student_login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "student_id=" + encodeURIComponent(student_id)
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === "success") {
            window.location.href = "student_dashboard.php?id=" + data.id;
        } else {
            document.getElementById("message").innerText = data.message;
        }

    })
    .catch(error => {
        document.getElementById("message").innerText = "Server error. Please try again.";
        console.error(error);
    });
}

function goBack() {
    window.location.href = "index.php";
}
