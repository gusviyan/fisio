function playAudio(no, prefix, id) {

    function numberToSpeech(n) {
        const angka = ["","satu","dua","tiga","empat","lima","enam","tujuh","delapan","sembilan"];

        if (n < 10) return angka[n];
        if (n === 10) return "sepuluh";
        if (n === 11) return "sebelas";
        if (n < 20) return angka[n-10] + " belas";
        if (n < 100) return angka[Math.floor(n/10)] + " puluh " + angka[n%10];
        if (n < 200) return "seratus " + numberToSpeech(n-100);
        if (n < 1000) return angka[Math.floor(n/100)] + " ratus " + numberToSpeech(n%100);

        return n;
    }

    let text = `Nomor antrian ${prefix.split("").join(" ")} ${numberToSpeech(no)}, silakan menuju ruang fisioterapi`;

    let utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = "id-ID";
    utterance.rate = 0.9;

    utterance.onend = function () {

        // update DB
        fetch(`aksi_panggil.php?act=clear&id=${id}`);

        // hapus dari sidebar tanpa refresh
        let row = document.querySelector(`tr[data-id="${id}"]`);
        if(row){
            row.style.opacity = "0";
            setTimeout(()=> row.remove(), 300);
        }
    };

    speechSynthesis.cancel();
    speechSynthesis.speak(utterance);
}