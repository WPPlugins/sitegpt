=== SiteGPT – AI Chatbot Trained on Your Website ===
Contributors: sitegpt
Tags: ai chatbot, chatbot, customer support, lead generation, faq
Requires at least: 4.0
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An AI chatbot that answers your visitors from your own website pages and files, collects leads, and hands hard questions to your team.

== Description ==

Your visitors ask the same questions every day: opening hours, prices, how to apply, where a form is. SiteGPT reads your website and documents and answers those questions on every page, day and night, in your visitor's language.

You set up the chatbot in your SiteGPT account. This plugin then puts it on your WordPress site: paste your chatbot ID once, and the chat bubble shows on every page. No code, no theme edits.

What the chatbot does:

* Answers from your own content: pages, sitemaps, PDFs and other files you add
* Gives links to the page where the answer is
* Collects a visitor's name and email when they want a reply from you
* Hands a conversation to a person on your team when it should not answer alone
* Answers in more than 95 languages
* Looks like your brand: colours, icon, welcome text, position
* Shows you every conversation, so you see what visitors ask

What the plugin does:

* One settings field: your chatbot ID
* Loads the chat widget asynchronously, so it does not hold up your page
* Works with any theme

= Before you install =

You need a SiteGPT account with a chatbot. Every plan starts with a 7-day free trial. A card is required to start the trial, and you can cancel before it ends. Plans and prices: https://sitegpt.ai/pricing?utm_source=wordpress.org&utm_medium=plugin-listing

Step-by-step install guide: https://sitegpt.ai/docs/guides/install/add-to-website?utm_source=wordpress.org&utm_medium=plugin-listing

== Installation ==

1. Create your chatbot at https://sitegpt.ai and add your website to it.
2. Copy the chatbot ID from the chatbot's dashboard.
3. In WordPress, go to Plugins > Add New, search for "SiteGPT", install and activate.
4. Go to Settings > SiteGPT, paste the chatbot ID and save.
5. Open your site: the chat bubble is in the corner.

== Frequently Asked Questions ==

= Do I need a SiteGPT account? =
Yes. The plugin adds your SiteGPT chatbot to WordPress. The chatbot itself, its content and its settings live in your SiteGPT account. Every plan starts with a 7-day free trial (card required).

= Is SiteGPT free? =
No. There is a 7-day free trial on every plan. Cancel before it ends and you pay nothing.

= Where does the chatbot get its answers? =
From the pages, sitemaps and files you add to your chatbot in SiteGPT. You can also write exact answers for questions that must always be answered the same way.

= Will it slow down my site? =
The widget script loads asynchronously, after your page content.

= Does it work with my theme or page builder? =
Yes. The plugin adds the widget through the standard WordPress script loader, so it works with any theme that calls wp_head.

= Can I use it without the plugin? =
Yes. You can paste the embed script from your SiteGPT dashboard into your site instead.

== Screenshots ==

1. The SiteGPT settings page in WordPress: one field for the chatbot ID.

== External Services ==


This plugin connects to SiteGPT's external service to provide AI chatbot functionality on your website.

**What the service is:** SiteGPT is a third-party AI chatbot service that provides intelligent conversational interfaces for websites.

**What data is sent:** When visitors interact with the chatbot, their messages, session data, and potentially IP addresses are sent to SiteGPT's servers to generate AI responses. The plugin loads JavaScript from https://sitegpt.ai/widget/[chatbot-id].js to enable this functionality.

**When data is sent:** Data is transmitted when:
- The chatbot widget loads on your pages
- Visitors send messages through the chat interface
- The AI generates responses to user queries

**Service links:**
- Terms of Service: https://sitegpt.ai/terms
- Privacy Policy: https://sitegpt.ai/privacy

== Changelog ==

= 1.0.1 =
* Listing text and links updated. Plugin homepage link fixed. No change to how the plugin works.

= 1.0.0 =
* First release.
