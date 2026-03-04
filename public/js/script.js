document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar toggle (if implemented)
    const mobileToggle = document.querySelector('.mobile-toggle');
    const sidebar = document.querySelector('.sidebar');

    if (mobileToggle && sidebar) {
        mobileToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 4000);
    }
});

function confirmDelete() {
    return confirm("¿Está seguro de que desea eliminar este cliente? Esta acción no se puede deshacer.");
}

function filterTable() {
    let input = document.getElementById("searchInput");
    let filter = input ? input.value.toLowerCase() : "";

    let startDateInput = document.getElementById("startDate");
    let endDateInput = document.getElementById("endDate");

    let startDate = startDateInput && startDateInput.value ? new Date(startDateInput.value) : null;
    let endDate = endDateInput && endDateInput.value ? new Date(endDateInput.value) : null;

    let rows = document.querySelectorAll(".table tbody tr");

    rows.forEach(row => {
        // Ignorar fila vacía si la hay
        if (row.cells.length === 1 && row.cells[0].colSpan > 1) return;

        let text = row.textContent.toLowerCase();
        let textMatch = text.includes(filter);

        let dateMatch = true;
        let rowDateStr = row.getAttribute("data-date");

        if (rowDateStr && (startDate || endDate)) {
            let rowDate = new Date(rowDateStr);
            // reset hours for accurate day comparison
            rowDate.setHours(0, 0, 0, 0);

            if (startDate) {
                let sDate = new Date(startDate);
                sDate.setHours(0, 0, 0, 0);
                // Fix timezone difference effectively by creating UTC timestamp comparison
                sDate = new Date(sDate.getTime() + Math.abs(sDate.getTimezoneOffset() * 60000));

                if (rowDate < sDate) dateMatch = false;
            }
            if (endDate) {
                let eDate = new Date(endDate);
                eDate.setHours(0, 0, 0, 0);
                eDate = new Date(eDate.getTime() + Math.abs(eDate.getTimezoneOffset() * 60000));

                if (rowDate > eDate) dateMatch = false;
            }
        }

        row.style.display = (textMatch && dateMatch) ? "" : "none";
    });
}

