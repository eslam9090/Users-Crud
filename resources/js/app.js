import "./bootstrap";

// Theme toggle and mobile menu
document.addEventListener("DOMContentLoaded", () => {
    const themeBtn = document.getElementById("themeToggle");
    const mobileBtn = document.getElementById("mobileMenuBtn");
    const mobileMenu = document.getElementById("mobileMenu");

    if (themeBtn) {
        themeBtn.addEventListener("click", () => {
            const isDark = document.documentElement.classList.toggle("dark");
            localStorage.setItem("theme", isDark ? "dark" : "light");
        });
    }

    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    }

    // Global navigation shortcuts (work on all pages)
    document.addEventListener("keydown", (e) => {
        if (e.altKey && e.key.toLowerCase() === "h") {
            window.location.href = "/home";
        }
        if (e.altKey && e.key.toLowerCase() === "u") {
            window.location.href = "/users";
        }
    });

    const usersTbody = document.getElementById("usersTbody");
    if (usersTbody) {
        const modalRoot = document.getElementById("modalRoot");
        const addBtn = document.getElementById("addUserBtn");
        const bulkDeleteBtn = document.getElementById("bulkDeleteBtn");
        const selectAll = document.getElementById("selectAll");

        const openModal = (
            title,
            initial = { name: "", email: "" },
            onSubmit
        ) => {
            const overlay = document.createElement("div");
            overlay.className =
                "fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 animate-fade-in";
            overlay.innerHTML = `
				<div class="w-full max-w-md rounded-lg bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-lg animate-scale-in">
					<div class="px-4 py-3 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
						<h3 class="font-semibold">${title}</h3>
						<button class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-800" data-close>✕</button>
					</div>
					<form class="p-4 space-y-4">
						<div>
							<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">${
                                window.__t?.("messages.name") ?? "Name"
                            }</label>
							<input type="text" name="name" class="w-full rounded-lg border border-gray-300 dark:bg-gray-800 dark:border-gray-700 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" value="${
                                initial.name
                            }" required placeholder="John Doe" />
						</div>
						<div>
							<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">${
                                window.__t?.("messages.email") ?? "Email"
                            }</label>
							<input type="email" name="email" class="w-full rounded-lg border border-gray-300 dark:bg-gray-800 dark:border-gray-700 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" value="${
                                initial.email
                            }" required placeholder="john@example.com" />
						</div>
						<div class="pt-2 flex justify-end gap-2">
							<button type="button" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition" data-close>${
                                window.__t?.("messages.cancel") ?? "Cancel"
                            }</button>
							<button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow-sm transition">${
                                window.__t?.("messages.save") ?? "Save"
                            }</button>
						</div>
					</form>
				</div>`;
            const cleanup = () => overlay.remove();
            overlay.addEventListener("click", (e) => {
                if (e.target === overlay) cleanup();
            });
            overlay
                .querySelectorAll("[data-close]")
                .forEach((btn) => btn.addEventListener("click", cleanup));
            overlay.querySelector("form").addEventListener("submit", (e) => {
                e.preventDefault();
                const data = Object.fromEntries(new FormData(e.currentTarget));
                onSubmit(data, cleanup);
            });
            modalRoot.appendChild(overlay);
            overlay.querySelector('input[name="name"]').focus();
        };

        const refreshBulkState = () => {
            const anyChecked = Array.from(
                usersTbody.querySelectorAll(".rowSelect")
            ).some((i) => i.checked);
            bulkDeleteBtn.disabled = !anyChecked;
            const all = usersTbody.querySelectorAll(".rowSelect");
            selectAll.checked =
                all.length > 0 && Array.from(all).every((i) => i.checked);
        };

        // Add
        if (addBtn) {
            addBtn.addEventListener("click", () => {
                openModal(
                    "Create User",
                    { name: "", email: "" },
                    (data, close) => {
                        const row = document.createElement("tr");
                        row.className = "transition-opacity duration-200";
                        row.style.opacity = 0;
                        row.innerHTML = `
						<td class="px-4 py-3"><input type="checkbox" class="rowSelect"></td>
						<td class="px-4 py-3 whitespace-nowrap"></td>
						<td class="px-4 py-3 whitespace-nowrap"></td>
						<td class="px-4 py-3 text-right whitespace-nowrap">
							<button class="editBtn p-2 rounded-md border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 mr-1" aria-label="Edit" title="Edit">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25Zm2.92 2.33H5v-0.92l9.06-9.06l0.92 0.92L5.92 19.58ZM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83l3.75 3.75l1.84-1.82Z"/></svg>
							</button>
							<button class="deleteBtn p-2 rounded-md text-white bg-rose-600 hover:bg-rose-700" aria-label="Delete" title="Delete">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12ZM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4Z"/></svg>
							</button>
						</td>`;
                        row.querySelectorAll("td")[1].textContent = data.name;
                        row.querySelectorAll("td")[2].textContent = data.email;
                        usersTbody.appendChild(row);
                        requestAnimationFrame(() => {
                            row.style.opacity = 1;
                        });
                        close();
                        refreshBulkState();
                    }
                );
            });
        }

        usersTbody.addEventListener("click", (e) => {
            const target = e.target;
            const row = target.closest("tr");
            if (!row) return;
            const editBtnEl = target.closest(".editBtn");
            const deleteBtnEl = target.closest(".deleteBtn");
            // Edit
            if (editBtnEl) {
                const name = row.querySelectorAll("td")[1].textContent.trim();
                const email = row.querySelectorAll("td")[2].textContent.trim();
                openModal("Edit User", { name, email }, (data, close) => {
                    row.querySelectorAll("td")[1].textContent = data.name;
                    row.querySelectorAll("td")[2].textContent = data.email;
                    close();
                });
            }
            // Delete
            if (deleteBtnEl) {
                row.style.transition = "opacity .18s ease-in";
                row.style.opacity = 0;
                setTimeout(() => row.remove(), 180);
                refreshBulkState();
            }
        });

        // Selection
        usersTbody.addEventListener("change", (e) => {
            if (e.target.classList.contains("rowSelect")) {
                refreshBulkState();
            }
        });
        if (selectAll) {
            selectAll.addEventListener("change", () => {
                usersTbody.querySelectorAll(".rowSelect").forEach((i) => {
                    i.checked = selectAll.checked;
                });
                refreshBulkState();
            });
        }

        // Bulk delete
        if (bulkDeleteBtn) {
            bulkDeleteBtn.addEventListener("click", () => {
                usersTbody
                    .querySelectorAll(".rowSelect:checked")
                    .forEach((cb) => cb.closest("tr")?.remove());
                refreshBulkState();
            });
        }

        // Users page-only shortcuts
        document.addEventListener("keydown", (e) => {
            if (e.altKey && e.key.toLowerCase() === "n") {
                addBtn?.click();
            }
            if (e.key === "Delete" && !e.ctrlKey) {
                const firstDelete = usersTbody.querySelector(".deleteBtn");
                firstDelete?.click();
            }
            if (e.key === "Delete" && e.ctrlKey) {
                bulkDeleteBtn?.click();
            }
            if (e.altKey && e.key.toLowerCase() === "e") {
                const firstEdit = usersTbody.querySelector(".editBtn");
                firstEdit?.click();
            }
        });

        refreshBulkState();
    }
});
