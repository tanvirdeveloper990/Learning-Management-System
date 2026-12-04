<script>
    // batch করে ইমেইল পাঠানো — process URL কে বারবার ডাকে যতক্ষণ না সব শেষ হয়
    let ceStop = false;

    async function startProcessing(processUrl, total, showUrl) {
        ceStop = false;
        const g = (id) => document.getElementById(id);
        const modal = bootstrap.Modal.getOrCreateInstance(g('ceProgressModal'));

        g('ceProgTotal').textContent = total;
        g('ceProgView').href = showUrl;
        g('ceProgView').classList.add('d-none');
        g('ceProgClose').classList.add('d-none');
        g('ceProgPause').classList.remove('d-none');
        g('ceProgError').classList.add('d-none');
        g('ceProgIcon').innerHTML = '<i class="fa fa-paper-plane fa-beat-fade"></i>';
        g('ceProgTitle').textContent = 'ইমেইল পাঠানো হচ্ছে...';
        g('ceProgSub').textContent = 'পাঠানো শেষ না হওয়া পর্যন্ত পেজটা বন্ধ করবেন না।';
        modal.show();

        const leaveGuard = (e) => { e.preventDefault(); e.returnValue = ''; };
        window.addEventListener('beforeunload', leaveGuard);

        let networkErrors = 0;
        let data = null;

        while (!ceStop) {
            try {
                const res = await fetch(processUrl, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                data = await res.json();
                networkErrors = 0;
            } catch (e) {
                if (++networkErrors >= 3) break;
                await new Promise(r => setTimeout(r, 2000));
                continue;
            }

            g('ceProgBar').style.width = data.percent + '%';
            g('ceProgPct').textContent = data.percent;
            g('ceProgSent').textContent = data.sent;
            g('ceProgFailed').textContent = data.failed;
            if (data.last_error) {
                g('ceProgError').classList.remove('d-none');
                g('ceProgError').innerHTML = '<b>শেষ error:</b> ' + data.last_error.replace(/</g, '&lt;');
            }

            if (data.done) break;
        }

        window.removeEventListener('beforeunload', leaveGuard);
        g('ceProgPause').classList.add('d-none');
        g('ceProgView').classList.remove('d-none');
        g('ceProgClose').classList.remove('d-none');

        if (data && data.done) {
            const allFailed = data.sent === 0 && data.failed > 0;
            g('ceProgIcon').innerHTML = allFailed
                ? '<i class="fa fa-circle-xmark" style="color:#dc2626"></i>'
                : '<i class="fa fa-circle-check" style="color:#16a34a"></i>';
            g('ceProgTitle').textContent = allFailed ? 'ইমেইল পাঠানো যায়নি' : 'পাঠানো শেষ!';
            g('ceProgSub').textContent = `${data.sent} জনের কাছে গেছে` + (data.failed ? `, ${data.failed} জনের কাছে যায়নি।` : '।')
                + (allFailed ? ' SMTP সেটিং ঠিক আছে কিনা দেখুন।' : '');
        } else {
            g('ceProgIcon').innerHTML = '<i class="fa fa-circle-pause" style="color:#d97706"></i>';
            g('ceProgTitle').textContent = ceStop ? 'থামানো হয়েছে' : 'সংযোগে সমস্যা হয়েছে';
            g('ceProgSub').textContent = 'বাকিগুলো পরে "Continue" দিয়ে পাঠাতে পারবেন।';
        }
    }
</script>
