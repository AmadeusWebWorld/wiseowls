<?php
setup_cdn();
if (getPageParameterAt())
	variable('skip-container-for-this-page', true);
