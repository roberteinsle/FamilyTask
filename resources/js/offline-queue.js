// Changes the user makes while offline wait here (IndexedDB) and are sent
// in order once the network is back. Every API write is idempotent, so a
// request that reached the server before the connection dropped can be
// sent again without harm.
const DB_NAME = 'familytask';
const STORE = 'queue';

function open() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, 1);
        request.onupgradeneeded = () => request.result.createObjectStore(STORE, { keyPath: 'seq', autoIncrement: true });
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

async function run(mode, action) {
    const db = await open();
    return new Promise((resolve, reject) => {
        const tx = db.transaction(STORE, mode);
        const result = action(tx.objectStore(STORE));
        tx.oncomplete = () => resolve(result.result);
        tx.onerror = () => reject(tx.error);
    });
}

export const queue = {
    add: (entry) => run('readwrite', (store) => store.add(entry)),
    all: () => run('readonly', (store) => store.getAll()),
    remove: (seq) => run('readwrite', (store) => store.delete(seq)),
    clear: () => run('readwrite', (store) => store.clear()),
};
