let modal = document.querySelector("#post-overlay");

const openModal = function() {
    modal.style.display = "flex";
}
const closeModal = function() {
    modal.style.display = "none";
}
let postBtn = document.querySelector("#action-buttons button:first-child");
postBtn.addEventListener("click", openModal);
let closeBtn = document.querySelector("#post-form #btn-close");
closeBtn.addEventListener("click", closeModal);
modal.addEventListener("click", (e) => {
    if (e.target.id === "post-overlay") {
        closeModal();
    }
});

let errDiv = document.querySelector("#form-error");
document.querySelector("#post-form").addEventListener("submit", (e) => {
    let fileInput = document.querySelector("#video");
    const maxSize = 20971520; //20 MB
    
    if (fileInput.files[0].size > maxSize) {
      errDiv.innerHTML = "<span>File is too large. Maximum allowed size is 20 MB</span>";
      e.preventDefault();
    }
});
document.querySelector("#video").addEventListener("change", (e) => {
    const maxSize = 20971520; //20 MB
    
    if (e.target.files[0].size <= maxSize) {
      errDiv.innerHTML = "";
    }
});

document.querySelector("#action-buttons button:last-child").addEventListener("click", function() {
    window.location.href = "profile_settings.php";
});

let deleteButtons = document.querySelectorAll(".post-delete-button");
let deletePostModal = document.querySelector("#delete-post-overlay");
let cancelButton = document.querySelector("#cancel-delete-post");
let postIdInput = document.querySelector("#delete-post-id");

deleteButtons.forEach(button => {
    button.addEventListener("click", function() {
        let postId = this.dataset.postId;
        postIdInput.value = postId;
        deletePostModal.style.display = "flex";
    });
});

cancelButton.addEventListener("click", (e) => {
    deletePostModal.style.display = "none";
});