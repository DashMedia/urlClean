# urlClean

Tidies web addresses so that they are valid in a link, and turns page IDs into links. Use it as an output modifier or as a snippet:

```
<a href="[[*myTv:urlClean]]">
<a href="[[urlClean? &url=`[[*myTv]]`]]">
```

| It is given | It returns |
| --- | --- |
| `http://example.com/a page?q=this and that&x=1` | `http://example.com/a%20page?q=this+and+that&amp;x=1` |
| `//example.com/a page` | `//example.com/a%20page` |
| `/a page,here?a=1&b=2` | `/a%20page%2Chere?a=1&amp;b=2` |
| `http://example.com:8080/x` | `http://example.com:8080/x` |
| `youtube.com/watch` | `youtube.com/watch` (it does not add a missing `http://`) |
| `tel:08 8900 0000` | `tel:08%208900%200000` |
| `mailto:jo@example.com?subject=Hi there&body=Hello` | `mailto:jo@example.com?subject=Hi%20there&amp;body=Hello` |
| `2` | the address of page 2 |

Links that have no host, such as `tel:`, `mailto:`, `sms:`, `data:` and `javascript:`, are left as they are, apart from the spaces, quotes, `&`, `<` and `>` that HTML needs written another way.

## Links to pages

A page's link uses the site's `link_tag_scheme` setting. To choose another scheme, name it: `full`, `abs`, `http` or `https`.

```
[[+id:urlClean=`full`]]
[[urlClean? &url=`[[+id]]` &options=`full`]]
```

Both give `http://your-site.com/alias-to-document`. As an output modifier, `scheme=full` and `options=full` do the same.

Needs MODX 2.8.10 or newer, or MODX 3, and PHP 7.4 or newer.

## Building a package

GitHub Actions builds the package and tests it on MODX 2.8 and 3, on every pull request and every push to `master`. Download `package` from the run's page and unzip it to get the `.transport.zip`. To install it, upload that file in the MODX manager under Extras > Installer.

To build one by hand, with any MODX 2.8 site:

```
php _build/build.php /path/to/modx
```

The version number is in `_build/build.config.php`.

AUTHOR: Jason Carney, DashMedia.com.au
