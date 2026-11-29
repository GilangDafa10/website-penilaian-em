// Timers start only when a toast becomes visible, including after queue promotion.
export function createToastQueue({
    limit = 3,
    now = Date.now,
    schedule = setTimeout,
    cancel = clearTimeout,
} = {}) {
    const listeners = new Set(), seen = new Set(), holds = new Set();
    let visible = [], pending = [], sequence = 0;
    const snapshot = () => visible.map(({ id, message, tone }) => ({ id, message, tone }));
    const publish = () => listeners.forEach(listener => listener(snapshot()));
    function stop(item) {
        if (item.timer === null) return;
        cancel(item.timer);
        item.remaining = Math.max(0, item.remaining - (now() - item.started));
        item.timer = null;
    }
    function start(item) {
        if (item.remaining === null || item.timer !== null || holds.size || item.pauses.size) return;
        item.started = now();
        item.timer = schedule(() => dismiss(item.id), item.remaining);
    }
    function promote() {
        while (visible.length < limit && pending.length) {
            const item = pending.shift();
            visible.push(item);
            start(item);
        }
    }
    function dismiss(id) {
        const item = visible.find(item => item.id === id);
        if (item) stop(item);
        visible = visible.filter(item => item.id !== id);
        pending = pending.filter(item => item.id !== id);
        promote();
        publish();
    }
    function show(message, { id, tone = 'success', duration = tone === 'error' ? 0 : 5000 } = {}) {
        if (typeof message !== 'string' || !message.trim()) return null;
        id = String(id || 'local-' + now() + '-' + ++sequence);
        if (seen.has(id)) return null;
        seen.add(id);
        pending.push({
            id, message: message.trim(), tone: tone === 'error' ? 'error' : 'success',
            remaining: Number.isFinite(duration) && duration > 0 ? duration : null,
            timer: null, started: 0, pauses: new Set(),
        });
        promote();
        publish();
        return id;
    }
    return {
        show, dismiss,
        subscribe(listener) { listeners.add(listener); listener(snapshot()); return () => listeners.delete(listener); },
        pause(id, reason) {
            const item = visible.find(item => item.id === id);
            if (item) { item.pauses.add(reason); stop(item); }
        },
        resume(id, reason) {
            const item = visible.find(item => item.id === id);
            if (item) { item.pauses.delete(reason); start(item); }
        },
        pauseAll(reason) { holds.add(reason); visible.forEach(stop); },
        resumeAll(reason) { holds.delete(reason); visible.forEach(start); },
        clear() {
            visible.forEach(stop);
            visible = [];
            pending = [];
            publish();
        },
    };
}

export const toastQueue = createToastQueue();
export const toast = {
    success: message => toastQueue.show(message),
    error: message => toastQueue.show(message, { tone: 'error' }),
};
