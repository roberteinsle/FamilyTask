import { queue } from './offline-queue';

// Progressive enhancement of the task list on the home page: forms are sent
// to the JSON API, the page changes right away, and without a network the
// change waits in the offline queue. Without JavaScript the forms still work.

const list = {
    open: () => document.getElementById('open-tasks'),
    done: () => document.getElementById('done-tasks'),
};

function xsrfToken() {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
}

async function send(entry, retried = false) {
    const response = await fetch(entry.url, {
        method: entry.method,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': xsrfToken(),
        },
        body: entry.body ? JSON.stringify(entry.body) : undefined,
    });

    if (response.status === 419 && !retried) {
        // Session token rotated (e.g. page came from the offline cache): fetch a fresh one.
        await fetch('/sanctum/csrf-cookie', { credentials: 'same-origin' });
        return send(entry, true);
    }

    return response;
}

let flushing = false;
let needsReload = false;

/** Sends queued changes in order. Returns true when the queue is empty. */
export async function flush() {
    if (flushing) {
        return false;
    }
    flushing = true;
    let sent = 0;
    try {
        for (const entry of await queue.all()) {
            let response;
            try {
                response = await send(entry);
            } catch {
                setOffline(true);
                return false;
            }

            if (response.status === 401) {
                window.location.href = '/login';
                return false;
            }
            if (response.status === 429 || response.status >= 500 || response.status === 419) {
                return false; // Try again later, keep the order.
            }

            // Done, or it can never succeed (404: deleted meanwhile, 422/403: not allowed): drop it.
            await queue.remove(entry.seq);
            sent++;
            if (response.status === 422 || response.status === 403) {
                const data = await response.json().catch(() => ({}));
                showError(data.message);
            }
            if (entry.kind === 'create') {
                document.querySelector(`[data-pending-id="${entry.body.id}"]`)?.remove();
                needsReload = needsReload || response.ok;
                updateEmptyState();
            }
        }
        setOffline(false);
        if (sent > 0) {
            navigator.serviceWorker?.controller?.postMessage('refresh');
        }
        return true;
    } finally {
        flushing = false;
    }
}

function setOffline(offline) {
    const notice = document.getElementById('offline-notice');
    if (notice) {
        notice.hidden = !offline;
    }
}

function showError(message) {
    const box = document.getElementById('sync-error');
    if (box && message) {
        box.textContent = message;
        box.hidden = false;
    }
}

function updateEmptyState() {
    const empty = document.getElementById('no-open-tasks');
    if (empty) {
        empty.hidden = list.open().children.length > 0;
    }
}

/** Moves a task between "to do" and "done" and flips its form. */
function applyToggle(item, done) {
    item.dataset.done = done ? '1' : '0';
    const form = item.querySelector('[data-task-action="toggle"]');
    const button = form.querySelector('button');
    const methodField = form.querySelector('input[name="_method"]');
    methodField.value = done ? 'DELETE' : 'PUT';
    button.setAttribute('aria-pressed', done ? 'true' : 'false');
    button.setAttribute('aria-label', done ? button.dataset.labelDone : button.dataset.labelOpen);
    (done ? list.done() : list.open()).prepend(item);
    updateEmptyState();
}

function applyDelete(item) {
    item.remove();
    updateEmptyState();
}

function applyCreate(id, title) {
    const template = document.getElementById('pending-task');
    const item = template.content.firstElementChild.cloneNode(true);
    item.dataset.pendingId = id;
    item.querySelector('.task-title').textContent = title;
    list.open().append(item);
    updateEmptyState();
}

/** Re-applies queued changes to a page that may come from the offline cache. */
function applyQueued(entries) {
    for (const entry of entries) {
        const item = entry.taskId ? document.querySelector(`[data-task-id="${entry.taskId}"]`) : null;
        if (entry.kind === 'create') {
            applyCreate(entry.body.id, entry.body.title);
        } else if (item && entry.kind === 'complete') {
            applyToggle(item, true);
        } else if (item && entry.kind === 'reopen') {
            applyToggle(item, false);
        } else if (item && entry.kind === 'delete') {
            applyDelete(item);
        }
    }
}

async function enqueue(entry) {
    await queue.add(entry);
    const empty = await flush();
    if (empty && needsReload) {
        // New tasks were confirmed: show them with names and actions from the server.
        window.location.reload();
    }
}

function onSubmit(event) {
    const form = event.target.closest('form[data-task-action]');
    if (!form) {
        return;
    }
    event.preventDefault();

    const action = form.dataset.taskAction;
    const item = form.closest('[data-task-id]');

    if (action === 'create') {
        const data = new FormData(form);
        const body = {
            id: crypto.randomUUID(),
            title: String(data.get('title') || '').trim(),
            assignee_id: data.get('assignee_id') || null,
            due_on: data.get('due_on') || null,
        };
        if (!body.title) {
            return;
        }
        applyCreate(body.id, body.title);
        form.reset();
        enqueue({ kind: 'create', method: 'POST', url: '/api/tasks', body });
    } else if (action === 'toggle') {
        const done = item.dataset.done !== '1';
        applyToggle(item, done);
        enqueue({ kind: done ? 'complete' : 'reopen', taskId: item.dataset.taskId, method: done ? 'PUT' : 'DELETE', url: `/api/tasks/${item.dataset.taskId}/done` });
    } else if (action === 'delete') {
        applyDelete(item);
        enqueue({ kind: 'delete', taskId: item.dataset.taskId, method: 'DELETE', url: `/api/tasks/${item.dataset.taskId}` });
    }
}

export async function initTasks() {
    if (!list.open() || !('indexedDB' in window)) {
        return; // Not the task page, or a browser without IndexedDB: plain forms.
    }

    document.addEventListener('submit', onSubmit);
    window.addEventListener('online', async () => {
        if ((await flush()) && needsReload) {
            window.location.reload();
        }
    });
    window.addEventListener('offline', () => setOffline(true));

    const pending = await queue.all();
    applyQueued(pending);
    if (!navigator.onLine) {
        setOffline(true);
    } else if (pending.length > 0 && (await flush())) {
        window.location.reload();
    }
}

/** On sign-out nothing of the family stays on the device. */
export function initLogout() {
    document.querySelectorAll('form[data-logout]').forEach((form) => {
        form.addEventListener('submit', () => {
            navigator.serviceWorker?.controller?.postMessage('clear');
            if ('indexedDB' in window) {
                queue.clear().catch(() => {});
            }
        });
    });
}
