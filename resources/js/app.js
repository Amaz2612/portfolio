/**
 * Entry point voor alle JavaScript. Elke feature is een losse ES-module
 * die we hier initialiseren zodra de DOM klaar is.
 */
import { initNavigation } from './modules/nav.js';

document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
});
