/**
 * Social Contact Footer -- room for the invited customer's notice.
 *
 * The notice an invited customer sees before opening their invite link is the
 * first thing on the page. Some templates keep a menu bar fixed over the top
 * of the window on a phone (responsive_classic does, on every supported Zen
 * Cart release), and a fixed bar covers whatever the page starts with: there,
 * the first line of the notice.
 *
 * So this measures. If something fixed sits over the start of the notice, the
 * notice gets that much more space above its text; if nothing does, nothing
 * changes. It asks the page rather than naming a template, so it also works
 * on a copy of responsive_classic under another name and stays out of the way
 * on a template with no fixed bar.
 *
 * PROGRESSIVE ENHANCEMENT -- please keep this property if you edit the file.
 * The notice and its button are complete without this script. With JavaScript
 * off the page is exactly what the server sent.
 *
 * TO OVERRIDE: copy this file to
 *   includes/templates/YOUR_TEMPLATE/jscript/social_contact_footer_notice.js
 * and the plugin will load yours instead.
 *
 * Written in ES5 with no dependencies -- no jQuery, no build step -- because
 * it has to run on whatever a Zen Cart storefront happens to be serving.
 *
 * @package  SocialContactFooter
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */
(function () {
    'use strict';

    /* Taller than this is a menu panel, a dialog or an overlay, not a bar.
       Making room for one would push the notice off the screen. */
    var TALLEST_BAR = 160;

    /* A template may keep the whole page hidden until its own scripts have
       run (responsive_classic does), and nothing can be measured until it is
       shown. So a page that is not drawn yet is looked at again, this many
       times at most, 150 ms apart. */
    var looksLeft = 40;

    /* The colored box Zen Cart draws the message in, or failing that whatever
       holds the notice. The space goes inside it, above the text, so the box
       still starts at the top of the page and its icon moves down with it. */
    function boxFor(marker) {
        var node = marker.parentNode;
        while (node && node !== document.body && node.nodeType === 1) {
            if (typeof node.className === 'string' && node.className.indexOf('messageStack') !== -1) {
                return node;
            }
            node = node.parentNode;
        }
        return (marker.parentNode && marker.parentNode !== document.body) ? marker.parentNode : marker;
    }

    function makeRoom() {
        var marker = document.querySelector('.scf-pending-notice');
        if (!marker || !window.getComputedStyle) {
            return;
        }

        var box = boxFor(marker);

        /* The padding the template gave the box, kept from the first look so
           that measuring twice cannot add the room twice. */
        if (box.getAttribute('data-scf-padding') === null) {
            box.setAttribute('data-scf-padding', String(parseFloat(window.getComputedStyle(box).paddingTop) || 0));
            box.setAttribute('data-scf-style', box.style.paddingTop || '');
        }
        var own = parseFloat(box.getAttribute('data-scf-padding')) || 0;
        box.style.paddingTop = box.getAttribute('data-scf-style');

        var rect = box.getBoundingClientRect();
        if (rect.width === 0 && rect.height === 0) {
            if (looksLeft > 0) {
                looksLeft--;
                later();
            }
            return;
        }

        /* Where the box starts in the document, which is where it sits in the
           window when the page is scrolled to the top. A fixed element keeps
           its place in the window, so its own rectangle needs no such sum. */
        var scrolled = window.pageYOffset || document.documentElement.scrollTop || 0;
        var top = rect.top + scrolled;

        var room = 0;
        var all = document.body.getElementsByTagName('*');
        for (var i = 0; i < all.length; i++) {
            var el = all[i];
            if (el === box || box.contains(el) || el.contains(box)) {
                continue;
            }
            var style = window.getComputedStyle(el);
            if (style.position !== 'fixed' || style.display === 'none'
                || style.visibility === 'hidden' || style.opacity === '0') {
                continue;
            }
            var bar = el.getBoundingClientRect();
            if (bar.width === 0 || bar.height === 0 || bar.height > TALLEST_BAR) {
                continue;
            }
            /* Over the start of the notice: begins at or above where the text
               begins, ends below the box's top, and shares some of its width. */
            if (bar.top <= top + own && bar.bottom > top
                && bar.right > rect.left && bar.left < rect.right) {
                room = Math.max(room, bar.bottom - top);
            }
        }

        if (room > 0) {
            box.style.paddingTop = Math.ceil(own + room) + 'px';
        }
    }

    var waiting = null;
    function later() {
        if (waiting !== null) {
            window.clearTimeout(waiting);
        }
        waiting = window.setTimeout(function () {
            waiting = null;
            makeRoom();
        }, 150);
    }

    /* Now, for a page that is already laid out; again when the document and
       then its stylesheets and scripts have finished, and once more shortly
       after that, because a template may build its bar late; and whenever the
       window changes shape. */
    makeRoom();
    if (document.addEventListener) {
        document.addEventListener('DOMContentLoaded', makeRoom);
        window.addEventListener('load', function () {
            makeRoom();
            window.setTimeout(makeRoom, 600);
        });
        window.addEventListener('resize', later);
        window.addEventListener('orientationchange', later);
    }
}());
