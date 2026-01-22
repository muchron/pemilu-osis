import './bootstrap';
import Chart from 'chart.js/auto';
import ChartDataLabels from 'chartjs-plugin-datalabels';
import Swal from 'sweetalert2';

Chart.register(ChartDataLabels);
window.Chart = Chart;
window.Swal = Swal;