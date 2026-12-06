const timeButtons = document.querySelectorAll(".time-btn");

let selectedTime = [];


timeButtons.forEach(button => {
    button.addEventListener("click", () => {
        timeButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        button.classList.add("active");

        console.log("เวลาที่เลือก:", button.dataset.time);
        selectedTime.push(button.dataset.time);
    });
});

const tables = document.querySelectorAll(".table");

const selectedTables = document.getElementById("selectedTables");

const confirmBooking = document.getElementById("confirmBooking");

let selected = [];

tables.forEach(table => {

    table.addEventListener("click", () => {

        const tableID = table.dataset.table;
      

        // ถ้าเลือกอยู่แล้ว ให้ยกเลิก
        if (selected.includes(tableID)) {

            selected = selected.filter(id => id !== tableID);

            table.classList.remove("selected");

        } else {

            selected.push(tableID);

            table.classList.add("selected");

        }

        // แสดงโต๊ะที่เลือก
        selectedTables.textContent =
            selected.length > 0
                ? selected.join(", ")
                : "ยังไม่ได้เลือก";

    });

});

confirmBooking.addEventListener("click", () => {

    if (selected.length === 0) {
        alert("กรุณาเลือกโต๊ะก่อน");
        return;
    }

    alert("คุณเลือกโต๊ะ: " + selected.join(", "));

});