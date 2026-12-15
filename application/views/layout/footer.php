<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
</main>

<footer class="mx-auto max-w-7xl px-4 pb-8 pt-2 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
	KPI Saung Injuk &middot; Rumah Makan Saung Injuk, Bojongsari, Cijeruk
</footer>

<script>
	(function () {
		var tombol = document.getElementById('menu-toggle');
		var menu = document.getElementById('main-menu');
		if (!tombol || !menu) return;
		tombol.addEventListener('click', function () {
			var terbuka = menu.classList.toggle('hidden') === false;
			tombol.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
		});
	})();
</script>
</body>
</html>
