// document.getElementById('upload-button').addEventListener('click', function() {
//     document.getElementById('file-input').click();
// });

// document.getElementById('file-input').addEventListener('change', function(event) {
//     const file = event.target.files[0];
//     if (file) {
//         const reader = new FileReader();
//         reader.onload = function(e) {
//             document.getElementById('profile-pic').src = e.target.result;
//         };
//         reader.readAsDataURL(file);
//     }
// });

document.getElementById('download-button').addEventListener('click', function() {
    const element = document.getElementById('report-card');
    html2pdf().from(element).save('bulletin-scolaire.pdf');
});

document.getElementById('print-section-button').addEventListener('click', function() {
    window.print();
});

