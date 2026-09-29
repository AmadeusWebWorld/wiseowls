<?php
variables([
	VARLinkToSectionHome => true,
]);

function site_before_render() {
	if (!sectionIs('do'))
		autosetPageMenu([VARDontOverwriteLogo => true]);
}

if (nodeIs(SITEHOME))
	setHtmlVariable(VARWelcomeMessage, getSnippet('welcome'));
