@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="center-align">Votos por Municipio</h4>

        <div class="card">
            <div class="card-content"
                style="text-align: center; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                <svg id="mapa" viewBox="300 -100 1800 1800" style="max-width: 100%; border: 1px solid #ccc;">


                    <polygon id="Juticalpa" data-id="1"
                        points="795,925,826,928,843,955,860,955,876,965,883,986,910,992,937,986,961,982,988,972,1008,952,1031,945,1052,949,1072,959,1085,932,1092,912,1106,888,1136,864,1149,844,1170,821,1139,817,1112,821,1092,804,1082,777,1072,757,1072,736,1082,723,1106,713,1133,703,1153,696,1166,679,1186,683,1197,662,1180,652,1156,642,1116,652,1089,672,1042,672,988,666,947,656,900,642,873,656,860,679,839,696,819,706,795,706,772,699,758,672,735,686,728,710,738,740,762,750,779,773,799,797,806,821,806,844,802,871,806,891"
                        fill="#ff9999" stroke="#000" stroke-width="8" data-name="Juticalpa"></polygon>

                    <polygon id="Campanento" data-id="2"
                        points="701,888,728,901,752,908,769,922,792,925,806,905,806,878,795,858,806,831,799,800,782,777,762,784,738,787,715,790,684,797,671,814,661,831,681,848,681,878"
                        fill="#99ff99" stroke="#000" stroke-width="8" data-name="Campanento"></polygon>

                    <polygon id="Catacamas" data-id="3"
                        points="1186,868,1190,841,1197,821,1183,821,1190,797,1197,773,1197,750,1207,726,1224,706,1227,672,1230,625,1227,582,1213,551,1217,528,1220,494,1220,457,1247,454,1274,440,1298,454,1315,464,1335,447,1369,427,1389,440,1422,457,1463,477,1490,487,1503,508,1517,531,1537,545,1551,565,1574,575,1598,558,1621,558,1655,555,1675,568,1699,578,1712,595,1726,571,1743,568,1763,585,1756,609,1743,632,1733,652,1756,672,1783,699,1807,723,1824,740,1817,763,1807,784,1786,790,1766,777,1739,780,1746,804,1749,824,1736,848,1719,874,1706,905,1699,928,1712,949,1726,965,1739,979,1719,1002,1695,1006,1675,1006,1652,1009,1621,1006,1594,1029,1584,1053,1574,1076,1574,1097,1544,1107,1524,1120,1500,1134,1483,1154,1460,1127,1463,1100,1446,1076,1426,1060,1395,1063,1365,1060,1348,1046,1345,1063,1325,1076,1304,1060,1284,1070,1274,1087,1254,1100,1237,1073,1251,1050,1278,1039,1291,1023,1291,986,1294,952,1267,915,1230,905,1207,891"
                        fill="#6c6cc8ff" stroke="#000" stroke-width="8" data-name="Catacamas"></polygon>

                    <polygon id="Concordia" data-id="4"
                        points="674,797,701,790,725,784,748,787,765,773,738,736,758,747,728,716,728,693,704,672,684,669,661,672,651,693,644,710,644,733,624,743,637,760,661,777"
                        fill="#ffcc99" stroke="#000" stroke-width="8" data-name="Concordia"></polygon>

                    <polygon id="Dulce_nombre_de_culmi" data-id="5"
                        points="1379,430,1412,454,1449,477,1476,481,1497,491,1520,528,1551,561,1567,571,1588,571,1628,561,1652,555,1679,565,1699,571,1712,602,1722,582,1739,571,1760,582,1756,602,1749,619,1746,649,1749,666,1780,696,1803,710,1824,710,1834,693,1840,659,1840,615,1840,571,1840,524,1840,470,1840,433,1817,396,1776,349,1679,319,1584,198,1520,171,1527,258,1507,289,1463,316,1426,339,1429,393"
                        fill="#cc99ff" stroke="#000" stroke-width="8" data-name="Dulce Nombre del Culmi"></polygon>

                    <polygon id="El_Rosario" data-id="6"
                        points="647,565,657,588,671,598,691,602,718,609,738,595,748,578,755,558,758,545,731,534,721,514,701,504,698,528,694,548,674,561"
                        fill="#99ffcc" stroke="#000" stroke-width="8" data-name="El Rosario"></polygon>

                    <polygon id="Esquipulas_del_norte" data-id="7"
                        points="735,336,728,316,731,285,738,252,762,245,795,221,819,221,839,205,863,194,883,208,903,225,903,248,873,255,860,282,846,312,839,336,822,349,782,380,758,383,748,359"
                        fill="#ff99cc" stroke="#000" stroke-width="8" data-name="Esquipulas del Norte"></polygon>

                    <polygon id="Gualaco" data-id="8"
                        points="951,494,978,504,998,514,1021,524,1045,528,1085,528,1116,521,1146,541,1170,528,1197,538,1213,545,1217,504,1213,467,1227,450,1251,447,1278,440,1281,410,1264,383,1234,380,1220,363,1224,339,1217,312,1210,272,1207,245,1284,191,1325,211,1328,161,1298,120,1267,110,1247,127,1247,151,1220,157,1203,178,1186,188,1166,201,1149,215,1116,205,1095,211,1075,221,1015,198,984,228,951,235,974,272,964,302,971,326,988,349,991,376,994,393,994,427,1004,440,984,450,981,477"
                        fill="#99ccb7ff" stroke="#000" stroke-width="8" data-name="Gualaco"></polygon>

                    <polygon id="Guarizama" data-id="9"
                        points="934,568,944,582,961,595,984,605,1008,602,1001,578,1008,555,1015,531,988,514,961,511,961,534,947,551"
                        fill="#ff9999" stroke="#000" stroke-width="8" data-name="Guarizama"></polygon>

                    <polygon id="Guata" data-id="10"
                        points="880,427,880,457,883,477,913,494,954,494,981,470,1004,440,994,410,998,366,978,343,964,319,974,279,957,258,951,238,934,248,910,252,883,258,866,272,856,295,839,326,836,346,863,336,890,326,883,346,863,363,849,376,863,403,856,427"
                        fill="#ec99ffff" stroke="#000" stroke-width="8" data-name=Guata></polygon>

                        
                    <polygon id="Guayape" data-id="11"
                        points="819,512,822,535,843,509,870,495,880,472,883,431,856,418,849,374,873,350,890,333,846,350,819,371,795,384,775,391,755,394,775,421,789,442,795,479,802,495"
                        fill="#99ffb3ff" stroke="#000" stroke-width="8" data-name="Guayape"></polygon>

                    <polygon id="Jano" data-id="12"
                        points="613,744,640,740,654,680,674,656,684,616,661,589,634,575,610,575,586,555,560,552,560,589,570,622,570,652,580,683,593,706"
                        fill="#a099ffff" stroke="#000" stroke-width="8" data-name="Jano"></polygon>

                    <polygon id="La_Union" data-id="13"
                        points="698,499,715,522,738,539,765,543,799,532,809,509,799,475,782,448,775,425,765,401,758,378,742,344,735,320,742,290,701,300,684,341,664,357,644,388,640,418,654,452,674,485"
                        fill="#ff9999ff" stroke="#000" stroke-width="8" data-name="La Union"></polygon>

                    <polygon id="Mangulile" data-id="14"
                        points="529,519,563,509,586,506,607,502,634,489,661,482,647,445,637,418,640,394,661,374,681,341,688,314,704,297,671,293,651,280,624,283,610,300,593,314,597,351,597,374,597,391,586,411,583,438,563,442,549,458,516,465,506,482"
                        fill="#ffcc99" stroke="#000" stroke-width="8" data-name="Mangulile"></polygon>

                    <polygon id="Manto" data-id="15"
                        points="829,603,849,607,866,620,883,627,913,637,940,650,978,660,998,664,1008,637,1008,607,988,607,951,593,934,570,944,549,957,522,944,495,920,499,893,479,853,492,856,519,829,509,829,529,829,549,809,566,812,586"
                        fill="#99ffa3ff" stroke="#000" stroke-width="8" data-name="Manto"></polygon>

                    <polygon id="Salama" data-id="16"
                        points="657,674,674,664,688,674,715,681,735,681,755,671,775,664,789,644,802,607,809,583,822,556,812,529,792,536,758,539,755,573,748,590,742,607,715,610,684,600,684,633"
                        fill="#99e6ffff" stroke="#000" stroke-width="8" data-name="Salama"></polygon>

                    <polygon id="San_Esteban" data-id="17"
                        points="1217,351,1230,334,1207,310,1207,283,1207,246,1234,226,1257,209,1281,196,1304,206,1331,213,1331,189,1328,166,1311,142,1284,112,1304,95,1321,71,1338,75,1362,68,1389,78,1422,98,1446,112,1480,145,1503,162,1527,172,1530,267,1500,293,1466,327,1429,347,1429,398,1375,425,1345,435,1321,445,1298,458,1284,425,1278,391,1254,388,1234,368"
                        fill="#ffcc99" stroke="#000" stroke-width="8" data-name="San Esteban"></polygon>

                    <polygon id="San_Francisco_de_Becerra" data-id="18"
                        points="1058,745,1079,731,1095,718,1116,711,1156,697,1173,671,1186,701,1193,724,1193,748,1197,785,1180,819,1149,819,1126,822,1102,815,1089,795,1075,768"
                        fill="#99b1ffff" stroke="#000" stroke-width="8" data-name="San Francisco de Becerra"></polygon>

                    <polygon id="San_Francisco_de_Paz" data-id="19"
                        points="1004,657,1028,664,1052,671,1072,671,1089,660,1109,650,1136,644,1160,627,1183,617,1166,573,1146,546,1122,526,1085,529,1025,526,1011,546,1015,576,1001,590,1021,607,1011,627"
                        fill="#10bae9ff" stroke="#000" stroke-width="8" data-name="San Francisco de Paz"></polygon>

                    <polygon id="Santa_Maria_del_Real" data-id="20"
                        points="1180,687,1197,677,1197,657,1166,640,1186,623,1170,580,1149,536,1173,536,1197,546,1217,559,1224,583,1227,627,1230,657,1217,671,1224,691,1213,711,1200,731,1190,704"
                        fill="#acff99ff" stroke="#000" stroke-width="8" data-name="Santa Maria del Real"></polygon>

                    <polygon id="Silca" data-id="21"
                        points="762,671,779,704,789,718,816,711,839,697,860,694,863,664,883,633,860,627,839,607,812,596,806,623,792,647,785,681"
                        fill="#6c6ec7ff" stroke="#000" stroke-width="8" data-name="Silca"></polygon>

                    <polygon id="Yocon" data-id="22"
                        points="529,506,549,522,580,543,597,556,617,566,637,566,664,556,688,539,698,506,667,479,637,485,624,506,586,495,566,502"
                        fill="#ba7b60ff" stroke="#000" stroke-width="8" data-name="Yocon"></polygon>

                    <polygon id="Patuca" data-id="23"
                        points="1072,967,1089,943,1095,910,1112,883,1136,869,1156,849,1173,819,1193,822,1183,846,1166,866,1180,886,1213,899,1227,913,1257,923,1284,947,1294,967,1281,987,1284,1017,1271,1041,1251,1051,1240,1068,1220,1064,1197,1054,1186,1021,1166,994,1136,994,1143,1011,1119,1007,1092,1000"
                        fill="#ffcc99" stroke="#000" stroke-width="8" data-name="Patuca"></polygon>
                </svg>

                <div class="tooltip" id="tooltip"></div>
            </div>
        </div>
</div>

<!-- Modal de votos -->
<div id="modal-votos" class="modal">
    <div class="modal-content">
        <h5 id="modal-municipio-nombre">Votos por Candidato</h5>
        <table class="highlight" id="tabla-votos">
            <thead>
                <tr>
                    <th>Candidato</th>
                    <th>Votos</th>
                </tr>
            </thead>
            <tbody>
                <!-- Se llena dinámicamente -->
            </tbody>
        </table>
    </div>
    <div class="modal-footer">
        <button id="btnExportarExcel" class="btn green waves-effect waves-light">
            📊 Exportar a Excel
        </button>
        <a href="#!" class="modal-close btn red">Cerrar</a>
    </div>
</div>

<style>
.tooltip {
    position: absolute;
    background: rgba(0,0,0,0.75);
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
    display: none;
    pointer-events: none;
    font-size: 13px;
    white-space: pre-line;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tooltip = document.getElementById('tooltip');
    const votosMunicipios = @json($municipiosVotos); // {idMunicipio: {candidato: votos,...}, ...}
    const modal = document.getElementById('modal-votos');
    const tablaBody = document.querySelector('#tabla-votos tbody');
    const modalTitulo = document.getElementById('modal-municipio-nombre');
    const btnExportar = document.getElementById('btnExportarExcel');

    let municipioActual = ""; // guardará el nombre del municipio activo

    // Inicializar modal de Materialize
    M.Modal.init(modal);

    document.querySelectorAll('svg polygon').forEach(poly => {
        const municipioId = poly.dataset.id;
        const municipioNombre = poly.dataset.name;

        // Tooltip solo con el nombre
        poly.addEventListener('mouseover', e => {
            tooltip.style.display = 'block';
            tooltip.textContent = municipioNombre;
            poly.setAttribute('fill-opacity', '0.7');
        });

        poly.addEventListener('mousemove', e => {
            tooltip.style.top = (e.pageY + 10) + 'px';
            tooltip.style.left = (e.pageX + 10) + 'px';
        });

        poly.addEventListener('mouseout', e => {
            tooltip.style.display = 'none';
            poly.setAttribute('fill-opacity', '1');
        });

        // Click para mostrar modal con tabla de votos
        poly.addEventListener('click', e => {
            const votos = votosMunicipios[municipioId] || {};
            tablaBody.innerHTML = '';

            // Ordenar votos descendente y llenar tabla
            Object.entries(votos)
                .sort((a,b) => b[1]-a[1])
                .forEach(([candidato, cantidad]) => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${candidato}</td><td>${cantidad}</td>`;
                    tablaBody.appendChild(tr);
                });

            municipioActual = municipioNombre;
            modalTitulo.textContent = `Votos en ${municipioNombre}`;
            const instance = M.Modal.getInstance(modal);
            instance.open();
        });
    });

    // Exportar tabla a Excel
    btnExportar.addEventListener('click', function() {
        const tablaClon = document.getElementById('tabla-votos').cloneNode(true);

        // Convertir la tabla a HTML
        const html = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                  xmlns:x="urn:schemas-microsoft-com:office:excel"
                  xmlns="http://www.w3.org/TR/REC-html40">
            <head><meta charset="UTF-8"></head>
            <body>
                <h3>Resultados - ${municipioActual}</h3>
                ${tablaClon.outerHTML}
            </body>
            </html>
        `;

        // Crear archivo Excel
        const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
        const url = URL.createObjectURL(blob);

        // Descargar el archivo
        const a = document.createElement('a');
        a.href = url;
        a.download = `votos_${municipioActual.replace(/\s+/g, '_')}.xls`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });
});
</script>
@endsection
