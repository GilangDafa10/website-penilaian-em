import test from 'node:test';
import assert from 'node:assert/strict';
import { createToastQueue } from '../../resources/js/lib/toasts.js';

function harness(limit = 3) {
    let time = 0, nextId = 0, visible = [];
    const timers = new Map();
    const queue = createToastQueue({
        limit, now: () => time,
        schedule: (callback, delay) => { const id = ++nextId; timers.set(id, { callback, at: time + delay }); return id; },
        cancel: id => timers.delete(id),
    });
    queue.subscribe(items => { visible = items; });
    function advance(milliseconds) {
        const end = time + milliseconds;
        while (true) {
            const next = [...timers.entries()].filter(([, timer]) => timer.at <= end).sort((a, b) => a[1].at - b[1].at)[0];
            if (!next) break;
            time = next[1].at;
            timers.delete(next[0]);
            next[1].callback();
        }
        time = end;
    }
    return { queue, advance, visible: () => visible, timers };
}

test('success expires after five seconds; queued notifications get their full duration', () => {
    const { queue, advance, visible } = harness(1);
    queue.show('Pertama', { id: 'one' });
    queue.show('Kedua', { id: 'two' });
    assert.deepEqual(visible().map(item => item.message), ['Pertama']);
    advance(4999);
    assert.equal(visible()[0].id, 'one');
    advance(1);
    assert.equal(visible()[0].id, 'two');
    advance(4999);
    assert.equal(visible()[0].id, 'two');
    advance(1);
    assert.equal(visible().length, 0);
});

test('hover and keyboard focus each pause expiry until both are released', () => {
    const { queue, advance, visible } = harness();
    const id = queue.show('Tersimpan');
    advance(2000);
    queue.pause(id, 'hover');
    queue.pause(id, 'focus');
    advance(10000);
    queue.resume(id, 'hover');
    advance(10000);
    assert.equal(visible().length, 1);
    queue.resume(id, 'focus');
    advance(2999);
    assert.equal(visible().length, 1);
    advance(1);
    assert.equal(visible().length, 0);
});

test('background tabs pause timers including notifications that arrive while hidden', () => {
    const { queue, advance, visible } = harness();
    queue.pauseAll('background');
    queue.show('Tersimpan');
    advance(30000);
    assert.equal(visible().length, 1);
    queue.resumeAll('background');
    advance(5000);
    assert.equal(visible().length, 0);
});

test('flash IDs prevent history replays; separate successful actions can have the same text', () => {
    const { queue, visible } = harness();
    queue.show('Tersimpan', { id: 'request-one' });
    queue.dismiss('request-one');
    assert.equal(queue.show('Tersimpan', { id: 'request-one' }), null);
    queue.show('Tersimpan', { id: 'request-two' });
    assert.equal(visible().length, 1);
    assert.equal(visible()[0].id, 'request-two');
    queue.clear();
});

test('manual close promotes queued items; error notifications stay until dismissed', () => {
    const { queue, advance, visible } = harness(1);
    const id = queue.show('Gagal menyiapkan file', { tone: 'error' });
    queue.show('Berikutnya');
    advance(60000);
    assert.equal(visible()[0].id, id);
    queue.dismiss(id);
    assert.equal(visible()[0].message, 'Berikutnya');
    advance(5000);
    assert.equal(visible().length, 0);
});

test('empty messages are ignored and clearing a session cancels active and pending timers', () => {
    const { queue, advance, visible, timers } = harness(1);
    assert.equal(queue.show('  '), null);
    assert.equal(queue.show(null), null);
    queue.show('Satu');
    queue.show('Dua');
    queue.clear();
    assert.equal(timers.size, 0);
    advance(60000);
    assert.equal(visible().length, 0);
});
