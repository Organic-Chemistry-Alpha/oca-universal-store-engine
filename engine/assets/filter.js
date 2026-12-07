// Adapted from OCA Community Store, 2026-12-07.
document.querySelectorAll('.oca-store').forEach(store => {
    const field = store.querySelector('input[type="search"]');
    if (!field) return;
    const cards = [...store.querySelectorAll('[data-catalog-item]')];
    const empty = store.querySelector('[data-no-results]');
    const normalize = value => value.toLocaleLowerCase('pl').replace(/ł/g, 'l').normalize('NFD').replace(/\p{M}/gu, '');
    const filter = () => {
        const query = normalize(field.value.trim());
        cards.forEach(card => { card.hidden = !normalize(card.textContent).includes(query); });
        empty.hidden = cards.some(card => !card.hidden);
    };
    field.addEventListener('input', filter);
    // The server may match product details outside the card text.
});
