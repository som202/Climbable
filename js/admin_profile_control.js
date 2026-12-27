let deleteProfileBtn = document.querySelector("#admin-action-buttons #delete-button");
let deleteForm = document.querySelector("#delete-user-profile");
let cancelDeleteBtn = document.querySelector("#delete-cancel-button");

deleteProfileBtn.addEventListener("click", (e) => {
    console.log("hi");
    e.target.style.display = "none";
    deleteForm.style.display = "flex";
});
cancelDeleteBtn.addEventListener("click", (e) => {
    deleteForm.style.display = "none";
    deleteProfileBtn.style.display = "block";
});