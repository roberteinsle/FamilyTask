# Tasks

The home page is the task list: a form for new tasks, "To do" and "Done recently" (the last 7 days).

## Rights

| | Parent | Child | Creator |
|---|---|---|---|
| Create a task | yes | yes | – |
| Tick off / reopen any task of the family | yes | yes | yes |
| Change or delete a task | yes | only their own | yes |

A task is for one member or for everyone, and can have a due date. Overdue tasks show their date in red.

When someone other than the creator ticks a task off, the app fires the event `TaskCompleted`; the push notification to the creator hooks in there.

## Offline

FamilyTask is an installable web app (PWA):

- **Install:** iPhone/iPad: Safari → Share → "Add to Home Screen". Android/Chrome: menu → "Install app".
- The service worker (`public/sw.js`) keeps the last loaded task list and the app's files on the device. Without a network the list opens from there.
- Ticking off, reopening, creating and deleting work offline. The change shows immediately and waits in a queue on the device (IndexedDB). As soon as the device is online again, the queue is sent in order and the list reloads with the server's state.
- The API is never cached. Signing out deletes the stored list and the queue.
- Without JavaScript the page still works with plain forms (online only).

Conflicts are simple: ticking off is first come, first served; the last change to a title or assignee wins; a change to a task someone deleted meanwhile is dropped.
