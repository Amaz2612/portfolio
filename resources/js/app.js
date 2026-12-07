/**
 * Entry point voor alle JavaScript. Elke feature is een losse ES-module
 * die we hier initialiseren zodra de DOM klaar is.
 */
import { initNavigation } from './modules/nav.js';
import { initThemeToggle } from './modules/theme.js';
import { initReveal } from './modules/reveal.js';
import { initConfirmForms } from './modules/confirm.js';
import { initRoadmapEditor } from './modules/roadmap-editor.js';
import { initProjectFilter } from './modules/project-filter.js';

document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initThemeToggle();
    initReveal();
    initConfirmForms();
    initRoadmapEditor();
    initProjectFilter();
});
