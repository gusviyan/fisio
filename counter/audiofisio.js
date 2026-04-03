function playAudio(no, prefix) {
    const audioContainer = document.getElementById("container");

    // reset audio
    audioContainer.innerHTML = "";

    // ================= PREFIX =================
    // FA → F A
    let prefixAudio = prefix.split("").join(" ");

    // ================= ANGKA KE SUARA =================
    function numberToSpeech(n) {
        const angka = [
            "", "satu", "dua", "tiga", "empat", 
            "lima", "enam", "tujuh", "delapan", "sembilan"
        ];

        if (n < 10) return angka[n];
        if (n === 10) return "sepuluh";
        if (n === 11) return "sebelas";

        if (n < 20) return angka[n - 10] + " belas";
        if (n < 100) {
            return angka[Math.floor(n / 10)] + " puluh " + angka[n % 10];
        }
        if (n < 200) {
            return "seratus " + numberToSpeech(n - 100);
        }
        if (n < 1000) {
            return angka[Math.floor(n / 100)] + " ratus " + numberToSpeech(n % 100);
        }

        return n;
    }

    let suaraNomor = numberToSpeech(no);

    // ================= TEXT FINAL =================
    let text = `Nomor antrian ${prefixAudio} ${suaraNomor}, silakan menuju ruang fisioterapi`;

    console.log(text);

    // ================= TEXT TO SPEECH =================
    let utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = "id-ID";
    utterance.rate = 0.9;
    utterance.pitch = 1;

    speechSynthesis.cancel(); // stop sebelumnya
    speechSynthesis.speak(utterance);
}