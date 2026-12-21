const appUrl = document.querySelector('meta[name="app-url"]').content.replace(/\/$/, "");


const searchInput = document.getElementById("student-search");
const tableBody = document.getElementById("student-table-body");
const previousButton = document.getElementById("student-previous");
const nextButton = document.getElementById("student-next");
const pageDisplay = document.getElementById("student-page");

let currentPage = 1;
let lastPage = 1;
let debounceTimer;
let controller = null;

// Load students using Fetch API
async function loadStudents() {

    if (controller) {
        controller.abort();
    }

    controller = new AbortController();

    const search = searchInput.value;

    const params = new URLSearchParams({
        search: search,
        page: currentPage
    });

    try {

        const response = await fetch(`${appUrl}/students/data?${params}`, {
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            signal: controller.signal
        });

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        const data = await response.json();

        currentPage = data.current_page;
        lastPage = data.last_page;

        renderStudents(data.students);
        updatePagination();

    } catch (error) {

        if (error.name === "AbortError") {
            console.log("Previous request cancelled.");
            return;
        }

        console.error("Failed to load students:", error);
        tableBody.innerHTML = `
            <tr>
                <td colspan="5">Could not load students.</td>
            </tr>
        `;
    }
}

// Display students in the table
function renderStudents(students) {

    tableBody.innerHTML = "";

    if (students.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        `;
        return;
    }

    students.forEach(student => {

        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${student.id}</td>
            <td>${escapeHtml(student.name)}</td>
            <td>${escapeHtml(student.email)}</td>
            <td>${escapeHtml(student.phone)}</td>

            <td>
                <a class="btn-secondary" href="${appUrl}/students/${student.id}">View</a>

                <a class="btn-secondary" href="${appUrl}/students/${student.id}/edit">Edit</a>

                <form action="${appUrl}/students/${student.id}"
                      method="POST"
                      style="display:inline">

                    <input type="hidden"
                           name="_token"
                           value="${document.querySelector('meta[name="csrf-token"]').content}">

                    <input type="hidden"
                           name="_method"
                           value="DELETE">

                    <button class="btn-danger" type="submit">Delete</button>
                </form>
            </td>
        `;

        tableBody.appendChild(row);
    });
}

// Escape HTML to prevent unsafe user input being rendered as HTML
function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}

// Update pagination buttons
function updatePagination() {

    pageDisplay.textContent =
        `Page ${currentPage} of ${lastPage}`;

    previousButton.disabled = currentPage <= 1;
    nextButton.disabled = currentPage >= lastPage;
}

// Search students with debounce
searchInput.addEventListener("input", () => {

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        currentPage = 1;
        loadStudents();
    }, 300);

});

// Previous page
previousButton.addEventListener("click", () => {

    if (currentPage > 1) {
        currentPage--;
        loadStudents();
    }

});

// Next page
nextButton.addEventListener("click", () => {

    if (currentPage < lastPage) {
        currentPage++;
        loadStudents();
    }

});

// Load students when the page opens
loadStudents();
