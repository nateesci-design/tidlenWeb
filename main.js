const timeButtons = document.querySelectorAll(".time-btn");

let selectedTime = [];
let bookingData = {
    date: null,
    time: null,
    tables: []
};

const dateInput = document.getElementById("bookingDates")

dateInput.addEventListener("change", () => {
    bookingData.date = dateInput.value;
});


timeButtons.forEach(button => {
    button.addEventListener("click", () => {
        timeButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        button.classList.add("active");

        bookingData.time = button.dataset.time;
    });
});

const tables = document.querySelectorAll(".table");

const selectedTables = document.getElementById("realtable");

const confirmBooking = document.getElementById("confirmBooking");

let selected = [];

tables.forEach(table => {

    table.addEventListener("click", () => {

        const tableID = table.dataset.table;
      

        if (selected.includes(tableID)) {

            selected = selected.filter(id => id !== tableID);

            table.classList.remove("selected");

        } else {

            bookingData.tables.push(tableID);

            table.classList.add("selected");

        }

       

    });

});

confirmBooking.addEventListener("click", () => {

    if (!bookingData.date){
        Swal.fire({
        title: "เกิดข้อผิดพลาด!",
        text: "กรุณาเลือกวันที่ก่อน",
        icon: "error",
        confirmButtonText: "ตกลง"});
        return;

    }

     if (!bookingData.time){
        Swal.fire({
        title: "เกิดข้อผิดพลาด!",
        text: "กรุณาเลือกเวลาก่อน",
        icon: "error",
        confirmButtonText: "ตกลง"});
        return;

    }


    if (bookingData.tables.length === 0) {
        Swal.fire({
        title: "เกิดข้อผิดพลาด!",
        text: "กรุณาเลือกโต๊ะก่อน",
        icon: "error",
        confirmButtonText: "ตกลง"});
        return;
    }

    Swal.fire({
    title: "จองโต๊ะสำเร็จ!",
    text: "ขอบคุณที่ใช้บริการ",
    icon: "success",
    confirmButtonText: "ตกลง"
});

    /* this is a text value for html*/

document.getElementById("realtable").textContent = bookingData.tables.join(", ")
document.getElementById("redate").textContent = bookingData.date

if (bookingData.time == "all-day"){
    document.getElementById("reTime").textContent = "ทั้งวัน";
    console.log("Test");
} else {
document.getElementById("reTime").textContent = bookingData.time + " น.";

}

});

