/*
 * قارئ الباركود والـ QR بالكاميرا.
 * 1) لو ملف html5-qrcode موجود يستخدمه.
 * 2) لو لا، يستخدم قارئ الباركود المدمج في المتصفح (BarcodeDetector) إذا كان مدعوماً.
 */
(function () {
    // ملف المكتبة بيعرّف الكلاس في أكثر من مكان حسب النسخة، فنبحث في كل الأماكن المحتملة
    function getLib() {
        if (typeof Html5Qrcode !== 'undefined') return Html5Qrcode;
        if (typeof __Html5QrcodeLibrary__ !== 'undefined' && __Html5QrcodeLibrary__ && __Html5QrcodeLibrary__.Html5Qrcode) {
            return __Html5QrcodeLibrary__.Html5Qrcode;
        }
        return null;
    }

    window.AssetScanner = {
        attach: function (opts) {
            var btn = opts.button;
            var msg = opts.message;
            var box = opts.reader;
            var onText = opts.onText;
            var label = btn.textContent;
            var stopFn = null;

            function setMsg(t) { if (msg) msg.textContent = t; }

            function stop() {
                if (stopFn) {
                    var f = stopFn;
                    stopFn = null;
                    f();
                }
                btn.textContent = label;
            }

            function done(text) {
                stop();
                setMsg('تم قراءة: ' + text);
                onText(text);
            }

            function startLibrary() {
                var Lib = getLib();
                var scanner = new Lib(box.id);
                Lib.getCameras().then(function (cams) {
                    if (!cams || !cams.length) { throw new Error('no-camera'); }
                    return scanner.start(cams[0].id, { fps: 10, qrbox: 220 }, function (text) {
                        scanner.stop().catch(function () {}).finally(function () { scanner.clear(); });
                        done(text);
                    }, function () {});
                }).then(function () {
                    stopFn = function () {
                        scanner.stop().catch(function () {}).finally(function () { scanner.clear(); });
                    };
                    btn.textContent = 'إيقاف الكاميرا';
                    setMsg('وجّه الكاميرا نحو الرمز');
                }).catch(function (e) {
                    setMsg(e && e.message === 'no-camera' ? 'ما لقيت كاميرا على الجهاز' : 'تعذر فتح الكاميرا');
                });
            }

            function startNative() {
                var detector = new BarcodeDetector({ formats: ['qr_code', 'code_128', 'code_39', 'ean_13'] });
                var video = document.createElement('video');
                video.setAttribute('playsinline', '');
                video.style.width = '100%';
                box.innerHTML = '';
                box.appendChild(video);

                navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
                    .catch(function () { return navigator.mediaDevices.getUserMedia({ video: true }); })
                    .then(function (stream) {
                        video.srcObject = stream;
                        return video.play().then(function () { return stream; });
                    })
                    .then(function (stream) {
                        var timer = setInterval(function () {
                            detector.detect(video).then(function (codes) {
                                if (codes.length) {
                                    var text = codes[0].rawValue;
                                    stopNative();
                                    done(text);
                                }
                            }).catch(function () {});
                        }, 400);

                        function stopNative() {
                            clearInterval(timer);
                            stream.getTracks().forEach(function (t) { t.stop(); });
                            box.innerHTML = '';
                        }

                        stopFn = stopNative;
                        btn.textContent = 'إيقاف الكاميرا';
                        setMsg('وجّه الكاميرا نحو الرمز');
                    })
                    .catch(function () {
                        box.innerHTML = '';
                        setMsg('تعذر فتح الكاميرا. افتح النظام من http://127.0.0.1:8080 واسمح للمتصفح بالكاميرا');
                    });
            }

            btn.addEventListener('click', function () {
                if (stopFn) { stop(); setMsg('تم إيقاف الكاميرا'); return; }
                setMsg('جارٍ تشغيل الكاميرا...');
                if (getLib()) {
                    startLibrary();
                } else if ('BarcodeDetector' in window && navigator.mediaDevices) {
                    startNative();
                } else {
                    setMsg('هذا المتصفح ما يدعم قراءة الكاميرا. استخدم قارئ USB أو اكتب الرمز يدوياً، أو ركّب ملف html5-qrcode.min.js في public/js');
                }
            });
        }
    };
})();
