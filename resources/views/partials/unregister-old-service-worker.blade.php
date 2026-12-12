<script>
    const cleanupTasks = [];

    if ('serviceWorker' in navigator) {
        cleanupTasks.push(
            navigator.serviceWorker.getRegistrations().then((registrations) => {
                const oldRegistrations = registrations.filter((registration) =>
                    [registration.active, registration.waiting, registration.installing]
                        .some((worker) => worker && new URL(worker.scriptURL).pathname === '/sw.js')
                );

                return Promise.all(oldRegistrations.map((registration) => registration.unregister()));
            })
        );
    }

    if ('caches' in window) {
        cleanupTasks.push(
            caches.keys().then((cacheNames) => Promise.all(
                cacheNames
                    .filter((cacheName) => cacheName.startsWith('offline-cache-'))
                    .map((cacheName) => caches.delete(cacheName))
            ))
        );
    }

    Promise.all(cleanupTasks).catch((error) => {
        console.error('[MecxiHub] No se pudieron limpiar los recursos PWA anteriores.', error);
    });
</script>
