import {
    Alpine,
    Livewire,
} from "../../vendor/livewire/livewire/dist/livewire.esm";
import flatpickr from "flatpickr";
import Quill from "quill";
import { Indonesian } from "flatpickr/dist/l10n/id.js";

import "flatpickr/dist/flatpickr.min.css";
import "quill/dist/quill.snow.css";
import DOMPurify from "dompurify";

window.Alpine = Alpine;

document.addEventListener("DOMContentLoaded", () => {
    const disableNativeValidation = (root = document) => {
        root.querySelectorAll("form:not([data-native-validate])").forEach(
            (form) => {
                form.setAttribute("novalidate", "novalidate");
            },
        );
    };

    const extractIntegerDigits = (value) => {
        const rawInput = String(value ?? "").trim();
        if (!rawInput) return "";

        const compactInput = rawInput.toLowerCase().replace(/\s+/g, "");
        const shorthandMatch = compactInput.match(
            /^(\d+(?:[.,]\d+)?)(jt|juta|m|rb|ribu|k)$/i,
        );

        if (shorthandMatch) {
            const numberPart = shorthandMatch[1].replace(",", ".");
            const multiplier = ["jt", "juta", "m"].includes(shorthandMatch[2])
                ? 1_000_000
                : 1_000;
            const numericValue = Number.parseFloat(numberPart);

            if (!Number.isNaN(numericValue)) {
                return Math.round(numericValue * multiplier).toString();
            }
        }

        let input = rawInput;

        input = input.replace(/\s+/g, "").replace(/[^\d.,]/g, "");
        if (!input) return "";

        const hasDot = input.includes(".");
        const hasComma = input.includes(",");

        if (hasDot && hasComma) {
            const decimalSeparator =
                input.lastIndexOf(".") > input.lastIndexOf(",") ? "." : ",";
            const thousandSeparator = decimalSeparator === "." ? "," : ".";

            input = input.split(decimalSeparator)[0];
            input = input.split(thousandSeparator).join("");
        } else if (hasDot || hasComma) {
            const separator = hasDot ? "." : ",";
            const chunks = input.split(separator);

            if (chunks.length === 2 && chunks[1].length <= 2) {
                input = chunks[0];
            } else {
                input = chunks.join("");
            }
        }

        const digits = input.replace(/[^\d]/g, "");
        return digits.replace(/^0+(?=\d)/, "");
    };

    const toIdrFormat = (digits) =>
        digits.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

    const getRichEditorTargets = (root = document) => {
        const targets = [];

        if (
            root instanceof Element &&
            root.matches("textarea[data-rich-editor]")
        ) {
            targets.push(root);
        }

        if (root instanceof Element || root instanceof Document) {
            targets.push(
                ...root.querySelectorAll("textarea[data-rich-editor]"),
            );
        }

        return [...new Set(targets)];
    };

    const uploadRichEditorImage = async (file, uploadUrl, csrfToken) => {
        const formData = new FormData();
        formData.append("upload", file);

        const response = await fetch(uploadUrl, {
            method: "POST",
            body: formData,
            credentials: "same-origin",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                ...(csrfToken ? { "X-CSRF-TOKEN": csrfToken } : {}),
            },
        });

        const payload = await response.json().catch(() => ({}));
        if (!response.ok) {
            throw new Error(payload?.message || "Gagal mengunggah gambar.");
        }

        if (!payload?.url) {
            throw new Error("Respons upload tidak valid.");
        }

        return payload.url;
    };

    const initRichEditors = (root = document) => {
        const csrfToken =
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content") ?? "";
        const targets = getRichEditorTargets(root);

        targets.forEach((textarea) => {
            if (
                textarea.dataset.richEditorBound === "1" ||
                textarea.dataset.richEditorBound === "error"
            )
                return;
            textarea.dataset.richEditorBound = "1";

            const uploadUrl = textarea.dataset.uploadUrl ?? "";

            try {
                const wrapper = document.createElement("div");
                wrapper.className = "rich-editor-shell";
                const editorEl = document.createElement("div");
                editorEl.className = "rich-editor";
                wrapper.appendChild(editorEl);
                textarea.insertAdjacentElement("afterend", wrapper);
                textarea.style.display = "none";

                const sanitizeQuillHtml = (value) => {
                    const html = String(value ?? "");
                    const sanitized = DOMPurify.sanitize(html, {
                        USE_PROFILES: { html: true },
                    });
                    return sanitized === "<p><br></p>" ? "" : sanitized;
                };

                const quill = new Quill(editorEl, {
                    theme: "snow",
                    modules: {
                        toolbar: {
                            container: [
                                [{ header: [1, 2, 3, false] }],
                                ["bold", "italic", "underline", "strike"],
                                [{ list: "ordered" }, { list: "bullet" }],
                                [{ indent: "-1" }, { indent: "+1" }],
                                ["blockquote", "link", "image"],
                                ["clean"],
                            ],
                            handlers: {
                                image: function imageHandler() {
                                    const quillInstance = this.quill;
                                    const input =
                                        document.createElement("input");
                                    input.setAttribute("type", "file");
                                    input.setAttribute("accept", "image/*");
                                    input.click();

                                    input.onchange = async () => {
                                        const file = input.files?.[0];
                                        if (!file) return;

                                        try {
                                            if (!uploadUrl) {
                                                throw new Error(
                                                    "Upload URL editor tidak tersedia.",
                                                );
                                            }

                                            const imageUrl =
                                                await uploadRichEditorImage(
                                                    file,
                                                    uploadUrl,
                                                    csrfToken,
                                                );
                                            const range =
                                                quillInstance.getSelection(
                                                    true,
                                                ) ?? {
                                                    index: quillInstance.getLength(),
                                                    length: 0,
                                                };
                                            quillInstance.insertEmbed(
                                                range.index,
                                                "image",
                                                imageUrl,
                                                "user",
                                            );
                                            quillInstance.setSelection(
                                                range.index + 1,
                                                0,
                                                "silent",
                                            );
                                        } catch (error) {
                                            // eslint-disable-next-line no-console
                                            console.error(
                                                "Upload gambar editor gagal:",
                                                error,
                                            );
                                            alert(
                                                "Upload gambar gagal. Pastikan file valid dan maksimal 5MB.",
                                            );
                                        }
                                    };
                                },
                            },
                        },
                    },
                });

                const initialValue = sanitizeQuillHtml(textarea.value || "");
                if (initialValue) {
                    quill.clipboard.dangerouslyPasteHTML(initialValue);
                }

                const syncValue = () => {
                    const html = quill.root.innerHTML;
                    textarea.value = sanitizeQuillHtml(html);
                };

                quill.on("text-change", syncValue);
                syncValue();

                if (
                    textarea.form &&
                    textarea.dataset.richEditorSubmitBound !== "1"
                ) {
                    textarea.dataset.richEditorSubmitBound = "1";
                    textarea.form.addEventListener("submit", () => {
                        syncValue();
                    });
                }
            } catch (error) {
                textarea.dataset.richEditorBound = "error";
                textarea.style.display = "";
                // eslint-disable-next-line no-console
                console.error("Gagal inisialisasi rich text editor:", error);
            }
        });
    };

    window.initRichEditors = initRichEditors;

    const applyIdrInputFormatting = (root = document) => {
        root.querySelectorAll("input[data-idr-input]").forEach((input) => {
            if (input.dataset.idrBound === "1") return;

            input.dataset.idrBound = "1";

            const reformat = () => {
                const digits = extractIntegerDigits(input.value);
                input.value = digits ? toIdrFormat(digits) : "";
            };

            reformat();
            input.addEventListener("input", reformat);
            input.addEventListener("change", reformat);
            input.addEventListener("blur", reformat);
        });
    };

    disableNativeValidation();
    applyIdrInputFormatting();
    initRichEditors();

    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (!(node instanceof Element)) return;

                if (node.matches("form:not([data-native-validate])")) {
                    node.setAttribute("novalidate", "novalidate");
                }

                disableNativeValidation(node);
                applyIdrInputFormatting(node);
                initRichEditors(node);
            });
        });
    });

    observer.observe(document.body, { childList: true, subtree: true });

    flatpickr("[data-flatpickr]", {
        locale: Indonesian,
        dateFormat: "d/m/Y",
        allowInput: false,
        disableMobile: true,
    });
});

Livewire.start();
