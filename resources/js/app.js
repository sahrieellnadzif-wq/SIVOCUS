const monthFormatter = new Intl.DateTimeFormat('id-ID', {
    month: 'long',
    year: 'numeric',
});

const displayFormatter = new Intl.DateTimeFormat('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
});

const dayFormatter = new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
});

function parseLocalDateTime(value) {
    const match = /^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})$/.exec(value ?? '');

    if (!match) {
        return null;
    }

    const [year, month, day, hour, minute] = match.slice(1).map(Number);
    const date = new Date(year, month - 1, day, hour, minute);

    return date.getFullYear() === year
        && date.getMonth() === month - 1
        && date.getDate() === day
        && date.getHours() === hour
        && date.getMinutes() === minute
        ? date
        : null;
}

function dateValue(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

function initializeDateTimePicker(root) {
    const display = root.querySelector('[data-datetime-display]');
    const valueInput = root.querySelector('[data-datetime-value]');
    const panel = root.querySelector('[data-datetime-panel]');
    const toggle = root.querySelector('[data-datetime-toggle]');
    const monthTitle = root.querySelector('[data-month-title]');
    const daysContainer = root.querySelector('[data-calendar-days]');
    const hourSelect = root.querySelector('[data-time-hour]');
    const minuteSelect = root.querySelector('[data-time-minute]');

    if (!display || !valueInput || !panel || !toggle || !monthTitle || !daysContainer || !hourSelect || !minuteSelect) {
        return;
    }

    const selected = parseLocalDateTime(valueInput.value);
    let activeDate = selected ?? new Date();
    let hasSelection = Boolean(selected);
    let visibleMonth = new Date(activeDate.getFullYear(), activeDate.getMonth(), 1);

    if (selected) {
        hourSelect.value = String(selected.getHours()).padStart(2, '0');
        minuteSelect.value = String(selected.getMinutes()).padStart(2, '0');
        display.value = `${displayFormatter.format(selected)} · ${hourSelect.value}:${minuteSelect.value}`;
    }

    function updateValue() {
        const time = `${hourSelect.value}:${minuteSelect.value}`;

        if (!hasSelection || !activeDate) {
            valueInput.value = '';
            display.value = '';
            display.setCustomValidity('');
            return;
        }

        valueInput.value = `${dateValue(activeDate)}T${time}`;
        display.value = `${displayFormatter.format(activeDate)} · ${time}`;
        display.setCustomValidity('');
    }

    function renderCalendar() {
        monthTitle.textContent = monthFormatter.format(visibleMonth);
        daysContainer.replaceChildren();

        const firstWeekday = (visibleMonth.getDay() + 6) % 7;
        const daysInMonth = new Date(
            visibleMonth.getFullYear(),
            visibleMonth.getMonth() + 1,
            0,
        ).getDate();
        const todayValue = dateValue(new Date());
        const selectedValue = hasSelection && activeDate ? dateValue(activeDate) : '';

        for (let cell = 0; cell < 42; cell += 1) {
            const dayNumber = cell - firstWeekday + 1;

            if (dayNumber < 1 || dayNumber > daysInMonth) {
                const emptyCell = document.createElement('span');
                emptyCell.setAttribute('aria-hidden', 'true');
                daysContainer.append(emptyCell);
                continue;
            }

            const day = new Date(
                visibleMonth.getFullYear(),
                visibleMonth.getMonth(),
                dayNumber,
            );
            const dayButton = document.createElement('button');
            const currentValue = dateValue(day);
            const isSelected = currentValue === selectedValue;
            const isToday = currentValue === todayValue;

            dayButton.type = 'button';
            dayButton.textContent = String(dayNumber);
            dayButton.setAttribute('aria-label', dayFormatter.format(day));
            dayButton.setAttribute('aria-pressed', String(isSelected));
            dayButton.className = 'flex aspect-square w-full items-center justify-center rounded-lg text-sm font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600';
            dayButton.classList.add(
                ...(isSelected
                    ? ['bg-teal-600', 'font-bold', 'text-white', 'hover:bg-teal-700']
                    : ['text-slate-700', 'hover:bg-teal-50', 'hover:text-teal-800']),
            );

            if (isToday && !isSelected) {
                dayButton.classList.add('ring-1', 'ring-inset', 'ring-teal-300', 'font-bold', 'text-teal-700');
            }

            dayButton.addEventListener('click', () => {
                activeDate = day;
                hasSelection = true;
                updateValue();
                renderCalendar();
            });

            daysContainer.append(dayButton);
        }
    }

    function setOpen(isOpen) {
        panel.hidden = !isOpen;
        display.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-expanded', String(isOpen));

        if (isOpen) {
            const pickerBounds = root.getBoundingClientRect();
            const viewportWidth = document.documentElement.clientWidth || window.innerWidth;
            const panelWidth = Math.min(352, viewportWidth - 24);
            const horizontalOffset = Math.max(
                12 - pickerBounds.left,
                Math.min(0, viewportWidth - 12 - pickerBounds.left - panelWidth),
            );

            panel.style.width = `${panelWidth}px`;
            panel.style.position = 'absolute';
            panel.style.left = `${horizontalOffset}px`;
            panel.style.right = 'auto';
            panel.style.top = 'calc(100% + 0.5rem)';
            panel.style.bottom = 'auto';
            panel.style.transform = 'none';
            panel.style.maxHeight = '';
            panel.style.overflowY = '';

            const currentValue = parseLocalDateTime(valueInput.value);
            activeDate = currentValue ?? new Date();
            hasSelection = Boolean(currentValue);
            visibleMonth = new Date(activeDate.getFullYear(), activeDate.getMonth(), 1);

            if (!currentValue) {
                hourSelect.value = '09';
                minuteSelect.value = '00';
            }

            renderCalendar();
            panel.hidden = false;

            const panelHeight = panel.getBoundingClientRect().height;
            const roomBelow = window.innerHeight - pickerBounds.bottom - 8;
            const roomAbove = pickerBounds.top - 8;

            if (panelHeight > roomBelow && panelHeight > roomAbove) {
                panel.style.position = 'fixed';
                panel.style.left = `${Math.max(12, (viewportWidth - panelWidth) / 2)}px`;
                panel.style.top = `${Math.max(12, (window.innerHeight - Math.min(panelHeight, window.innerHeight - 24)) / 2)}px`;
                panel.style.maxHeight = `${window.innerHeight - 24}px`;
                panel.style.overflowY = 'auto';
            } else if (panelHeight > roomBelow) {
                panel.style.top = 'auto';
                panel.style.bottom = 'calc(100% + 0.5rem)';
            }
        } else {
            panel.style.position = '';
            panel.style.left = '';
            panel.style.right = '';
            panel.style.top = '';
            panel.style.bottom = '';
            panel.style.transform = '';
            panel.style.maxHeight = '';
            panel.style.overflowY = '';
        }

        panel.hidden = !isOpen;
    }

    toggle.addEventListener('click', () => setOpen(panel.hidden));
    display.addEventListener('click', () => setOpen(panel.hidden));
    display.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            setOpen(panel.hidden);
        }
    });

    root.querySelector('[data-month-previous]')?.addEventListener('click', () => {
        visibleMonth.setMonth(visibleMonth.getMonth() - 1);
        renderCalendar();
    });

    root.querySelector('[data-month-next]')?.addEventListener('click', () => {
        visibleMonth.setMonth(visibleMonth.getMonth() + 1);
        renderCalendar();
    });

    root.querySelector('[data-datetime-today]')?.addEventListener('click', () => {
        const today = new Date();
        activeDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        hasSelection = true;
        visibleMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        updateValue();
        renderCalendar();
    });

    root.querySelector('[data-datetime-clear]')?.addEventListener('click', () => {
        hasSelection = false;
        updateValue();
        renderCalendar();
        setOpen(false);
    });

    root.querySelector('[data-datetime-done]')?.addEventListener('click', () => {
        if (activeDate) {
            updateValue();
        }

        setOpen(false);
        display.focus();
    });

    hourSelect.addEventListener('change', updateValue);
    minuteSelect.addEventListener('change', updateValue);

    document.addEventListener('pointerdown', (event) => {
        if (!root.contains(event.target) && !panel.hidden) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });

    display.form?.addEventListener('submit', (event) => {
        if (display.required && !valueInput.value) {
            event.preventDefault();
            display.setCustomValidity('Pilih tanggal dan waktu terlebih dahulu.');
            display.reportValidity();
            setOpen(true);
        }
    });
}

function initializeResponsiveSelect(root) {
    const select = root.querySelector('[data-responsive-select-native]');
    const trigger = root.querySelector('[data-responsive-select-trigger]');
    const label = root.querySelector('[data-responsive-select-label]');
    const menu = root.querySelector('[data-responsive-select-menu]');
    const options = Array.from(root.querySelectorAll('[data-responsive-option]'));

    if (!select || !trigger || !label || !menu || options.length !== select.options.length) {
        return;
    }

    function syncSelection() {
        const selectedIndex = select.selectedIndex;

        label.textContent = select.options[selectedIndex].textContent.trim();
        options.forEach((option, index) => {
            option.setAttribute('aria-selected', String(index === selectedIndex));
            option.tabIndex = index === selectedIndex ? 0 : -1;
        });
    }

    function setOpen(isOpen, focusSelectedOption = false) {
        menu.hidden = !isOpen;
        trigger.setAttribute('aria-expanded', String(isOpen));

        if (isOpen && focusSelectedOption) {
            options[select.selectedIndex]?.focus();
        }
    }

    function selectOption(index) {
        select.selectedIndex = index;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        setOpen(false);
        trigger.focus();
    }

    function focusOption(index) {
        const nextIndex = (index + options.length) % options.length;

        options[nextIndex].focus();
    }

    select.classList.add('sr-only');
    select.setAttribute('aria-hidden', 'true');
    select.tabIndex = -1;
    trigger.hidden = false;
    syncSelection();

    trigger.addEventListener('click', () => {
        setOpen(menu.hidden, menu.hidden);
    });

    trigger.addEventListener('keydown', (event) => {
        if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
            event.preventDefault();
            setOpen(true, true);
        }
    });

    options.forEach((option, index) => {
        option.addEventListener('click', () => selectOption(index));
        option.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                focusOption(index + 1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                focusOption(index - 1);
            } else if (event.key === 'Home') {
                event.preventDefault();
                focusOption(0);
            } else if (event.key === 'End') {
                event.preventDefault();
                focusOption(options.length - 1);
            } else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selectOption(index);
            } else if (event.key === 'Escape') {
                event.preventDefault();
                setOpen(false);
                trigger.focus();
            } else if (event.key === 'Tab') {
                setOpen(false);
            }
        });
    });

    select.addEventListener('change', syncSelection);
    select.addEventListener('invalid', (event) => {
        event.preventDefault();
        setOpen(true);
        trigger.focus();
    });

    document.addEventListener('pointerdown', (event) => {
        if (!root.contains(event.target) && !menu.hidden) {
            setOpen(false);
        }
    });
}

document.querySelectorAll('[data-datetime-picker]').forEach(initializeDateTimePicker);
document.querySelectorAll('[data-responsive-select]').forEach(initializeResponsiveSelect);

// GSAP & Lenis smooth scrolling and fluid micro-animations
import Lenis from 'lenis';
import gsap from 'gsap';

// 1. Initialize Lenis Smooth Scroll
const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
    touchMultiplier: 1.5,
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}
requestAnimationFrame(raf);

// Theme Toggle (Dark Mode / Light Mode)
function setupThemeToggle() {
    const themeToggleBtn = document.getElementById('theme-toggle');
    const lightIcon = document.getElementById('theme-toggle-light-icon');
    const darkIcon = document.getElementById('theme-toggle-dark-icon');

    function updateIcons(isDark) {
        if (lightIcon && darkIcon) {
            if (isDark) {
                lightIcon.classList.remove('hidden');
                darkIcon.classList.add('hidden');
            } else {
                lightIcon.classList.add('hidden');
                darkIcon.classList.remove('hidden');
            }
        }
    }

    const currentTheme = localStorage.getItem('theme') ||
        (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

    updateIcons(currentTheme === 'dark');

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateIcons(isDark);
        });
    }
}

// Elegant Custom Rounded Dropdown for all select.sivocus-select (opens cleanly downwards)
function initializeSivocusDropdowns() {
    const selects = document.querySelectorAll('select.sivocus-select:not([data-responsive-select-native])');
    if (selects.length === 0) return;

    const allPanels = [];

    function closeAll(exceptPanel = null) {
        allPanels.forEach(({ panel, button, chevron }) => {
            if (panel === exceptPanel) return;
            panel.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
            chevron.classList.remove('rotate-180');
        });
    }

    selects.forEach((select) => {
        if (select.dataset.sivocusEnhanced === 'true') return;
        select.dataset.sivocusEnhanced = 'true';

        const isAutoWidth = select.classList.contains('sm:w-auto');
        const isLarge = select.classList.contains('rounded-2xl') || select.classList.contains('py-3');

        const wrapper = document.createElement('div');
        wrapper.className = isAutoWidth
            ? 'relative w-full min-w-0 sm:w-auto'
            : 'relative w-full min-w-0';

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        select.classList.add('sr-only');
        select.setAttribute('tabindex', '-1');

        const button = document.createElement('button');
        button.type = 'button';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.className = [
            'flex w-full min-w-0 items-center justify-between gap-2.5 text-left transition focus:outline-none focus:ring-2 focus:ring-teal-500/25',
            isLarge
                ? 'rounded-2xl px-4 py-3 text-sm font-medium'
                : 'rounded-xl px-3.5 py-2 text-xs font-semibold',
            'border border-slate-200 border-l-[3px] border-l-teal-500 bg-white text-slate-700 shadow-xs hover:border-teal-300',
            'dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800/90 dark:text-slate-100 dark:hover:border-teal-500/60',
        ].join(' ');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'block truncate';

        const chevron = document.createElement('span');
        chevron.className = 'shrink-0 text-teal-600 transition-transform duration-150 dark:text-teal-400';
        chevron.innerHTML = '<svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m6 9 6 6 6-6"/></svg>';

        button.append(labelSpan, chevron);

        const panel = document.createElement('div');
        panel.setAttribute('role', 'listbox');
        panel.dataset.sivocusDropdownPanel = 'true';
        panel.className = [
            'absolute left-0 top-full z-50 mt-2 hidden min-w-full w-max max-w-[min(22rem,calc(100vw-2rem))] overflow-hidden',
            'rounded-2xl border border-teal-200/80 border-l-[3px] border-l-teal-500 bg-white/95 p-1.5 shadow-xl shadow-slate-900/15 backdrop-blur-xl',
            'dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-900/95 dark:shadow-slate-950/80',
        ].join(' ');

        const list = document.createElement('div');
        list.className = 'max-h-60 space-y-0.5 overflow-y-auto overscroll-contain';
        panel.appendChild(list);

        function renderOptions() {
            const selectedOption = select.options[select.selectedIndex];
            labelSpan.textContent = selectedOption ? selectedOption.textContent.trim() : 'Pilih...';
            list.replaceChildren();

            Array.from(select.options).forEach((opt) => {
                const isSelected = opt.value === select.value;
                const item = document.createElement('button');
                item.type = 'button';
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', String(isSelected));
                item.disabled = opt.disabled;
                item.className = [
                    'flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left transition',
                    isLarge ? 'text-sm' : 'text-xs',
                    isSelected
                        ? 'bg-teal-50 font-semibold text-teal-700 dark:bg-teal-950/70 dark:text-teal-300'
                        : 'font-medium text-slate-700 hover:bg-slate-100/80 dark:text-slate-200 dark:hover:bg-slate-800/80',
                    opt.disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer',
                ].join(' ');

                const textEl = document.createElement('span');
                textEl.className = 'block break-words';
                textEl.textContent = opt.textContent.trim();
                item.appendChild(textEl);

                if (isSelected) {
                    const check = document.createElement('span');
                    check.className = 'shrink-0 text-teal-600 dark:text-teal-400';
                    check.innerHTML = '<svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.5 12.75l6 6 9-13.5"/></svg>';
                    item.appendChild(check);
                }

                item.addEventListener('click', () => {
                    if (opt.disabled) return;
                    const changed = select.value !== opt.value;
                    select.value = opt.value;
                    renderOptions();
                    closeAll();
                    if (changed) {
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                list.appendChild(item);
            });
        }

        renderOptions();

        button.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = panel.classList.contains('hidden');
            closeAll(panel);

            if (isHidden) {
                panel.classList.remove('hidden', 'right-0', 'left-auto');
                panel.classList.add('left-0');
                // Prevent right-edge overflow on narrow screens
                const rect = panel.getBoundingClientRect();
                if (rect.right > window.innerWidth - 12) {
                    panel.classList.remove('left-0');
                    panel.classList.add('right-0', 'left-auto');
                }
                button.setAttribute('aria-expanded', 'true');
                chevron.classList.add('rotate-180');
            } else {
                closeAll();
            }
        });

        wrapper.append(button, panel);
        allPanels.push({ panel, button, chevron });
    });

    document.addEventListener('click', () => closeAll());
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });
}

// Micro-interactions with GSAP
document.addEventListener('DOMContentLoaded', () => {
    setupThemeToggle();
    initializeSivocusDropdowns();
    // Stagger in cards & headers with smooth entry
    const animElements = document.querySelectorAll(
        'section, header, .rounded-3xl, .rounded-2xl.border:not([data-sivocus-dropdown-panel]), [role="tabpanel"]'
    );
    if (animElements.length > 0) {
        gsap.from(animElements, {
            opacity: 0,
            y: 18,
            duration: 0.6,
            stagger: 0.06,
            ease: 'power2.out',
            clearProps: 'all',
        });
    }

    // Subtle hover/press scale effect for main action buttons
    const interactiveButtons = document.querySelectorAll(
        'button[type="submit"], nav a, a.rounded-xl, a.rounded-2xl'
    );
    interactiveButtons.forEach((btn) => {
        btn.addEventListener('mouseenter', () => {
            gsap.to(btn, { scale: 1.015, duration: 0.2, ease: 'power1.out' });
        });
        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, { scale: 1, duration: 0.2, ease: 'power1.out' });
        });
    });
});

