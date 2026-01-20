import Gantt from 'frappe-gantt';
import '../css/vendor/frappe-gantt.css';

const buildToolbar = (container, ganttInstance) => {
    if (!container || !ganttInstance) {
        return;
    }

    const toolbar = document.createElement('div');
    toolbar.className = 'flex flex-wrap gap-2 mb-3';
    const modes = [
        { label: 'Jour', value: 'Day' },
        { label: 'Semaine', value: 'Week' },
        { label: 'Mois', value: 'Month' },
        { label: 'Trimestre', value: 'Quarter Day' },
        { label: 'Annee', value: 'Year' },
    ];

    modes.forEach((mode) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = mode.label;
        btn.className = 'px-3 py-1 text-sm rounded border border-gray-300';
        btn.addEventListener('click', () => {
            ganttInstance.change_view_mode(mode.value);
        });
        toolbar.appendChild(btn);
    });

    container.parentNode.insertBefore(toolbar, container);
};

const renderGantt = () => {
    const container = document.querySelector('#gantt');
    if (!container) {
        return;
    }

    const tasks = window.__GANTT_TASKS__ || [];
    if (!Array.isArray(tasks) || tasks.length === 0) {
        container.innerHTML = "<div class='text-sm text-gray-500'>Aucun planning pour afficher le Gantt.</div>";
        return;
    }

    const viewMode = window.__GANTT_VIEW_MODE__ || 'Month';
    const ganttInstance = new Gantt('#gantt', tasks, {
        view_mode: viewMode,
        date_format: 'YYYY-MM-DD',
    });

    buildToolbar(container, ganttInstance);
};

window.addEventListener('DOMContentLoaded', renderGantt);
