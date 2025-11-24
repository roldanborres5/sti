// downloding chart
document.getElementById('download-chart').addEventListener('click', function() {
    const chart = document.querySelector('#chart svg');
    const svgData = new XMLSerializer().serializeToString(chart);
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    const img = new Image();
    img.setAttribute('src', 'data:image/svg+xml;base64,' + btoa(svgData));
    img.onload = function() {
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        const pngFile = canvas.toDataURL('image/png');
        const downloadLink = document.createElement('a');
        downloadLink.href = pngFile;
        downloadLink.download = 'chart.png';
        downloadLink.click();
    };
});

document.getElementById('download-pie').addEventListener('click', function() {
    const chart = document.querySelector('#piechart svg');
    const svgData = new XMLSerializer().serializeToString(chart);
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    const img = new Image();
    img.setAttribute('src', 'data:image/svg+xml;base64,' + btoa(svgData));
    img.onload = function() {
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        const pngFile = canvas.toDataURL('image/png');
        const downloadLink = document.createElement('a');
        downloadLink.href = pngFile;
        downloadLink.download = 'pie.png';
        downloadLink.click();
    };
});

// outpatients chart
document.getElementById('download-chart1').addEventListener('click', function() {
    const chart = document.querySelector('#chart1 svg');  // Changed to chart1
    const svgData = new XMLSerializer().serializeToString(chart);
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    const img = new Image();
    img.setAttribute('src', 'data:image/svg+xml;base64,' + btoa(svgData));
    img.onload = function() {
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        const pngFile = canvas.toDataURL('image/png');
        const downloadLink = document.createElement('a');
        downloadLink.href = pngFile;
        downloadLink.download = 'outpatientchart.png';
        downloadLink.click();
    };
});