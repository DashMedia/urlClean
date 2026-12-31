urlClean
----------

Tidies web addresses so that they are valid in a link, and turns page IDs into links. Use it as an output modifier or as a snippet:

<a href="[[*myTv:urlClean]]">
<a href="[[urlClean? &url=`[[*myTv]]`]]">

eg:
http://example.com/a page?q=this and that&x=1 -> http://example.com/a%20page?q=this+and+that&amp;x=1
//example.com/a page -> //example.com/a%20page
/a page,here?a=1&b=2 -> /a%20page%2Chere?a=1&amp;b=2
tel:08 8900 0000 -> tel:08%208900%200000
mailto:jo@example.com?subject=Hi there&body=Hello -> mailto:jo@example.com?subject=Hi%20there&amp;body=Hello
2 -> the address of page 2

It does not add a missing http://

Links that have no host, such as tel:, mailto:, sms:, data: and javascript:, are left as they are, apart from the spaces, quotes, &, < and > that HTML needs written another way.

Links to pages
----------

A page's link uses the site's link_tag_scheme setting. To choose another scheme, name it: full, abs, http or https.

[[+id:urlClean=`full`]] -> http://your-site.com/alias-to-document
[[urlClean? &url=`[[+id]]` &options=`full`]] -> http://your-site.com/alias-to-document

As an output modifier, scheme=full and options=full do the same.

Needs MODX 2.8.10 or newer, or MODX 3, and PHP 7.4 or newer.

AUTHOR: Jason Carney, DashMedia.com.au
