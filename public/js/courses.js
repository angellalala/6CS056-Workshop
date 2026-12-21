const appUrl = document.querySelector('meta[name="app-url"]').content.replace(/\/$/, "");

const modal = document.getElementById("course-modal");

const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";

    modal.classList.add("open");

    try {
        const response = await fetch(`${appUrl}/courses/${id}/delete`);

        if (!response.ok) {
            throw new Error("Could not load content");
        }

        const deleteForm = await response.text();

        modalBody.innerHTML = deleteForm;

    } catch (error) {
        console.error(error);
        modalBody.innerHTML = "Failed to load content";
    }
}

document.addEventListener("click", (e) => {
    if (
        e.target.closest(".modal-close, [data-modal-close]") ||
        e.target === modal
    ) {
        modal.classList.remove("open");
    }
});

async function confirmDelete(button) {
    const id = button.dataset.id;

    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`${appUrl}/courses/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(
                `Request failed with status ${response.status}`
            );
        }

        await searchCourseRequest(currentPage);

        modal.classList.remove("open");

    } catch (error) {
        console.error(error);
        alert("Could not delete the course. Please try again.");

    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

const searchInput = document.getElementById("search");

let debounceTimer;

searchInput.addEventListener("input", () => {
    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        searchCourseRequest();
    }, 300);
});

let controller = null;
let currentPage = 1;

async function searchCourseRequest(page = 1) {
    if (controller) controller.abort();

    controller = new AbortController();

    const searchTerm = searchInput.value;

    const params = new URLSearchParams({
        search: searchTerm,
        page: page
    });

    try {
        const response = await fetch(`${appUrl}/courses/search?${params}`, {
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            signal: controller.signal
        });

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        const result = await response.json();

        if (result.current_page > result.last_page) {
            return searchCourseRequest(result.last_page);
        }

        currentPage = result.current_page;

        renderTable(result.data);
        renderPagination(result);

    } catch (error) {
        if (error.name === "AbortError") {
            console.log("Previous request cancelled");
            return;
        }

        console.error("Search failed:", error);
    }
}

function renderTable(courses) {
    const tbody = document.querySelector("table tbody");

    tbody.innerHTML = "";

    if (courses.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5">No courses found.</td>
            </tr>
        `;
        return;
    }

    courses.forEach((course) => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${course.id}</td>
            <td>${escapeHtml(course.title)}</td>
            <td>${escapeHtml(course.code)}</td>
            <td>${escapeHtml(course.description)}</td>
            <td>
                <a class="btn-secondary" href="${appUrl}/courses/${course.id}">View</a>

                <a class="btn-secondary" href="${appUrl}/courses/${course.id}/edit">Edit</a>

                <button class="btn-danger" type="button"
                    data-id="${course.id}"
                    onclick="openDeleteModal(this)">
                    Delete
                </button>
            </td>
        `;

        tbody.appendChild(row);
    });
}

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}

function renderPagination(result) {
    const pagination = document.getElementById("pagination");

    pagination.innerHTML = `
        <button class="btn-secondary"
            onclick="searchCourseRequest(${result.current_page - 1})"
            ${result.current_page <= 1 ? "disabled" : ""}>
            Previous
        </button>

        <span>
            Page ${result.current_page} of ${result.last_page}
        </span>

        <button class="btn-secondary"
            onclick="searchCourseRequest(${result.current_page + 1})"
            ${result.current_page >= result.last_page ? "disabled" : ""}>
            Next
        </button>
    `;
}