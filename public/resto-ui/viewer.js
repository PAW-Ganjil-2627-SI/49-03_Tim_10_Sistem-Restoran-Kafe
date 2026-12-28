(() => {
    const box = document.getElementById('viewer-search');
    const table = document.querySelector('.resto-card table');
    if (!box || !table) return;
    const headers = Array.from(table.tHead.rows[0].cells, cell => cell.textContent.trim());
    const rows = Array.from(table.tBodies[0].rows).filter(row => row.cells.length > 1);
    if (!rows.length) return;
    const records = rows.map(row => {
        const values = Array.from(row.cells, (cell, i) => {
            cell.dataset.label = headers[i];
            return i ? cell.textContent.trim() : '';
        });
        return {row, text: values.join(' ').toLocaleLowerCase('id')};
    });
    const status = document.createElement('p');
    status.className = 'my-3 text-center text-secondary';
    status.setAttribute('role', 'status');
    status.hidden = true;
    table.after(status);
    const input = box.querySelector('input');
    function filter() {
        const query = input.value.trim().toLocaleLowerCase('id');
        let count = 0;
        records.forEach(({row, text}) => {
            row.hidden = !text.includes(query);
            if (!row.hidden) row.cells[0].textContent = ++count;
        });
        status.hidden = count > 0;
        status.textContent = count ? '' : 'Tidak ada hasil yang cocok.';
    }
    box.hidden = false;
    input.addEventListener('input', filter);
    filter();
})();
