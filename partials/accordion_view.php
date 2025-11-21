<?php
?>
<div id="accordion-view"></div>

<script>
    (() => {
        const container = document.getElementById("accordion-view");
        let lastJson = "";

        function escapeHtml(text) {
            return (text || "")
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;");
        }

        function render(items) {
            if (!Array.isArray(items) || !items.length) {
                container.innerHTML = "<p>Немає збережених елементів акордеону.</p>";
                container.className = "";
                return;
            }

            container.innerHTML = "";
            container.className = "accordion";

            items.forEach((item, index) => {
                const accItem  = document.createElement("div");
                accItem.className = "accordion-item";

                const headerId = `acc-header-${index}`;
                const panelId  = `acc-panel-${index}`;

                accItem.innerHTML = `
                <button class="accordion-header" id="${headerId}" data-target="${panelId}">
                    ${index + 1}. ${escapeHtml(item.title || "Без назви")}
                </button>
                <div class="accordion-panel" id="${panelId}">
                    <p>${escapeHtml(item.content || "")}</p>
                </div>
            `;

                container.appendChild(accItem);
            });

            container.querySelectorAll(".accordion-header").forEach(btn => {
                btn.addEventListener("click", () => {
                    const panel = document.getElementById(btn.dataset.target);
                    const isOpen = panel.classList.contains("open");

                    container.querySelectorAll(".accordion-panel").forEach(p => p.classList.remove("open"));

                    if (!isOpen) {
                        panel.classList.add("open");
                    }
                });
            });
        }

        async function loadAndRender() {
            try {
                const resp = await fetch("get_accordion.php?_=" + Date.now());
                const data = await resp.json();
                const json = JSON.stringify(data.items || []);
                if (json !== lastJson) {
                    lastJson = json;
                    render(data.items || []);
                }
            } catch (err) {
                console.error("Помилка завантаження акордеону:", err);
            }
        }

        loadAndRender();
        setInterval(loadAndRender, 5000);
    })();
</script>
