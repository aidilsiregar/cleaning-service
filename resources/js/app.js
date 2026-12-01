import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';

import 'bootstrap-icons/font/bootstrap-icons.css';

import AOS from 'aos';
import 'aos/dist/aos.css';

import Swal from 'sweetalert2';

window.Swal = Swal;

AOS.init({
    duration: 800,
    once: true,
});