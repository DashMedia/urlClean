<?php
/* The tags to try and what each must give. "was" is what the last published version gave, where that differed. */
return array(
    'prepare' => function ($modx, $site) {
        $target = $modx->newObject('modResource');
        $target->fromArray(array('pagetitle' => 'Target', 'alias' => 'target', 'uri' => 'target', 'uri_override' => 1, 'published' => 1, 'template' => 0, 'content' => 'Target'));
        $target->save();
        $id = $target->get('id');
        $page = $modx->newObject('modResource');
        $page->fromArray(array('pagetitle' => 'Links', 'alias' => 'links', 'published' => 1, 'template' => 0, 'introtext' => 'http://example.com:8080/a b', 'content' =>
            '<a href="[[*introtext:urlClean]]">1</a> <a href="[[urlClean? &url=`tel:+61889470000`]]">2</a> '
            . '<a href="[[!urlClean? &url=`//example.com/x`]]">3</a> <a href="[[urlClean? &url=`' . $id . '`]]">4</a>'));
        $page->save();
        return array('target' => $id, 'page' => $page->get('id'));
    },

    'pages' => function ($ids) {
        return array(
            'four calls in one page' => array(
                'id' => $ids['page'],
                'has' => array('href="http://example.com:8080/a%20b">1', 'href="tel:+61889470000">2', 'href="//example.com/x">3', 'href="index.php?id=' . $ids['target'] . '">4'),
                'was' => array('has' => array('href="http://example.com/a%20b">1', 'href="tel://+61889470000">2', 'href="//example.com/x">3', 'href="index.php?id=' . $ids['target'] . '">4')),
            ),
        );
    },

    'cases' => function ($ids) {
        $id = $ids['target'];
        $site = array('site_url' => 'https://example.com/', 'base_url' => '/', 'http_host' => 'example.com', 'link_tag_scheme' => '-1');
        $friendly = array('friendly_urls' => '1', 'site_start' => '1') + $site;
        $page = 'index.php?id=' . $id;
        $long = 'https://example.com/' . $page;
        $cases = array();

        /* address => array(what it must give, what it was): each one as an output modifier and as a snippet */
        $addresses = array(
            /* web addresses */
            'http://example.com' => array('http://example.com'),
            'https://example.com/a b,c?q=this and that&x=1#top bit' => array('https://example.com/a%20b%2Cc?q=this+and+that&amp;x=1#top+bit'),
            'http://example.com/?a=1&amp;b=2' => array('http://example.com/?a=1&amp;b=2'),
            'http://example.com/?a=1%2B1' => array('http://example.com/?a=1%252B1'),
            'http:example.com' => array('http://example.com'),
            'http://example.com:8080/x' => array('http://example.com:8080/x', 'http://example.com/x'),
            'http://user:pass@example.com/x' => array('http://user:pass@example.com/x', 'http://example.com/x'),
            'ftp://user@example.com:21/x' => array('ftp://user@example.com:21/x', 'ftp://example.com/x'),
            'http://a:"b"&c@example.com/' => array('http://a:&quot;b&quot;&amp;c@example.com/', 'http://example.com/'),
            'http://[::1]:8080/x' => array('http://[::1]:8080/x', 'http://[::1]/x'),
            'webcal:example.com/cal.ics' => array('webcal://example.com/cal.ics'),
            /* no scheme */
            '//example.com/x?q=a b' => array('//example.com/x?q=a+b'),
            '//example.com:8080/x' => array('//example.com:8080/x', '//example.com/x'),
            'example.com:8080/x' => array('//example.com:8080/x', '//example.com/x'),
            'localhost:8080' => array('//localhost:8080', '//localhost'),
            'en.wikipedia.org/wiki/Psalm_119:105' => array('//en.wikipedia.org/wiki/Psalm_119:105'),
            '//example.com/tag:123' => array('//example.com/tag:123'),
            'www.example.com/a:80/b' => array('//www.example.com/a:80/b'),
            '//example.com:8080/a:80' => array('//example.com:8080/a:80', '//example.com/a:80'),
            'example.com:0080/x' => array('//example.com:80/x', '//example.com/x'),
            'http://example.com/a:80' => array('http://example.com/a:80'),
            'youtube.com/test?q=this and that' => array('youtube.com/test?q=this+and+that'),
            '/test relative?var=with, params.&that' => array('/test%20relative?var=with%2C+params.&amp;that'),
            '#section one' => array('#section+one'),
            '?a=b' => array('?a=b'),
            'jo@example.com' => array('jo@example.com'),
            '08 8947 0000' => array('08%208947%200000'),
            '1.5' => array('1.5'),
            '100063543210987654321' => array(array('match' => '^1\.0006354321\d+E\+20$')),
            /* addresses with no host */
            'tel:+61889470000' => array('tel:+61889470000', 'tel://+61889470000'),
            'tel:08 8947 0000' => array('tel:08%208947%200000', 'tel://08%208947%200000'),
            'tel:0889470000,12' => array('tel:0889470000,12', 'tel://0889470000%2C12'),
            'tel:000' => array('tel:000', '//tel'),
            'callto:13144' => array('callto:13144', '//callto'),
            'sip:1000' => array('sip:1000', '//sip'),
            'TEL:131444' => array('TEL:131444', 'TEL://131444'),
            'mailto:jo.b@example.com' => array('mailto:jo.b@example.com', 'mailto://jo.b@example.com'),
            'mailto:jo@example.com?subject=Hi there&body=x' => array('mailto:jo@example.com?subject=Hi%20there&amp;body=x', 'mailto://jo@example.com?subject=Hi+there&amp;body=x'),
            'mailto:jo@example.com?subject=a&amp;body=b' => array('mailto:jo@example.com?subject=a&amp;body=b', 'mailto://jo@example.com?subject=a&amp;body=b'),
            "mailto:jo@example.com?subject=Caf\xc3\xa9" => array("mailto:jo@example.com?subject=Caf\xc3\xa9", 'mailto://jo@example.com?subject=Caf%C3%A9'),
            'sms:12345?body=hi there' => array('sms:12345?body=hi%20there', 'sms://12345?body=hi+there'),
            'data:image/gif;base64,R0lGOD/+w==' => array('data:image/gif;base64,R0lGOD/+w==', 'data://image/gif;base64%2CR0lGOD/+w=='),
            'javascript:void(0)' => array('javascript:void(0)', 'javascript://void(0)'),
            'javascript:alert("hi")' => array('javascript:alert(&quot;hi&quot;)', 'javascript://alert("hi")'),
            'whatsapp://send?text=hi there' => array('whatsapp://send?text=hi+there'),
            /* page IDs */
            (string) $id => array($page),
        );
        foreach ($addresses as $address => $wanted) {
            $case = array('settings' => $site, 'placeholders' => array('u' => (string) $address), 'expect' => $wanted[0]);
            if (isset($wanted[1])) {
                $case['was'] = $wanted[1];
            }
            $cases[$address . ' as output modifier'] = array('tag' => '[[!+u:urlClean]]') + $case;
            $cases[$address . ' as snippet'] = array('tag' => '[[!urlClean? &url=`[[+u]]`]]') + $case;
        }

        /* the scheme for a page's link */
        $schemes = array(
            'full' => array($long, $page), // the readme's example
            'scheme=full' => array($long, $page),
            'options=full' => array($long),
            'http' => array('http://example.com/' . $page, $page),
            'scheme=https' => array($long, $page),
            'abs' => array('/' . $page, $page),
            'options=abs' => array('/' . $page),
            '-1' => array($page),
            'scheme=-1' => array($page),
            'scheme=' => array($page),
            'options=' => array($page),
            'options' => array($page),
            'something else' => array($page),
            'a=b,scheme=full' => array($long, $page),
            'url=1' => array($page),
        );
        foreach ($schemes as $option => $wanted) {
            $cases['modifier option ' . $option] = array('tag' => '[[!+u:urlClean=`' . $option . '`]]', 'settings' => $site, 'placeholders' => array('u' => $id), 'expect' => $wanted[0]);
            if (isset($wanted[1])) {
                $cases['modifier option ' . $option]['was'] = $wanted[1];
            }
        }
        return $cases + array(
            'snippet option full' => array('tag' => '[[!urlClean? &url=`' . $id . '` &options=`full`]]', 'settings' => $site, 'expect' => $long),
            'snippet option blank' => array('tag' => '[[!urlClean? &url=`' . $id . '` &options=``]]', 'settings' => $site, 'expect' => $page),
            'page link follows link_tag_scheme' => array('tag' => '[[!+u:urlClean]]', 'settings' => array('link_tag_scheme' => 'full') + $site, 'placeholders' => array('u' => $id), 'expect' => $long),
            'an option beats link_tag_scheme' => array('tag' => '[[!+u:urlClean=`-1`]]', 'settings' => array('link_tag_scheme' => 'full') + $site, 'placeholders' => array('u' => $id), 'expect' => $page, 'was' => $long),
            'an option leaves a full address alone' => array('tag' => '[[!+u:urlClean=`http`]]', 'placeholders' => array('u' => 'https://example.com/x'), 'expect' => 'https://example.com/x'),
            'friendly address' => array('tag' => '[[!+u:urlClean]]', 'settings' => $friendly, 'placeholders' => array('u' => $id), 'expect' => 'target'),
            'friendly address in full' => array('tag' => '[[!+u:urlClean=`full`]]', 'settings' => $friendly, 'placeholders' => array('u' => $id), 'expect' => 'https://example.com/target', 'was' => 'target'),
            'home page' => array('tag' => '[[!+u:urlClean]]', 'settings' => $friendly, 'placeholders' => array('u' => '1'), 'expect' => array('match' => '^(https://example\.com)?/$')), // MODX 3 always gives it in full
            'home page in full' => array('tag' => '[[!+u:urlClean=`full`]]', 'settings' => $friendly, 'placeholders' => array('u' => '1'), 'expect' => 'https://example.com/', 'was' => array('match' => '^(https://example\.com)?/$')),
            'a zero' => array('tag' => '[[!+u:urlClean]]', 'placeholders' => array('u' => '0'), 'expect' => '0', 'logs' => 'not a valid integer'), // MODX logs this
            'blank, as output modifier' => array('tag' => '[[!+u:urlClean]]', 'placeholders' => array('u' => ''), 'expect' => ''),
            'blank, as snippet' => array('tag' => '[[!urlClean? &url=``]]', 'expect' => ''),
            'no address at all' => array('tag' => '[[!urlClean]]', 'expect' => ''),
            'an address PHP cannot read, as output modifier' => array('tag' => '[[!+u:urlClean]]', 'placeholders' => array('u' => 'http://example.com:99999/x'), 'expect' => 'http://example.com:99999/x'),
            'an address PHP cannot read, as snippet' => array('tag' => '[[!urlClean? &url=`http://example.com:99999/x`]]', 'expect' => ''),
            'two calls' => array('tag' => '[[!urlClean? &url=`tel:000`]] [[!urlClean? &url=`http://example.com/a b`]]', 'expect' => 'tel:000 http://example.com/a%20b', 'was' => '//tel http://example.com/a%20b'),
        );
    },
);
