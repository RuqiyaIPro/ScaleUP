  const navButtons = document.querySelectorAll(".nav-link[data-tab]");
  const tabPanels = document.querySelectorAll(".tab-panel");

  function switchTab(tabName) {
    navButtons.forEach(function (btn) {
      btn.classList.toggle("active", btn.dataset.tab === tabName);
    });

    tabPanels.forEach(function (panel) {
      panel.classList.toggle("active", panel.id === "tab-" + tabName);
    });
  }

  navButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      switchTab(btn.dataset.tab);
    });
  });

  function switchTab(tabName) {
    navButtons.forEach(function (btn) {
      btn.classList.toggle("active", btn.dataset.tab === tabName);
    });

    tabPanels.forEach(function (panel) {
      panel.classList.toggle("active", panel.id === "tab-" + tabName);
    });
  }

  navButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      switchTab(btn.dataset.tab);
    });
  });








  const ideasContainer = document.getElementById("ideas-container");
  if (ideasData.length === 0) {
    ideasContainer.className = "empty-card";
    ideasContainer.textContent =
      'You haven\'t submitted any ideas or factories yet. Click "+ Add Idea" above to start!';
  }


  const approvedTbody = document.getElementById("approved-tbody");
  if (approvedRequestsData.length === 0) {
    approvedTbody.innerHTML =
      '<tr><td colspan="7" class="table-empty-msg">No approved requests found.</td></tr>';
  } else {
    approvedTbody.innerHTML = approvedRequestsData
      .map(function (item) {
        return (
          "<tr>" +
          "<td><strong>" + item.requestId + "</strong></td>" +
          "<td><strong>" + item.projectName + "</strong></td>" +
          "<td>" + item.investor + "</td>" +
          "<td>" + item.amount + "</td>" +
          "<td>" + item.approvalDate + "</td>" +
          '<td><span class="status-approved">' + item.status + "</span></td>" +
          '<td><a href="' + item.detailsUrl + '" class="view-link">View Details</a></td>' +
          "</tr>"
        );
      })
      .join("");
  }


  const pendingTbody = document.getElementById("pending-tbody");
  if (pendingApprovalData.length === 0) {
    pendingTbody.innerHTML =
      '<tr><td colspan="6" class="table-empty-msg">All your ideas and factories have been approved, or none posted yet.</td></tr>';
  };