<?php
?>
<div id="accordion-editor">
    <h2>Конструктор акордеону</h2>

    <form id="accordion-form">
        <div id="accordion-items"></div>

        <button type="button" id="add-item">Додати елемент</button>
        <button type="submit">Зберегти на сервері</button>

        <div id="save-status" class="status"></div>
    </form>
</div>

<script>
    (() => {
        const itemsContainer = document.getElementById("accordion-items");
        const addBtn         = document.getElementById("add-item");
        const form           = document.getElementById("accordion-form");
        const statusEl       = document.getElementById("save-status");

        function createItem(title = "", content = "") {
            const idx    = itemsContainer.children.length + 1;
            const wrapper = document.createElement("div");
            wrapper.className = "accordion-item-editor";

            wrapper.innerHTML = `
            <label>Заголовок ${idx}:<br>
                <input type="text" name="title" value="${title.replace(/"/g, "&quot;")}">
            </label>
            <label>Текст ${idx}:<br>
                <textarea name="content">${content.replace(/</g, "&lt;").replace(/>/g, "&gt;")}</textarea>
            </label>
            <button type="button" class="remove-item">Видалити</button>
            <hr>
        `;

            wrapper.querySelector(".remove-item").addEventListener("click", () => {
                wrapper.remove();
                renumber();
            });

            itemsContainer.appendChild(wrapper);
        }

        function renumber() {
            [...itemsContainer.querySelectorAll(".accordion-item-editor")].forEach((el, i) => {
                const n = i + 1;
                el.querySelector("label:nth-of-type(1)").childNodes[0].textContent = `Заголовок ${n}:`;
                el.querySelector("label:nth-of-type(2)").childNodes[0].textContent = `Текст ${n}:`;
            });
        }

        addBtn.addEventListener("click", () => createItem());

        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const items = [];
            itemsContainer.querySelectorAll(".accordion-item-editor").forEach(el => {
                const title   = el.querySelector('input[name="title"]').value.trim();
                const content = el.querySelector('textarea[name="content"]').value.trim();
                if (title || content) {
                    items.push({ title, content });
                }
            });

            if (!items.length) {
                statusEl.textContent = "Додайте хоча б один елемент.";
                statusEl.className   = "status error";
                return;
            }

            statusEl.textContent = "Збереження...";
            statusEl.className   = "status";

            try {
                const resp = await fetch("save_accordion.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ items })
                });

                const data = await resp.json();

                if (!resp.ok) {
                    throw new Error(data.error || "Помилка збереження");
                }

                statusEl.textContent = "Збережено!";
                statusEl.className   = "status ok";
            } catch (err) {
                statusEl.textContent = err.message;
                statusEl.className   = "status error";
            }
        });

        fetch("get_accordion.php")
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(data => {
                if (Array.isArray(data.items) && data.items.length) {
                    data.items.forEach(it => createItem(it.title || "", it.content || ""));
                } else {
                    createItem();
                }
            })
            .catch(() => createItem());
    })();
</script>
