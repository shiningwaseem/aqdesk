import './bootstrap';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';

import '../css/app.css';


/*
|--------------------------------------------------------------------------
| Password Show / Hide
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', () => {

    document
        .querySelectorAll('[data-password-toggle]')
        .forEach((button) => {

            button.addEventListener('click', () => {

                const targetId =
                    button.getAttribute(
                        'data-password-toggle'
                    );

                const input =
                    document.getElementById(targetId);

                if (!input) {
                    return;
                }

                const isPassword =
                    input.type === 'password';

                input.type =
                    isPassword
                        ? 'text'
                        : 'password';

                button.textContent =
                    isPassword
                        ? 'Hide'
                        : 'Show';

                button.setAttribute(
                    'aria-label',
                    isPassword
                        ? 'Hide password'
                        : 'Show password'
                );

            });

        });

});


/*
|--------------------------------------------------------------------------
| Profile Avatar Preview
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', () => {

    const avatarInput =
        document.getElementById('avatar');

    const avatarPreview =
        document.getElementById('avatarPreview');

    const avatarFallback =
        document.getElementById('avatarFallback');

    if (!avatarInput || !avatarPreview) {
        return;
    }

    avatarInput.addEventListener(
        'change',
        (event) => {

            const file =
                event.target.files?.[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();

            reader.onload = (e) => {

                avatarPreview.src =
                    e.target.result;

                avatarPreview.classList.remove(
                    'd-none'
                );

                if (avatarFallback) {
                    avatarFallback.classList.add(
                        'd-none'
                    );
                }

            };

            reader.readAsDataURL(file);

        }
    );

});


/*
|--------------------------------------------------------------------------
| Admin Dashboard Charts
|--------------------------------------------------------------------------
|
| Chart.js is loaded only when at least one AQDesk admin chart
| exists on the current page.
|
*/

document.addEventListener(
    'DOMContentLoaded',
    async () => {

        const overviewCanvas =
            document.getElementById(
                'adminPlatformOverviewChart'
            );

        const distributionCanvas =
            document.getElementById(
                'adminContentDistributionChart'
            );

        const growthCanvas =
            document.getElementById(
                'adminGrowthChart'
            );


        /*
         * Do nothing outside the admin dashboard.
         */
        if (
            !overviewCanvas
            &&
            !distributionCanvas
            &&
            !growthCanvas
        ) {
            return;
        }


        /*
         * Load Chart.js only when needed.
         */
        const {
            default: Chart
        } = await import('chart.js/auto');


        /*
         * AQDesk design colours.
         */
        const rootStyles =
            getComputedStyle(
                document.documentElement
            );

        const primary =
            rootStyles
                .getPropertyValue('--aq-primary')
                .trim()
            || '#233876';

        const secondary =
            rootStyles
                .getPropertyValue('--aq-secondary')
                .trim()
            || '#3e67d7';

        const accent =
            rootStyles
                .getPropertyValue('--aq-accent')
                .trim()
            || '#11a683';

        const muted =
            rootStyles
                .getPropertyValue('--aq-muted')
                .trim()
            || '#697386';

        const border =
            rootStyles
                .getPropertyValue('--aq-border')
                .trim()
            || '#e2e8f0';


        /*
         * Keep Chart.js typography consistent
         * with the rest of AQDesk.
         */
        Chart.defaults.font.family =
            getComputedStyle(
                document.body
            ).fontFamily;


        /*
        |--------------------------------------------------------------------------
        | JSON Data Helper
        |--------------------------------------------------------------------------
        */

        const readJson = (
            element,
            key,
            fallback = []
        ) => {

            if (!element?.dataset[key]) {
                return fallback;
            }

            try {

                return JSON.parse(
                    element.dataset[key]
                );

            } catch (error) {

                console.error(
                    `Unable to parse chart data: ${key}`,
                    error
                );

                return fallback;

            }

        };


        /*
        |--------------------------------------------------------------------------
        | Platform Overview — Bar Chart
        |--------------------------------------------------------------------------
        */

        if (overviewCanvas) {

            const labels =
                readJson(
                    overviewCanvas,
                    'labels'
                );

            const values =
                readJson(
                    overviewCanvas,
                    'values'
                );

            new Chart(
                overviewCanvas,
                {
                    type: 'bar',

                    data: {
                        labels: labels,

                        datasets: [
                            {
                                label:
                                    'Platform Records',

                                data:
                                    values,

                                backgroundColor:
                                    secondary,

                                borderColor:
                                    primary,

                                borderWidth:
                                    1,

                                borderRadius:
                                    7,

                                maxBarThickness:
                                    54,
                            },
                        ],
                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio:
                            false,

                        plugins: {

                            legend: {
                                display: false,
                            },

                        },

                        scales: {

                            y: {
                                beginAtZero: true,

                                ticks: {
                                    precision: 0,
                                },

                                grid: {
                                    color: border,
                                },
                            },

                            x: {
                                grid: {
                                    display: false,
                                },
                            },

                        },

                    },
                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Content Distribution — Doughnut Chart
        |--------------------------------------------------------------------------
        */

        if (distributionCanvas) {

            const labels =
                readJson(
                    distributionCanvas,
                    'labels'
                );

            const values =
                readJson(
                    distributionCanvas,
                    'values'
                );

            new Chart(
                distributionCanvas,
                {
                    type: 'doughnut',

                    data: {

                        labels:
                            labels,

                        datasets: [
                            {
                                data:
                                    values,

                                backgroundColor: [
                                    primary,
                                    secondary,
                                    accent,
                                    '#7c8db5',
                                    '#d7a63d',
                                ],

                                borderWidth:
                                    0,

                                hoverOffset:
                                    6,
                            },
                        ],

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio:
                            false,

                        cutout:
                            '68%',

                        plugins: {

                            legend: {

                                position:
                                    'bottom',

                                labels: {

                                    usePointStyle:
                                        true,

                                    padding:
                                        18,

                                },

                            },

                        },

                    },
                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Platform Growth — Line Chart
        |--------------------------------------------------------------------------
        */

        if (growthCanvas) {

            const labels =
                readJson(
                    growthCanvas,
                    'labels'
                );

            const users =
                readJson(
                    growthCanvas,
                    'users'
                );

            const questions =
                readJson(
                    growthCanvas,
                    'questions'
                );

            new Chart(
                growthCanvas,
                {
                    type: 'line',

                    data: {

                        labels:
                            labels,

                        datasets: [

                            {
                                label:
                                    'New Users',

                                data:
                                    users,

                                borderColor:
                                    primary,

                                backgroundColor:
                                    primary,

                                tension:
                                    0.35,

                                pointRadius:
                                    4,

                                pointHoverRadius:
                                    6,
                            },

                            {
                                label:
                                    'Questions',

                                data:
                                    questions,

                                borderColor:
                                    accent,

                                backgroundColor:
                                    accent,

                                tension:
                                    0.35,

                                pointRadius:
                                    4,

                                pointHoverRadius:
                                    6,
                            },

                        ],

                    },

                    options: {

                        responsive:
                            true,

                        maintainAspectRatio:
                            false,

                        interaction: {

                            mode:
                                'index',

                            intersect:
                                false,

                        },

                        plugins: {

                            legend: {

                                position:
                                    'bottom',

                                labels: {

                                    usePointStyle:
                                        true,

                                    padding:
                                        18,

                                },

                            },

                        },

                        scales: {

                            y: {

                                beginAtZero:
                                    true,

                                ticks: {
                                    precision: 0,
                                },

                                grid: {
                                    color: border,
                                },

                            },

                            x: {

                                grid: {
                                    display: false,
                                },

                            },

                        },

                    },
                }
            );

        }

    }
);