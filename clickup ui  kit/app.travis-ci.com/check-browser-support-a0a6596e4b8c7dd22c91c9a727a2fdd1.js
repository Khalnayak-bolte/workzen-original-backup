/*!
 * Browser Support Check
 * Uses UAParser.js v1.0.40 to detect unsupported browsers
 * Redirects Internet Explorer < 11 to unsupported browser page
 */
function isUnsupportedBrowser(){if("undefined"==typeof UAParser)return!1
var e=(new UAParser).getBrowser()
return"IE"===e.name&&parseInt(e.version)<11}(function(){var e=document.createElement("script")
e.src="ua-parser.min-c555243f61939a5a9061ead8df5ec6e7.js",e.onload=function(){isUnsupportedBrowser()&&(window.location.href="/unsupported-browser.html")},e.onerror=function(){console.warn("UAParser library failed to load, browser check disabled")},document.head.appendChild(e)})()

//# sourceMappingURL=check-browser-support-a0a6596e4b8c7dd22c91c9a727a2fdd1.map