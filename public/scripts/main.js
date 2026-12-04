function initFlipCards() {
    document.querySelectorAll('.manga-card').forEach(card => {
        card.addEventListener('click', function (e) {
            if (e.target.closest('.alt-names-select, .add-in-catalog-div, .lib-link, .delete-manga-div')) return;
            if (e.target.closest('.window-edit-profile, .window-add-new-catalog, .overlay, .reject-modal')) return;

            document.querySelectorAll('.manga-card.flipped').forEach(flippedCard => {
                if (flippedCard !== this) {
                    flippedCard.classList.remove('flipped');
                }
            });

            this.classList.toggle('flipped');
        });
    });
}

function initsDropdowns() {
    document.querySelectorAll('.select-header').forEach(header => {
        header.addEventListener('click', function (e) {
            e.stopPropagation();
            this.parentElement.classList.toggle('active');
        });
    });

    document.querySelectorAll('.add-in-catalog-div').forEach(catalogDiv => {
        catalogDiv.addEventListener('click', function (e) {
            if (this.closest('form')) return;

            e.stopPropagation();
            this.classList.toggle('active');
        });
    });

    document.querySelectorAll('.pod-menu-div-image').forEach(image => {
        image.addEventListener('click', function (e) {
            e.stopPropagation();
            this.parentElement.classList.toggle('active');
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.alt-names-select') && !e.target.closest('.add-in-catalog-div') && !e.target.closest('.pod-menu-div.active')) {
            document.querySelectorAll('.alt-names-select.active, .add-in-catalog-div.active, .pod-menu-div.active').forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        }
    });
}

function closeAllModals() {
    document.querySelector('.overlay')?.classList.remove('active');
    document.querySelector('.window-add-new-catalog')?.classList.remove('active');
    document.querySelector('.window-edit-profile')?.classList.remove('active');
    document.querySelector('.window-delete-profile')?.classList.remove('active');
}

function initEditModal() {
    const editLink = document.querySelector('main > div:nth-child(2) > a');
    const modal = document.querySelector('.window-add-new-catalog');
    const overlay = document.querySelector('.overlay');

    if (editLink && modal && overlay) {
        editLink.addEventListener('click', function (e) {
            e.preventDefault();
            modal.classList.add('active');
            overlay.classList.add('active');
        });
    }
}

function initProfileModal() {
    const profileBtn = document.querySelector('.edit-profile-btn');
    const profileWindow = document.querySelector('.window-edit-profile');
    const overlay = document.querySelector('.overlay');

    if (profileBtn && profileWindow && overlay) {
        profileBtn.addEventListener('click', function (e) {
            e.preventDefault();
            profileWindow.classList.add('active');
            overlay.classList.add('active');
        });
    }
}

function initDeleteProfileModal() {
    const openBtn = document.getElementById('open-delete-profile');
    const closeBtn = document.getElementById('close-delete-profile');
    const deleteWindow = document.getElementById('delete-profile-window');
    const overlay = document.querySelector('.overlay');

    if (openBtn && deleteWindow && overlay) {
        openBtn.addEventListener('click', function () {
            deleteWindow.classList.add('active');
            overlay.classList.add('active');
        });
    }

    if (closeBtn && deleteWindow && overlay) {
        closeBtn.addEventListener('click', function () {
            deleteWindow.classList.remove('active');
            overlay.classList.remove('active');
        });
    }
}

function initAvatarPreview() {
    const avatarInput = document.getElementById('edit-avatar-input');
    if (!avatarInput) return;

    avatarInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const img = document.querySelector('.window-edit-profile .edit-avatar-image img');
            if (img) img.src = URL.createObjectURL(file);
        }
    });
}

function initOverlayClose() {
    const overlay = document.querySelector('.overlay');
    if (overlay) {
        overlay.addEventListener('click', closeAllModals);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAllModals();
    });
}
function initHomeSliders() {
    document.querySelectorAll('.manga-section, .quote-section').forEach(section => {
        const grid = section.querySelector('.manga-cards, .quote-cards');
        const leftArrow = section.querySelector('.left-arrow-div-image');
        const rightArrow = section.querySelector('.right-arrow-div-image');
        if (!grid || !leftArrow || !rightArrow) return;

        if (leftArrow.querySelector('a') || rightArrow.querySelector('a')) return;

        const cards = [...grid.children].filter(el => el.matches('.manga-card, .quote-card'));
        if (cards.length === 0) return;

        let page = 0;

        const perPage = () => {
            if (getComputedStyle(grid).display !== 'grid') return cards.length;
            const cols = getComputedStyle(grid).gridTemplateColumns.split(' ').length;
            return cols * 2;
        };

        const render = () => {
            const size = perPage();
            const pages = Math.max(1, Math.ceil(cards.length / size));
            if (page >= pages) page = pages - 1;
            if (page < 0) page = 0;

            const paging = pages > 1 && size < cards.length;
            cards.forEach((card, i) => {
                const hidden = paging && (i < page * size || i >= (page + 1) * size);
                card.style.display = hidden ? 'none' : '';
            });

            leftArrow.style.visibility = page > 0 ? 'visible' : 'hidden';
            rightArrow.style.visibility = page < pages - 1 ? 'visible' : 'hidden';
        };

        leftArrow.addEventListener('click', () => { if (page > 0) { page--; render(); } });
        rightArrow.addEventListener('click', () => { page++; render(); });
        window.addEventListener('resize', render);
        render();
    });
}
function initOfferVariants() {
    const DELETE_ICON = '/img/main/DeleteVariant.svg';

    const addVariant = (variants, before, html) => {
        const div = document.createElement('div');
        div.className = 'variant';
        div.innerHTML = html;
        variants.insertBefore(div, before);
        return div;
    };

    document.querySelectorAll('.add-alt-name').forEach(btn => {
        btn.addEventListener('click', function () {
            const variants = this.closest('.variants');
            const div = addVariant(variants, this, `
                <input type="text" name="alterNames[]" placeholder="Название">
                <img src="${DELETE_ICON}" alt="Удалить вариант">`);
            div.querySelector('input').focus();
        });
    });

    const initSelectVariant = (selectSel, buttonSel, fieldName) => {
        const button = document.querySelector(buttonSel);
        const select = document.querySelector(selectSel);
        if (!button || !select) return;

        const container = button.closest('.variants');
        button.addEventListener('click', () => {
            const value = select.value;
            if (!value) return;

            const already = [...container.querySelectorAll(`input[name="${fieldName}[]"]`)]
                .some(input => input.value === value);
            if (already) return;

            const div = document.createElement('div');
            div.className = 'variant';
            div.innerHTML = `
                <p></p>
                <input type="hidden" name="${fieldName}[]" value="">
                <img src="${DELETE_ICON}" alt="Удалить вариант">`;
            div.querySelector('p').textContent = value;
            div.querySelector('input[type="hidden"]').value = value;

            container.insertBefore(div, button.closest('.genre-add-div, .tag-add-div'));

            select.querySelector(`option[value="${CSS.escape(value)}"]`)?.remove();
            select.value = '';
        });
    };

    initSelectVariant('.genre-select', '.add-genre', 'genreNames');
    initSelectVariant('.tag-select', '.add-tag', 'tagNames');

    initSelectVariant('.genre-select', '.add-genre', 'genreNames');
    initSelectVariant('.tag-select', '.add-tag', 'tagNames');

    document.addEventListener('click', (e) => {
        if (!e.target.matches('.variant img[src*="DeleteVariant"]')) return;

        const variant = e.target.closest('.variant');
        const valueP = variant.querySelector('p');

        if (valueP) {
            const genreSelect = document.querySelector('.genre-select');
            const tagSelect = document.querySelector('.tag-select');
            const inGenre = variant.closest('.genre');
            const inTag = variant.closest('.tag');
            const select = inGenre ? genreSelect : (inTag ? tagSelect : null);

            if (select) {
                const option = document.createElement('option');
                option.value = valueP.textContent;
                option.textContent = valueP.textContent;
                select.appendChild(option);
            }
        }

        variant.remove();
    });

    document.getElementById('fileInput')?.addEventListener('change', (e) => {
        const label = e.target.closest('.image-div')?.querySelector('p');
        if (label) label.textContent = e.target.files[0]?.name ?? 'Файл не выбран';
    });
}

function initRejectModal() {
    const rejectModal = document.getElementById('rejectModal');
    if (!rejectModal) return;

    const reasonInput = document.getElementById('rejectReasonInput');
    const errorP = document.getElementById('rejectError');
    let currentAction = null;

    document.querySelectorAll('.reject').forEach(btn => {
        btn.addEventListener('click', () => {
            currentAction = btn.dataset.action;
            document.getElementById('rejectionReason').value = '';
            errorP.hidden = true;
            rejectModal.hidden = false;
            document.getElementById('rejectionReason').focus();
        });
    });

    document.getElementById('rejectCancel').addEventListener('click', () => {
        rejectModal.hidden = true;
        errorP.hidden = true;
    });

    document.getElementById('rejectConfirm').addEventListener('click', () => {
        const reason = document.getElementById('rejectionReason').value.trim();
        if (!reason) {
            errorP.hidden = false;
            return;
        }
        reasonInput.value = reason;
        document.getElementById('rejectForm').action = currentAction;
        document.getElementById('rejectForm').submit();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !rejectModal.hidden) {
            rejectModal.hidden = true;
            errorP.hidden = true;
        }
    });
}

document.addEventListener('DOMContentLoaded', initFlipCards);
document.addEventListener('DOMContentLoaded', initsDropdowns);
document.addEventListener('DOMContentLoaded', initEditModal);
document.addEventListener('DOMContentLoaded', initProfileModal);
document.addEventListener('DOMContentLoaded', initDeleteProfileModal);
document.addEventListener('DOMContentLoaded', initAvatarPreview);
document.addEventListener('DOMContentLoaded', initOverlayClose);
document.addEventListener('DOMContentLoaded', initHomeSliders);
document.addEventListener('DOMContentLoaded', initOfferVariants);
document.addEventListener('DOMContentLoaded', initRejectModal);
