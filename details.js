document.addEventListener("DOMContentLoaded", function () {

    const searchApproved = document.getElementById("search-approved");
    const approvedTable = document.getElementById("approved-requests-table");

    if (searchApproved && approvedTable) {
        searchApproved.addEventListener("input", function () {
            filterTable(searchApproved.value, approvedTable);
        });
    }


    const searchPending = document.getElementById("search-pending");
    const pendingTable = document.getElementById("pending-approval-table");

    if (searchPending && pendingTable) {
        searchPending.addEventListener("input", function () {
            filterTable(searchPending.value, pendingTable);
        });
    }


    if (pendingTable) {
        const rows = pendingTable.querySelectorAll("tbody tr");

        rows.forEach(function (row) {
            const approveBtn = row.querySelector(".btn-approve");
            const rejectBtn = row.querySelector(".btn-reject");
            const statusBadge = row.querySelector(".badge");

            if (approveBtn && statusBadge) {
                approveBtn.addEventListener("click", function () {
                    statusBadge.textContent = "Approved";
                    statusBadge.className = "badge approved";
                });
            }

            if (rejectBtn && statusBadge) {
                rejectBtn.addEventListener("click", function () {
                    statusBadge.textContent = "Rejected";
                    statusBadge.className = "badge";
                    statusBadge.style.backgroundColor = "#f8d7da";
                    statusBadge.style.color = "#842029";
                });
            }
        });
    }


    const contactForm = document.querySelector(".contact-form");
    if (contactForm) {
        contactForm.addEventListener("submit", function (event) {
            const nameInput = document.getElementById("name");
            const emailInput = document.getElementById("email");
            const messageInput = document.getElementById("message");

            if (
                !nameInput.value.trim() ||
                !emailInput.value.trim() ||
                !messageInput.value.trim()
            ) {
                event.preventDefault();
                alert("Please fill out all fields before sending.");
                return;
            }

            event.preventDefault();
            alert("Your message has been sent (demo mode).");
            contactForm.reset();
        });
    }
});


function filterTable(query, table) {
    const filterText = query.toLowerCase().trim();
    const rows = table.querySelectorAll("tbody tr");

    rows.forEach(function (row) {
        const rowText = row.textContent.toLowerCase();
        if (rowText.includes(filterText)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}