<style>
    .side a .count { float: left; background: #e02424; color: #fff; border-radius: 20px; min-width: 26px; padding: 0 7px; text-align: center; font-size: .78rem; font-weight: 700; }
    .side a .count[hidden] { display: none; }
    #sound-btn { position: fixed; bottom: 16px; left: 16px; z-index: 50; }
</style>
<button type="button" id="sound-btn" class="btn" hidden>🔔 فعّل صوت الإشعارات</button>

<script>
(() => {
    const pollUrl = @json(route('admin.notifications.poll', [], false));
    const listUrl = @json(route('admin.notifications.index'));
    const tabs = {
        orders: @json(route('admin.orders.index')),
        reviews: @json(route('admin.reviews.index')),
        messages: @json(route('admin.messages.index')),
        all: listUrl,
    };
    const side = document.querySelector('.side');
    const title = document.title;

    // تاب الإشعارات
    const link = document.createElement('a');
    link.href = listUrl;
    link.textContent = 'الإشعارات';
    if (location.href.startsWith(listUrl)) link.className = 'on';
    side.querySelector('a').after(link);

    const badges = {};
    for (const [key, url] of Object.entries(tabs)) {
        const tab = [...side.querySelectorAll('a')].find(a => a.href === url);
        if (!tab) continue;
        badges[key] = document.createElement('span');
        badges[key].className = 'count';
        badges[key].hidden = true;
        tab.append(badges[key]);
    }

    // الصوت: المتصفح بيمنعه قبل أول ضغطة في الصفحة
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    const audio = new AudioCtx();
    const button = document.getElementById('sound-btn');
    let pending = false;

const sound = new Audio("{{ asset('store/sounds/notify.mp3') }}");

function ding() {
    sound.currentTime = 0;
    sound.play().catch(() => {});
}

    async function unlock() {
        if (audio.state !== 'running') await audio.resume();
        button.hidden = true;
        if (pending) { pending = false; ding(); }
    }
    document.addEventListener('click', unlock);
    document.addEventListener('keydown', unlock);
    button.hidden = audio.state === 'running';

    async function poll() {
        try {
            const response = await fetch(pollUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();

            for (const [key, badge] of Object.entries(badges)) {
                badge.hidden = !data[key];
                badge.textContent = '+' + data[key];
            }
            document.title = data.all ? `(${data.all}) ${title}` : title;

            const last = localStorage.getItem('lastNotification');
            localStorage.setItem('lastNotification', data.latest);
            if (last !== null && data.latest > Number(last)) {
                if (audio.state === 'running') ding();
                else { pending = true; button.hidden = false; }
            }
        } catch (e) {
            // النت فصل: نحاول المرة الجاية
        }
    }

    poll();
    setInterval(poll, 10000);
})();
</script>
