<?php
setup_cdn('work/ganymede/');
if (getPageParameterAt(2))
	variable('skip-container-for-this-page', true);
