<?php
setup_cdn('work/ganymede/');
if (getPageParameterAt(3))
	variable('skip-container-for-this-page', true);
