# How to write templates when CSP nonce is enabled

## What is CSP nonce?

MDN describes the `nonce` attribute as follows:

> The `nonce` global attribute is a content attribute defining a cryptographic nonce ("number used once") which can be used by Content Security Policy to determine whether or not a given fetch will be allowed to proceed for a given element.

Source: [nonce - HTML | MDN](https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Global_attributes/nonce)

The server generates a single-use value on every request, and inline scripts run only if their nonce matches that value.  
Even if an attacker manages to inject a script through XSS (cross-site scripting), they cannot know the nonce value, so the injected script is blocked.

## How to write templates

To enable CSP nonce, set the following in `config.php`:

```php
// Use a CSP nonce to restrict the execution of inline JavaScript.
// (1: Enabled, 0: Disabled)
define("USE_CSP_NONCE", "1");
```

When it is enabled, you need to write your templates as described below.

### Inline scripts
Add the `nonce` attribute to the `<script>` tag.

```php
<script nonce="{{$csp_nonce}}">
	console.log("This will run");
</script>
```

- Inline scripts without a `nonce` are blocked.
- The nonce value changes on every request. You cannot use a fixed string.

### External script files
Files on your own site can be loaded as they are.

```php
<script src="{{$skindir}}js/example.js"></script>
```

To load a file from an external site, add `https://domain-name` to the allow list in `config.php`.

```php
// Allow list
// Separate multiple entries with commas.
$csp_allow_hosts = [
	'https://www.googletagmanager.com', // Google Analytics (gtag.js)
	'https://cdn.jsdelivr.net', // Example of a CDN
];
```

### Google Analytics
Add `https://www.googletagmanager.com` to the allow list in `config.php`.  
Inline `<script>` tags need a `nonce`.

```php
<script async src="https://www.googletagmanager.com/gtag/js?id=MEASUREMENT_ID"></script>
<script nonce="{{$csp_nonce}}">
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());
	gtag('config', 'MEASUREMENT_ID');
</script>
```

### Event handler attributes
Attributes such as `onclick` do not run even if you add a `nonce`. Rewrite them with `addEventListener`.

Before:

```html
<button type="button" id="example_button" onclick="hello()">Button</button>
```

After:

```php
<button type="button" id="example_button">Button</button>
<script nonce="{{$csp_nonce}}">
	document.getElementById("example_button")?.addEventListener("click", () => {
		alert("Hello");
	});
</script>
```

Links such as `href="javascript:..."` are also blocked.

### `onload` used for loading CSS
The following way of loading CSS is also blocked, because `onload` is an event handler attribute.  
As a result, the CSS is not applied, which breaks the layout and hides icons.

```html
<link rel="preload" as="style" href="template/basic/icomoon/style.css" onload="this.rel='stylesheet'">
```

Rewrite it as a normal stylesheet link.

```html
<link rel="stylesheet" href="template/basic/icomoon/style.css">
```

### Changing the base URL with the `<base>` tag
`base-uri` is a CSP directive separate from nonce. However, when CSP nonce is enabled, Petit Note also specifies `base-uri 'none'`, so a `<base>` tag with an `href` can no longer be used.  
A `<base>` tag changes the base URL for all relative URLs on the page (such as `lib/jquery.min.js`). If malicious HTML is injected, scripts and other resources could be loaded from another site.

Blocked examples:

```html
<base href="https://example.com/">
<base href="/sub/">
```

A `<base target="_blank">` without `href` can still be used. If you only use it to open all links in a new tab, it works as it is.

```html
<base target="_blank">
```

If you were using `<base>` with an `href`, remove it and rewrite each URL as an absolute URL or a URL relative to the page.

### Loading plugins with `<object>`, `<embed>` and `<applet>`
`object-src` is a CSP directive separate from nonce. However, when CSP nonce is enabled, Petit Note also specifies `object-src 'none'`, so plugin content can no longer be loaded with `<object>`, `<embed>` or `<applet>`.  
This prevents abuse of mechanisms that run browser plugins, such as Flash and Java applets.

Blocked examples:

```html
<object data="example.swf" type="application/x-shockwave-flash"></object>
<embed src="example.swf" type="application/x-shockwave-flash">
<applet code="Example.class" width="300" height="200"></applet>
```

If you embed a PDF with the browser's built-in viewer using `<object>` or `<embed>`, it may also be affected.  
In that case, use a normal link or rewrite it with `<iframe>`.

```html
<a href="example.pdf">Open the PDF</a>
```

### Paint tool screens
CSP nonce is not applied to the paint tool screens, so none of these rewrites are needed there.
