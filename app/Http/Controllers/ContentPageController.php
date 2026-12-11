<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ContentPageController
{
    public function __invoke(string $page): Response
    {
        $pages = [
            'terms' => [
                'eyebrow' => 'TEXMELA MARKETPLACE',
                'title' => 'Terms and conditions.',
                'intro' => 'These Terms govern access to and use of TexMela, its related pages, services, features and digital marketplace.',
                'sections' => [
                    [
                        'title' => 'Effective date and acceptance',
                        'paragraphs' => [
                            'Effective Date: 11 December 2026. Last Updated: 11 December 2026.',
                            'These Terms and Conditions (the “Terms”) govern access to and use of https://texmela.com, its related pages, services, features and digital marketplace (collectively, the “Platform”). The Platform is operated by Picode, having its registered office at Surat, Gujarat, India (“TexMela”, “we”, “us” or “our”).',
                            'By visiting the Platform, creating an account, listing a design, purchasing or downloading a design, or otherwise using any part of the Platform, you agree to these Terms, the Privacy Policy, the applicable listing terms and all policies referred to in these Terms. If you do not agree, do not use the Platform.',
                            'These Terms form an electronic record under applicable Indian law. Your click, account registration, purchase, upload or continued use constitutes your electronic acceptance. Nothing in these Terms limits any non-waivable right available to a consumer under applicable law.',
                        ],
                    ],
                    [
                        'title' => '1. Definitions',
                        'items' => [
                            '“Buyer” means a User who purchases, licenses or downloads a Digital Design through the Platform.',
                            '“Seller” means a designer, creator, studio, business or other User who lists, licenses or sells a Digital Design through the Platform.',
                            '“Digital Design” means any embroidery, textile, artwork, motif, pattern, stitch, jacquard, print, source, preview, machine-readable or related digital file made available through the Platform, together with any description, colour chart or supporting material included in the listing.',
                            '“Listing” means the product page and all information supplied for a Digital Design, including title, images, dimensions, stitch count, file formats, machine or software compatibility, licence type, price and usage restrictions.',
                            '“User” means any visitor, Buyer, Seller or person using the Platform. “User Content” means any design, file, image, description, review, profile information, message or other material uploaded, submitted or displayed by a User.',
                        ],
                    ],
                    [
                        'title' => '2. Nature of the TexMela marketplace',
                        'paragraphs' => [
                            'TexMela provides an online venue through which independent Sellers can display and license or sell Digital Designs to Buyers. Unless a Listing expressly identifies TexMela as the seller, the Seller named on the Listing is the licensor and supplier of that Digital Design. TexMela is the platform operator and may also act as a limited payment-collection agent for the Seller.',
                            'TexMela does not acquire ownership of a Seller’s Digital Design merely because it is listed on the Platform. A purchase gives the Buyer only the licence stated in these Terms and the Listing; it does not transfer copyright or ownership of the design.',
                            'TexMela may review Listings, verify selected information, facilitate payments, deliver download access, provide support, moderate User Content and assist with disputes. This does not make TexMela the creator, owner or guarantor of every Seller-submitted design. TexMela remains responsible for its own obligations under applicable law.',
                        ],
                    ],
                    [
                        'title' => '3. Eligibility and account registration',
                        'paragraphs' => [
                            'You must be at least 18 years old and legally capable of entering into a binding contract. A minor may use the Platform only through an account created and supervised by a parent or legal guardian, where permitted by law.',
                            'You must provide complete, current and accurate information and promptly update it when it changes.',
                            'You are responsible for protecting your password and for activity carried out through your account. Notify TexMela immediately at support@texmela.com if you suspect unauthorised access.',
                            'You may not impersonate another person, create an account using false details, open accounts to evade a suspension, sell or transfer an account, or use another User’s account without permission.',
                            'Business accounts may be used only by authorised personnel of that business. The business is responsible for their actions.',
                            'TexMela may request identity, business, tax, bank-account or other verification information from a Seller, and may delay listing approval or payout until verification is complete.',
                        ],
                    ],
                    [
                        'title' => '4. Product listings and information',
                        'paragraphs' => [
                            'The Seller must provide accurate, clear and complete Listing information. Where relevant, this should include the design dimensions, unit of measurement, stitch count, colour count, file format, hoop size, required machine or software, compatibility limitations, included files, licence type and any special production instructions.',
                            'Preview images are illustrative. Embroidery results may vary because of the machine, software, file conversion, resizing, fabric, stabiliser, needle, thread, tension, speed, operator settings and production method. Buyers must review the Listing and confirm that the file format and specifications meet their requirements before purchase.',
                            'If a Listing conflicts with these Terms, the more specific Listing term applies only where it is lawful, clearly disclosed before purchase and does not reduce a mandatory consumer right. No Listing may grant rights that the Seller does not own or control.',
                        ],
                    ],
                    [
                        'title' => '5. Buyer licence',
                        'body' => 'Unless a Listing clearly states a different licence, full payment grants the Buyer a limited, non-exclusive, non-transferable, non-sublicensable, worldwide licence to:',
                        'items' => [
                            'download and store the purchased Digital Design for the Buyer’s own use or the internal use of one purchasing business entity;',
                            'load the Digital Design into compatible embroidery, textile or production software and equipment;',
                            'make reasonable technical adjustments, such as colour changes or proportionate resizing, for production, provided the resulting file is not redistributed or sold as a digital design; and',
                            'use the Digital Design to create and sell finished physical embroidered or textile products, unless the Listing is expressly marked “Personal Use Only” or sets a clearly disclosed production limit.',
                        ],
                        'after' => 'A Buyer may provide the file to an employee or production contractor solely to manufacture finished physical products for that Buyer. The Buyer must keep control of the file, ensure that the recipient does not retain, reuse, share or sell it, and remains responsible for any misuse. All rights not expressly granted remain with the Seller or other rights holder. The licence begins only after successful payment and may be suspended or terminated for fraud, chargeback abuse, infringement or material breach.',
                    ],
                    [
                        'title' => '6. Prohibited uses of Digital Designs',
                        'body' => 'Unless the Seller gives separate written permission through a licence expressly offered on the Platform, a Buyer must not:',
                        'items' => [
                            'resell, redistribute, upload, publish, share, gift, rent, sublicense or provide the original or modified digital file to any other person or platform;',
                            'offer the file as part of a digital bundle, membership, subscription, free download, stock library, template pack or competing marketplace;',
                            'convert, trace, digitise, modify or reformat the file for the purpose of selling or distributing another digital file derived from it;',
                            'claim authorship or copyright ownership of the Digital Design, or register the design or a confusingly similar version as a copyright, design, trademark or other exclusive right;',
                            'remove watermarks, rights-management information, embedded ownership information or proprietary notices, except from a lawfully purchased production file where removal is technically necessary for permitted use;',
                            'use the design in an unlawful, deceptive, hateful, obscene, defamatory or rights-infringing manner; or',
                            'use automated scraping, bots, credential sharing or other means to copy, harvest or mass-download Platform content.',
                        ],
                        'after' => 'Purchase of a Digital Design does not grant any right to a third-party name, logo, brand, celebrity likeness, character, artwork or other element depicted in it. The Buyer must obtain any separate permission required for the intended use.',
                    ],
                    [
                        'title' => '7. Seller eligibility and responsibilities',
                        'body' => 'By submitting a Listing, the Seller represents and warrants on an ongoing basis that:',
                        'items' => [
                            'the Seller created the Digital Design or has all rights, licences, permissions and authority necessary to list it and grant the offered Buyer licence;',
                            'the design and Listing do not copy, trace or unlawfully use another person’s copyright, design, trademark, trade dress, publicity right, privacy right, confidential information or other proprietary right;',
                            'all descriptions, previews, technical specifications, ownership claims, prices and licence terms are accurate and not misleading;',
                            'the uploaded files are usable as described, do not contain malicious code and have been reasonably checked before listing;',
                            'the Seller will supply the files and support stated in the Listing and will cooperate in resolving valid Buyer complaints;',
                            'the Seller will comply with all applicable tax, invoicing, consumer-protection, export, sanctions and business-registration requirements; and',
                            'the Seller will not manipulate reviews, sales, search placement, clicks or other Platform metrics.',
                        ],
                        'after' => 'The Seller is responsible for keeping source files and proof of creation or licensing. TexMela may request working files, dated records, licences, identity documents or other reasonable evidence when reviewing ownership or a complaint.',
                    ],
                    [
                        'title' => '8. Licence granted by Sellers to TexMela',
                        'paragraphs' => [
                            'The Seller retains ownership of the Seller’s Digital Designs. To operate and promote the marketplace, the Seller grants TexMela a non-exclusive, worldwide, royalty-free licence during the Listing period and for a reasonable archival, support and legal-compliance period afterwards to host, store, reproduce, format, display, watermark, create thumbnails or previews of, distribute purchased files to entitled Buyers, and market the Listing through TexMela’s website, applications, emails, advertisements and social channels.',
                            'This platform licence does not authorise TexMela to sell the Digital Design outside the Seller’s Listing terms. It continues after delisting only to the extent reasonably required to support earlier purchases, maintain records, investigate disputes and comply with law.',
                        ],
                    ],
                    [
                        'title' => '9. AI-assisted and synthetically generated content',
                        'paragraphs' => [
                            'A Seller who uses generative AI, automated digitisation or other synthetic-content tools must comply with TexMela’s disclosure fields and all applicable labelling requirements. The Seller remains fully responsible for originality, accuracy, legality and the right to commercialise the result.',
                            'AI involvement does not remove the Seller’s obligation to verify that a design does not reproduce protected artwork, logos, characters, persons or other third-party material. TexMela may label, restrict, request evidence for or remove AI-assisted content where required by law, policy or risk review.',
                        ],
                    ],
                    [
                        'title' => '10. Prohibited listings and User Content',
                        'body' => 'Users must not upload, list, transmit or promote content that:',
                        'items' => [
                            'belongs to another person and is used without authority;',
                            'infringes copyright, trademark, design, patent, privacy, publicity or other rights;',
                            'is counterfeit, copied, deceptive, fraudulent, materially misleading or falsely described as exclusive or original;',
                            'contains malware, corrupted payloads, hidden executables or code intended to interfere with a device, account or network;',
                            'is obscene, sexually exploitative, harmful to children, hateful, threatening, harassing, defamatory, unlawfully discriminatory or otherwise prohibited by law;',
                            'promotes illegal activity, money laundering, gambling, violence or evasion of law;',
                            'impersonates another person or misrepresents its source, endorsement or affiliation; or',
                            'violates these Terms or another published TexMela policy.',
                        ],
                        'after' => 'TexMela may use human review and reasonable technical tools to detect, label, restrict or remove prohibited content. Users must not attempt to bypass those measures.',
                    ],
                    [
                        'title' => '11. Prices, orders and payments',
                        'paragraphs' => [
                            'Prices are shown in Indian Rupees unless the Platform clearly states another currency. Taxes and applicable charges will be shown at or before checkout where required.',
                            'A Buyer’s order is an offer to obtain a licence. The order is accepted when payment is confirmed and download access or another order confirmation is provided.',
                            'Payments may be processed by third-party payment service providers. Their terms and privacy practices may also apply. TexMela does not store complete card, UPI or banking credentials unless expressly stated and lawfully permitted.',
                            'TexMela may refuse or cancel a transaction before delivery where there is a pricing error, suspected fraud, sanctions concern, technical failure, duplicate order, legal restriction or unavailable Listing. Any amount collected for a cancelled order will be refunded in accordance with applicable law.',
                            'Users must not use stolen payment information, abuse promotional offers, initiate a false chargeback or attempt to avoid fees or taxes.',
                        ],
                    ],
                    [
                        'title' => '12. Seller fees, commission and payouts',
                        'paragraphs' => [
                            'TexMela may charge Sellers a commission, listing fee, payment-processing fee, promotional fee or other charge disclosed in the Seller dashboard or applicable Seller commercial schedule before it applies. TexMela may change prospective fees after reasonable notice; a new fee will not be applied retroactively to a completed sale.',
                            'Seller proceeds are calculated after deducting disclosed TexMela fees, payment-gateway charges, refunds, reversals, chargebacks, withholding taxes and other lawful deductions. Payouts are made according to the payout cycle shown in the Seller dashboard, subject to verification, minimum payout thresholds and any reasonable reserve or hold disclosed to the Seller.',
                            'TexMela may delay or withhold a payout while investigating suspected fraud, infringement, a payment dispute, policy breach, legal order or risk of refund. Undisputed amounts will be released after the reason for the hold is resolved, subject to applicable law.',
                        ],
                    ],
                    [
                        'title' => '13. Taxes and invoices',
                        'paragraphs' => [
                            'Each User is responsible for taxes arising from that User’s activity, except taxes that applicable law requires TexMela to collect, deduct, withhold, report or pay. Sellers must provide correct PAN, GST, bank, address and other tax information when required and must issue or enable issuance of legally compliant invoices where the Seller is the supplier.',
                            'TexMela may deduct tax at source or collect tax at source where required. Tax treatment can depend on the transaction model, User status and place of supply. Users should obtain independent tax advice for their circumstances.',
                        ],
                    ],
                    [
                        'title' => '14. Delivery and download access',
                        'paragraphs' => [
                            'Digital Designs are normally delivered electronically through the Buyer’s account, a download page or another method stated in the Listing. The Buyer must use a compatible device, browser, software and internet connection.',
                            'A Buyer should download and securely back up purchased files promptly. TexMela may make reasonable efforts to preserve access to previous purchases, but permanent re-download availability is not guaranteed where a file is lawfully removed, a Seller closes an account, a licence expires, a security issue arises or continued hosting is not reasonably possible. Removal of a Listing does not by itself cancel a licence already validly granted, unless the licence was unlawful or the purchase is refunded.',
                        ],
                    ],
                    [
                        'title' => '15. Embroidery and production responsibility',
                        'paragraphs' => [
                            'Digital embroidery performance depends on variables outside TexMela’s control. Before production, the Buyer should verify dimensions and format and run a test sew-out on scrap or equivalent fabric. The Buyer is responsible for selecting suitable fabric, stabiliser, needles, thread, tension, speed, machine settings and operator instructions.',
                            'Except where a Listing expressly guarantees a tested result for specified conditions, neither TexMela nor the Seller is responsible for wasted fabric, thread, machine time, production downtime or other manufacturing loss caused by untested settings, incompatible equipment, unauthorised resizing or conversion, or deviation from the Listing instructions. This does not exclude liability for a materially defective or misdescribed file or any liability that cannot lawfully be excluded.',
                        ],
                    ],
                    [
                        'title' => '16. Cancellations, returns and refunds',
                        'body' => 'Digital Designs are supplied by electronic download and cannot ordinarily be physically returned. A change of mind, accidental purchase, lack of compatible equipment or failure to read clearly displayed Listing information does not automatically qualify for a refund after the file has been accessed or downloaded. A Buyer may request support or a refund within 7 days after purchase if:',
                        'items' => [
                            'the purchased file was not delivered and TexMela or the Seller cannot provide access within a reasonable time;',
                            'the file is corrupted, materially defective or cannot be opened in the format expressly stated in the Listing, and a working replacement is not provided within a reasonable time;',
                            'the delivered design is materially different from the Listing description or preview;',
                            'the Buyer was charged more than once for the same transaction;',
                            'the transaction was unauthorised, subject to reasonable verification; or',
                            'a refund is otherwise required by applicable law.',
                        ],
                        'after' => 'The Buyer must provide the order number, a description of the issue and reasonable evidence such as an error message or screenshot. TexMela may first offer a corrected file, replacement format or technical assistance where that fully resolves the issue. Approved refunds will be returned through the original payment method or another lawful method within a reasonable period and applicable payment-network timelines. Refund rights under applicable consumer law are not restricted by this section. Separate Refund & Cancellation Policy terms, if published, form part of these Terms.',
                    ],
                    [
                        'title' => '17. Reviews, ratings and communications',
                        'paragraphs' => [
                            'Reviews must reflect a genuine transaction or experience and must be relevant, respectful and factually supportable.',
                            'Sellers must not buy, manufacture, exchange or improperly incentivise positive reviews, discourage legitimate negative reviews, or review their own Listings.',
                            'TexMela may remove reviews containing personal data, abuse, spam, unrelated promotion, false claims or policy violations. TexMela will not remove a review merely because it is critical.',
                            'Users may communicate through approved Platform channels only for legitimate transaction, support or marketplace purposes. Spam, phishing and off-platform payment requests are prohibited.',
                        ],
                    ],
                    [
                        'title' => '18. Search ranking, recommendations and sponsored listings',
                        'paragraphs' => [
                            'TexMela may rank or recommend Listings using factors such as relevance to the search query, title and tags, Listing completeness, file quality, price, sales history, customer ratings, refund or complaint history, Seller performance, recency, user preferences and lawful paid promotion. The weight of these factors may vary by context and may be updated to improve relevance, safety and marketplace quality.',
                            'Sponsored or paid placements will be clearly identified. TexMela will not knowingly manipulate search results in a manner that misleads Users or defeats the relevance of their search. TexMela may give different treatment to Sellers based on objectively disclosed programmes, verified status, service level, performance, promotions or commercial arrangements, provided such treatment complies with applicable law.',
                        ],
                    ],
                    [
                        'title' => '19. Intellectual property complaints',
                        'body' => 'TexMela respects intellectual-property rights. A rights holder or authorised representative may report a Listing or User Content to contact@texmela.com with:',
                        'items' => [
                            'the complainant’s full name, contact information and authority to act;',
                            'identification of the protected work, mark or right;',
                            'the exact TexMela URL or sufficient information to locate the reported material;',
                            'a clear explanation of the claimed infringement and supporting registration, source or ownership evidence where available;',
                            'a good-faith statement that the disputed use is not authorised by the rights holder, its agent or law; and',
                            'a statement that the information supplied is accurate, together with a physical or electronic signature.',
                        ],
                        'after' => 'TexMela may disable access while investigating, request further information, notify the affected Seller and restore content if the complaint is withdrawn, unsupported or successfully challenged. A Seller disputing removal may submit a response with proof of ownership, licence or lawful use. TexMela may maintain records of repeat infringers and suspend or terminate their accounts. Knowingly submitting a false complaint or false response may create legal liability. TexMela may comply with court, government or competent-authority orders without first completing its internal review.',
                    ],
                    [
                        'title' => '20. Platform intellectual property',
                        'paragraphs' => [
                            'The TexMela name, logo, Platform design, software, interface, databases, text, graphics and other content created by or licensed to TexMela are protected by applicable intellectual-property laws. Except for the limited right to use the Platform under these Terms, no TexMela right is transferred to a User.',
                            'Users may not copy, reverse engineer, frame, mirror, scrape, commercially exploit or create a confusingly similar service from the Platform except to the extent such restriction is prohibited by law or TexMela gives prior written permission.',
                        ],
                    ],
                    [
                        'title' => '21. Privacy and data protection',
                        'paragraphs' => [
                            'TexMela processes personal data in accordance with its Privacy Policy and applicable law. Users should review the Privacy Policy for information about the data collected, purposes of processing, sharing, security, retention and available rights.',
                            'A Seller who receives Buyer information may use it only to fulfil the transaction, provide support, comply with law and resolve disputes. A Seller must not add a Buyer to marketing lists, sell the information or use it for unrelated profiling without valid consent or another lawful basis.',
                        ],
                    ],
                    [
                        'title' => '22. Security and acceptable use',
                        'paragraphs' => [
                            'Do not interfere with the Platform, probe or bypass security, introduce malicious code, overload services, scrape protected data, reverse engineer restricted components or access data without authorisation.',
                            'Do not use the Platform to commit fraud, launder funds, evade sanctions, conceal transaction parties or carry out unlawful activity.',
                            'Report suspected security vulnerabilities to support@texmela.com without publicly disclosing or exploiting them.',
                            'TexMela may apply download limits, watermarking, access logs, fraud checks and other proportionate security measures to protect Users and rights holders.',
                        ],
                    ],
                    [
                        'title' => '23. Suspension, delisting and account termination',
                        'paragraphs' => [
                            'TexMela may warn, restrict, delist, suspend or terminate a User or Listing where reasonably necessary to investigate or address a breach, fraud, infringement, security risk, legal requirement, payment dispute, repeated complaints or harm to the marketplace. Where appropriate and legally permitted, TexMela will provide notice and an opportunity to respond.',
                            'A User may close an account after resolving outstanding orders, disputes, payouts, fees and legal obligations. Account closure does not erase liabilities, licences already granted, payment obligations, dispute records or provisions intended to survive, including intellectual-property, indemnity, limitation-of-liability and governing-law provisions.',
                            'TexMela may retain records and continue limited processing after closure where necessary for purchasers’ access, fraud prevention, tax, accounting, legal compliance and dispute resolution, subject to the Privacy Policy.',
                        ],
                    ],
                    [
                        'title' => '24. Third-party services and links',
                        'paragraphs' => [
                            'The Platform may contain links to or integrations with payment gateways, analytics services, cloud storage, social networks or other third-party services. TexMela does not control their independent content, availability, terms or privacy practices. Use of a third-party service is subject to that provider’s terms. This section does not limit TexMela’s responsibility for selecting or using service providers as required by law.',
                        ],
                    ],
                    [
                        'title' => '25. Disclaimers',
                        'paragraphs' => [
                            'To the maximum extent permitted by law, the Platform is provided on an “as available” basis. TexMela does not promise uninterrupted access, that every file will work with equipment or software not specified in a Listing, that every Seller statement is error-free, or that a User will achieve a particular commercial result.',
                            'TexMela does not provide legal, tax, intellectual-property, design-registration or production-engineering advice. Users are responsible for professional advice and testing appropriate to their intended use.',
                            'Nothing in these Terms excludes an express promise in a Listing, liability for fraud or wilful misconduct, or any warranty, remedy or liability that applicable law does not permit the parties to exclude.',
                        ],
                    ],
                    [
                        'title' => '26. Limitation of liability',
                        'paragraphs' => [
                            'To the maximum extent permitted by law, TexMela will not be liable for indirect, incidental, special, exemplary or consequential loss, or for lost profit, revenue, goodwill, opportunity, data or production, arising from use of the Platform or a transaction, where such loss was not a reasonably foreseeable direct result of TexMela’s breach.',
                            'Subject to liabilities that cannot lawfully be limited, TexMela’s aggregate liability arising from a particular transaction will not exceed the total amount paid by the Buyer through TexMela for that transaction or the total platform fees received by TexMela from the Seller for that transaction, as applicable.',
                            'The limitations in this section do not reduce a Buyer’s right to a valid refund, do not apply to TexMela’s fraud or wilful misconduct, and do not limit any mandatory consumer or data-protection remedy.',
                        ],
                    ],
                    [
                        'title' => '27. Indemnity',
                        'paragraphs' => [
                            'To the extent permitted by law, a User will defend, indemnify and hold harmless TexMela and its officers, employees and service providers from third-party claims, losses, damages, penalties and reasonable legal costs arising from that User’s unlawful User Content, infringement of third-party rights, misuse of a Digital Design, tax non-compliance, fraud or material breach of these Terms.',
                            'TexMela will give reasonable notice of a covered claim and allow the User reasonable participation in its defence. TexMela will not agree to a settlement imposing an admission or non-monetary obligation on the User without the User’s consent, not to be unreasonably withheld. This section does not require a consumer to indemnify TexMela for TexMela’s own breach, negligence, fraud or unlawful conduct.',
                        ],
                    ],
                    [
                        'title' => '28. Contact and grievance process',
                        'paragraphs' => [
                            'For support, account, payment, download, KYC, withdrawal or security questions, contact support@texmela.com.',
                            'For copyright, intellectual-property, legal or general business notices, contact contact@texmela.com.',
                            'Before beginning formal proceedings, the parties should attempt in good faith to resolve the dispute through TexMela’s support and grievance process.',
                        ],
                    ],
                    [
                        'title' => '29. Governing law and dispute resolution',
                        'paragraphs' => [
                            'These Terms are governed by the laws of India. Before beginning formal proceedings, the parties should attempt in good faith to resolve the dispute through TexMela’s support and grievance process.',
                            'Subject to any non-waivable consumer right to approach a competent Consumer Commission or another statutory forum, courts at Surat, Gujarat, India will have jurisdiction over disputes arising from these Terms or the Platform.',
                        ],
                    ],
                    [
                        'title' => '30. Changes to these Terms',
                        'paragraphs' => [
                            'TexMela may update these Terms to reflect changes in the Platform, marketplace practices, fees, risk controls or law. The revised Terms will show an updated effective date. Material changes affecting existing Users will be notified through the Platform, email or another reasonable method before they take effect where required.',
                            'Changes apply prospectively. A purchase remains governed by the licence and material commercial terms disclosed at the time of purchase, unless a change is required by law or the parties agree otherwise. Continued use after revised Terms take effect constitutes acceptance of the revised Terms.',
                        ],
                    ],
                    [
                        'title' => '31. General provisions',
                        'paragraphs' => [
                            'Entire agreement: These Terms, the Privacy Policy, applicable Listing terms and referenced policies form the agreement governing Platform use.',
                            'Severability: If a provision is held invalid or unenforceable, it will be enforced to the lawful extent and the remaining provisions will continue.',
                            'No waiver: Failure to enforce a provision is not a waiver of it.',
                            'Assignment: A User may not transfer these Terms or an account without TexMela’s written consent. TexMela may transfer its rights and obligations as part of a lawful merger, reorganisation, financing or sale, subject to applicable notice and data-protection requirements.',
                            'Force majeure: Neither party is responsible for delay caused by events beyond reasonable control, except that payment, refund and consumer obligations remain subject to applicable law.',
                            'Language: These Terms may be made available in other languages. If versions conflict, the English version will control to the extent permitted by law, unless a mandatory local-language rule requires otherwise.',
                            'Headings: Headings are for convenience and do not change the meaning of these Terms.',
                        ],
                    ],
                ],
            ],
            'seller-guidelines' => [
                'eyebrow' => 'FOR TEXMELA CREATORS',
                'title' => 'Seller guidelines.',
                'intro' => 'A practical guide for uploading original, accurate and machine-ready designs and building a trusted store on TexMela.',
                'sections' => [
                    [
                        'title' => '1. Who can sell on TexMela',
                        'paragraphs' => [
                            'You must be at least 18 years old, or use the Platform through an account created and supervised by a parent or legal guardian where permitted by law. Keep your account, store and payout information accurate and up to date.',
                            'A Seller must complete the required profile, KYC and bank verification before listings or payouts can be fully enabled. TexMela may keep a listing or payout on hold until the required review is complete.',
                        ],
                    ],
                    [
                        'title' => '2. Original work and ownership',
                        'paragraphs' => [
                            'Only upload designs that you created or are legally authorised to license and sell. You must have the rights to every element in the design, including artwork, fonts, logos, characters, photographs and digitised source material.',
                            'Do not trace, copy, recolour or repackage another creator’s work without written permission. Keep source files, dated working files, licences and other evidence that may be needed to verify ownership.',
                            'If a design is AI-assisted, automatically digitised or based on licensed material, disclose that where requested and confirm that you have the right to commercialise the final design.',
                        ],
                    ],
                    [
                        'title' => '3. Listing information requirements',
                        'body' => 'Every listing must be clear, accurate and complete. Add the following wherever applicable:',
                        'items' => [
                            'A clear design name. Design names may be reused for different products, but each listing must describe the actual design being sold.',
                            'The design type/category, area or hoop size, needle/colour count and included file formats.',
                            'Accurate price, design details, compatibility notes and any personal-use or production limits.',
                            'A suitable cover image and multiple preview images that show the real design without misleading mockups or unrelated artwork.',
                            'One ZIP package containing the promised machine files and supporting files. Do not upload executable files or unrelated personal data.',
                        ],
                    ],
                    [
                        'title' => '4. File quality and testing',
                        'paragraphs' => [
                            'Test every file before submitting it. Confirm that the ZIP opens correctly, the files have the advertised names and formats, and the design can be loaded in the stated machine or software environment.',
                            'Check stitch order, thread changes, colour count, dimensions, density, trims, jumps and registration. Include a colour chart or production note when it helps the Buyer achieve the expected result.',
                            'Preview images are not a substitute for testing. Buyers may use different machines, fabrics, stabilisers, needles, threads and settings, so disclose known limitations clearly.',
                        ],
                    ],
                    [
                        'title' => '5. Review and approval workflow',
                        'paragraphs' => [
                            'After you submit a listing, it may appear as pending or under review. The TexMela team may check the file package, images, listing information, ownership risk and policy compliance before publishing it.',
                            'A listing is visible to Buyers only after it has been approved and the Seller account and required checks allow publication. If a listing is rejected, review the reason, correct the issue and submit an updated version where appropriate.',
                            'Changing the downloadable file or materially changing the design can send the listing back for review. Keep the listing information consistent with the actual ZIP package.',
                        ],
                    ],
                    [
                        'title' => '6. Pricing, commission and payouts',
                        'paragraphs' => [
                            'Set a fair price that matches the quality, completeness and licence offered. The applicable commission, gateway charges, refunds, reversals or other deductions are shown in the Seller dashboard or applicable commercial settings.',
                            'Seller earnings are credited according to the marketplace payment flow only after a successful, captured payment and applicable verification. Failed, cancelled, refunded or reversed payments do not create payable earnings.',
                            'Payout requests are subject to the approved KYC and bank details, the minimum wallet balance and any pending holds or review requirements shown in the Seller dashboard. Keep your bank information current.',
                        ],
                    ],
                    [
                        'title' => '7. Buyer support and order responsibility',
                        'paragraphs' => [
                            'Respond professionally to reasonable questions about your listing, compatibility and included files. If a file is corrupted, incomplete or materially different from the listing, work with TexMela to provide a correction or replacement where possible.',
                            'Do not ask Buyers to pay outside TexMela, share account credentials or send files through unsafe channels. Do not use Buyer information for unrelated marketing or add it to a mailing list without lawful consent.',
                        ],
                    ],
                    [
                        'title' => '8. Prohibited seller content',
                        'body' => 'Do not upload, list or promote content that:',
                        'items' => [
                            'infringes copyright, trademark, design, privacy, publicity or any other third-party right;',
                            'contains malware, hidden executables, corrupted payloads or files intended to interfere with a device or account;',
                            'is counterfeit, deceptive, fraudulent, hateful, threatening, sexually exploitative, defamatory or unlawful;',
                            'uses a third-party name, logo, character, celebrity likeness or brand without the required permission;',
                            'misrepresents file quality, exclusivity, originality, compatibility, licence rights or commercial results; or',
                            'manipulates ratings, reviews, sales, clicks, downloads, search placement or other marketplace activity.',
                        ],
                    ],
                    [
                        'title' => '9. Store, account and security responsibilities',
                        'paragraphs' => [
                            'Protect your password and do not share your account. You are responsible for activity carried out through your account and must promptly report suspected unauthorised access to support@texmela.com.',
                            'Do not create duplicate accounts to avoid a restriction, impersonate another creator or provide false KYC, tax or bank information. TexMela may request additional evidence to protect Buyers, Sellers and payment partners.',
                        ],
                    ],
                    [
                        'title' => '10. Listing changes and availability',
                        'paragraphs' => [
                            'Keep your listing images, description, price, category, specifications and ZIP package synchronised. If you discover an error, update the listing promptly and contact support if Buyers may have received an affected file.',
                            'TexMela may temporarily hide, restrict or remove a listing while investigating a complaint, ownership issue, security concern, payment dispute or policy breach. Earlier valid Buyer licences and legal obligations may continue after delisting.',
                        ],
                    ],
                    [
                        'title' => '11. Publish-before-you-submit checklist',
                        'items' => [
                            'The design is original or properly licensed for sale.',
                            'The title, category, area, needle/colour count and formats are correct.',
                            'The cover and preview images show the actual design and do not contain misleading or unauthorised material.',
                            'The ZIP package opens, contains the promised files and has been tested.',
                            'The price and licence terms are clear, and the listing does not promise results outside your control.',
                            'Your profile, KYC and bank details are complete and current.',
                        ],
                    ],
                    [
                        'title' => '12. Questions and reporting',
                        'paragraphs' => [
                            'For seller onboarding, listing review, KYC, payout or account support, contact support@texmela.com with your store name and listing or request reference.',
                            'For copyright, intellectual-property or formal legal notices, contact contact@texmela.com. Include the relevant listing URL and enough information for the team to review the issue.',
                            'These guidelines work together with the Terms and Conditions, Privacy Policy, Licensing and Usage page and other policies published on TexMela. If there is a conflict, the Terms and the specific lawful listing terms control.',
                        ],
                    ],
                ],
            ],
            'buyer-guidelines' => [
                'eyebrow' => 'FOR TEXMELA BUYERS',
                'title' => 'Buyer guidelines.',
                'intro' => 'Simple steps to choose the right design, download safely and use your purchased files with confidence.',
                'sections' => [
                    [
                        'title' => '1. Before you purchase',
                        'paragraphs' => [
                            'Read the complete Listing before placing an order. Check the design type, area or hoop size, needle/colour count, file formats, included files, compatibility notes, price and licence terms.',
                            'Preview images are illustrative. If you need a particular size, stitch count, machine format or commercial-use right, confirm that it is clearly included in the Listing before payment.',
                        ],
                    ],
                    [
                        'title' => '2. Account and payment safety',
                        'paragraphs' => [
                            'Use your own account and keep your password private. TexMela will not ask you to share your password, OTP or complete payment credentials through an unofficial message.',
                            'Pay only through the TexMela checkout and configured payment gateway. Do not send money directly to a Seller or accept requests to complete a transaction outside the Platform.',
                        ],
                    ],
                    [
                        'title' => '3. File formats and compatibility',
                        'paragraphs' => [
                            'Make sure your machine or software supports the format included in the Listing. File extensions, hoop size, dimensions and colour information should match the product details.',
                            'If conversion, resizing or editing is required, use compatible software and keep a backup of the original download. Unauthorised conversion for resale or redistribution is not permitted.',
                        ],
                    ],
                    [
                        'title' => '4. Download and backup',
                        'paragraphs' => [
                            'Download access becomes available after successful payment confirmation. Download your ZIP package promptly, open it and keep a secure personal backup.',
                            'Do not rename or extract files in a way that removes the information needed to identify the design. Contact support if the download is missing, corrupted or materially different from the Listing.',
                        ],
                    ],
                    [
                        'title' => '5. What your purchase allows',
                        'body' => 'Unless a Listing clearly states a different licence, a successful purchase allows you to:',
                        'items' => [
                            'download and store the purchased Digital Design for your own use or the internal use of one purchasing business;',
                            'load the file into compatible embroidery, textile or production software and equipment;',
                            'make reasonable technical adjustments for your production, such as colour changes or proportionate resizing; and',
                            'create and sell finished physical embroidered or textile products, unless the Listing is marked Personal Use Only or includes a production limit.',
                        ],
                    ],
                    [
                        'title' => '6. What your purchase does not allow',
                        'body' => 'You must not, unless the Seller gives separate written permission:',
                        'items' => [
                            'resell, share, gift, upload, publish, sublicense or redistribute the original or modified digital file;',
                            'include the file in a digital bundle, membership, subscription, free download, template pack or competing marketplace;',
                            'claim the design as your own or register it as your exclusive copyright, design, trademark or other right;',
                            'remove ownership notices where removal is not technically necessary for a permitted production use; or',
                            'use the file for unlawful, deceptive, hateful, defamatory or rights-infringing activity.',
                        ],
                    ],
                    [
                        'title' => '7. Test before production',
                        'paragraphs' => [
                            'Embroidery results depend on the machine, software, fabric, stabiliser, needle, thread, tension, speed and operator settings. Run a test sew-out on scrap or equivalent fabric before starting production.',
                            'You are responsible for choosing suitable production settings and checking dimensions, registration and thread changes. Ask the Seller or TexMela for help when the Listing information does not answer a reasonable compatibility question.',
                        ],
                    ],
                    [
                        'title' => '8. Returns, refunds and file issues',
                        'paragraphs' => [
                            'Digital files cannot ordinarily be physically returned. A change of mind, accidental purchase or incompatible equipment does not automatically qualify for a refund after a file has been accessed or downloaded.',
                            'You may contact us within 7 days if the file was not delivered, is corrupted or materially defective, cannot be opened in the stated format, is materially different from the Listing, was charged more than once or the transaction was unauthorised. Include your order number and a clear description or screenshot of the issue.',
                            'TexMela may first provide technical help, a corrected file or a replacement format where that resolves the issue. Approved refunds are returned through the original payment method or another lawful method within a reasonable period.',
                        ],
                    ],
                    [
                        'title' => '9. Reviews and communication',
                        'paragraphs' => [
                            'Reviews should describe a genuine purchase or experience and remain relevant, respectful and accurate. Do not threaten, harass, manipulate ratings or request a Seller to move payment off the Platform.',
                            'Use approved TexMela channels for order, support and listing communication. Do not share unnecessary personal, payment or account information with another User.',
                        ],
                    ],
                    [
                        'title' => '10. Copyright and reporting',
                        'paragraphs' => [
                            'A purchase gives you a limited licence; it does not transfer copyright or ownership of the Digital Design. Third-party names, logos, characters, artwork or likenesses may require separate permission for your intended use.',
                            'If you believe a Listing infringes your rights, report the listing URL and supporting ownership information to contact@texmela.com. For order, download or account support, contact support@texmela.com.',
                        ],
                    ],
                    [
                        'title' => '11. Buyer checklist',
                        'items' => [
                            'The design title, category, area, needle/colour count and formats match your requirement.',
                            'Your machine or software can use one of the included formats.',
                            'You understand the Listing licence and any Personal Use Only or production limit.',
                            'You have reviewed the preview images and know what is included in the ZIP package.',
                            'You will test the design before production and keep a secure backup after download.',
                        ],
                    ],
                    [
                        'title' => '12. Questions and support',
                        'paragraphs' => [
                            'For payment, order, download, account or technical support, contact support@texmela.com and include your order number and account email.',
                            'For copyright, intellectual-property or legal notices, contact contact@texmela.com. These guidelines work together with the Terms and Conditions, Licensing and Usage page and the specific Listing terms.',
                        ],
                    ],
                ],
            ],
            'privacy' => [
                'eyebrow' => 'YOUR DATA, RESPECTED',
                'title' => 'Privacy policy.',
                'intro' => 'TexMela respects your privacy and is committed to protecting your personal information. This policy explains how we collect, use, store, process, share and protect information when you use https://texmela.com/.',
                'sections' => [
                    [
                        'title' => 'Effective date and acknowledgement',
                        'paragraphs' => [
                            'Effective Date: 11 December 2026. Last Updated: 11 December 2026.',
                            'This Privacy Policy applies when you access or use https://texmela.com/, create an account, purchase or download a design, register as a Seller, upload or sell a design, communicate with us or use any related TexMela service.',
                            'TexMela is a digital marketplace that enables Buyers to discover, purchase and download textile and embroidery designs and allows Sellers and designers to upload, list and sell digital design files. By accessing or using TexMela, you acknowledge that you have read and understood this Privacy Policy.',
                        ],
                    ],
                    [
                        'title' => '1. Scope of this Privacy Policy',
                        'body' => 'This Privacy Policy applies to:',
                        'items' => [
                            'TexMela website and related digital services;',
                            'Buyer, Seller and designer accounts;',
                            'Product listings and digital design files;',
                            'Purchases, payments, commissions and Seller payouts;',
                            'Customer support and grievance requests;',
                            'Marketing and promotional communications; and',
                            'Cookies, analytics and similar technologies.',
                        ],
                        'after' => 'This Privacy Policy does not apply to third-party websites, applications or services that may be linked through TexMela. Their privacy practices are governed by their respective policies.',
                    ],
                    [
                        'title' => '2. Information we collect',
                        'paragraphs' => [
                            'Depending on how you use TexMela, we may collect the following information. We collect information that is reasonably needed to operate the marketplace, complete transactions, support users, protect accounts and meet legal obligations.',
                        ],
                    ],
                    [
                        'title' => '2.1 Account and contact information',
                        'body' => 'When you register or communicate with us, we may collect:',
                        'items' => [
                            'Full name, email address and mobile number;',
                            'Username and securely hashed password;',
                            'Country, state or city and billing address where required;',
                            'Profile photo, preferred language and communication preferences.',
                        ],
                        'after' => 'Passwords are stored in encrypted or securely hashed form. We do not have access to your original password.',
                    ],
                    [
                        'title' => '2.2 Buyer information',
                        'body' => 'When you purchase or download a design, we may collect:',
                        'items' => [
                            'Buyer account details, cart and wishlist information;',
                            'Order, invoice, purchased design and transaction details;',
                            'Payment status, transaction reference and coupon or discount usage;',
                            'Download history and download attempts;',
                            'Reviews, ratings, feedback, refund, complaint and dispute information.',
                        ],
                    ],
                    [
                        'title' => '2.3 Seller and designer information',
                        'body' => 'When you register or operate as a Seller, we may collect:',
                        'items' => [
                            'Seller or business name, contact information and public Seller profile;',
                            'Business address, bank account or payout information and UPI ID or other supported payout details;',
                            'PAN, GSTIN or other tax information where applicable;',
                            'Identity or business verification documents where lawfully required;',
                            'Design listings, preview images and downloadable files;',
                            'Sales, commission, earnings and payout history;',
                            'Seller performance, account status, copyright complaints and dispute records.',
                        ],
                        'after' => 'Some Seller information, such as display name, store name, profile image, product listings, ratings and public profile details, may be visible to other users.',
                    ],
                    [
                        'title' => '2.4 Payment and transaction information',
                        'paragraphs' => [
                            'Payments may be processed by authorised third-party payment gateways. TexMela may receive and retain the transaction ID, payment amount, payment date and status, name and billing details, masked payment instrument details, refund and chargeback status, payment gateway response and fraud indicators.',
                            'TexMela generally does not directly collect or store complete card numbers, CVV codes, internet banking passwords, UPI PINs or similar confidential payment credentials. Such information is processed by the applicable payment service provider under its own privacy policy and security standards.',
                        ],
                    ],
                    [
                        'title' => '2.5 Designs, listings and User Content',
                        'body' => 'We may collect and store content submitted through TexMela, including:',
                        'items' => [
                            'Embroidery and textile design files, product titles and descriptions;',
                            'Preview images and videos;',
                            'File format, dimensions, stitch count and machine details;',
                            'Categories, tags and keywords;',
                            'Comments, reviews and ratings;',
                            'Support messages and attachments; and',
                            'Copyright or intellectual-property complaints.',
                        ],
                        'after' => 'Design files may include metadata that identifies the Seller, creator, software or device used to create the file. Users should not include unnecessary personal or confidential information inside design files, previews, descriptions or other publicly accessible content.',
                    ],
                    [
                        'title' => '2.6 Communications and support information',
                        'body' => 'When you contact TexMela, we may collect:',
                        'items' => [
                            'Email and chat communications;',
                            'Support tickets, complaint and grievance details;',
                            'Call records or notes, where applicable;',
                            'Screenshots, supporting documents, feedback and survey responses.',
                        ],
                    ],
                    [
                        'title' => '2.7 Information collected automatically',
                        'body' => 'When you access TexMela, we may automatically collect:',
                        'items' => [
                            'IP address, browser and device type, operating system and device identifiers;',
                            'Login date and time, pages viewed, search queries and products viewed or added to a cart;',
                            'Referring and exit pages, approximate location based on IP address and click, session and navigation information;',
                            'Error, security and activity logs, cookie and analytics information.',
                        ],
                        'after' => 'This information helps us operate the Platform, understand usage, improve performance and protect TexMela against fraud, misuse and security threats.',
                    ],
                    [
                        'title' => '2.8 Information received from third parties',
                        'body' => 'We may receive information from:',
                        'items' => [
                            'Payment gateways and banks;',
                            'Login or authentication providers;',
                            'KYC and identity-verification providers;',
                            'Analytics, advertising, fraud-prevention and cybersecurity providers;',
                            'Buyers and Sellers involved in a transaction;',
                            'Government, regulatory or law-enforcement authorities; and',
                            'Publicly available sources, where legally permitted.',
                        ],
                    ],
                    [
                        'title' => '3. How we use your information',
                        'body' => 'We may use personal information to:',
                        'items' => [
                            'Create and manage user accounts and verify email addresses or mobile numbers;',
                            'Review and approve Seller accounts and verify identity, business or tax details;',
                            'Display Seller profiles and product listings;',
                            'Process purchases, payments, commissions, refunds, disputes, chargebacks and payouts;',
                            'Provide purchased designs and download access, generate invoices and maintain transaction records;',
                            'Provide customer support and send account, order, payment and security notifications;',
                            'Detect and prevent fraud, misuse and unauthorised access;',
                            'Enforce our Terms and Conditions and marketplace policies;',
                            'Investigate intellectual-property complaints and maintain marketplace safety and design authenticity;',
                            'Improve website features, performance, user experience, search and recommendations;',
                            'Send offers or marketing communications where consent is obtained or otherwise permitted;',
                            'Meet tax, accounting, legal and regulatory obligations and establish, exercise or defend legal claims; and',
                            'Protect the rights, safety and property of TexMela, its users and others.',
                        ],
                        'after' => 'We will not use personal information for an unrelated purpose without providing appropriate notice or obtaining consent where required.',
                    ],
                    [
                        'title' => '4. Consent and lawful processing',
                        'paragraphs' => [
                            'Where consent is required, we will request it in clear and understandable language. You may withdraw consent by updating account or communication preferences, using an unsubscribe link in a marketing email, contacting us or requesting deletion or closure of your account.',
                            'Withdrawal of consent will not affect processing that took place before withdrawal. Certain information may still be processed or retained where necessary to complete an existing purchase, payout or transaction, comply with tax, accounting or legal requirements, resolve a dispute or chargeback, prevent fraud, establish or defend legal claims, or enforce our agreements and policies.',
                        ],
                    ],
                    [
                        'title' => '5. Cookies and similar technologies',
                        'paragraphs' => [
                            'TexMela may use cookies, pixels, local storage and similar technologies. Necessary cookies support login, authentication, account security, shopping cart functionality, checkout, payment processing, session management, fraud prevention and privacy preferences.',
                            'Analytics cookies help us understand how users find TexMela, which pages and designs are viewed, how users navigate the website, website errors and performance, and general usage and conversion patterns. Preference cookies may remember language, currency, region, login, display and account settings. Where used and permitted, advertising cookies may help us measure campaigns and show relevant promotions.',
                            'You can manage cookies through your browser settings or a cookie preference tool available on TexMela. Disabling necessary cookies may prevent certain Platform features from working properly.',
                        ],
                    ],
                    [
                        'title' => '6. How we share information',
                        'paragraphs' => [
                            'We may share limited personal information with authorised service providers for website and cloud hosting, file and database storage, content delivery, payment processing, Seller payouts, KYC and identity verification, email and SMS services, customer support, analytics, fraud prevention, cybersecurity, accounting and legal support. These providers may process information only for authorised purposes and subject to applicable safeguards.',
                            'To facilitate marketplace transactions, limited information may be shared between relevant Buyers and Sellers. A Seller may receive information relating to the purchased design, order status, transaction reference or Buyer support request. Buyers may see the Seller’s public profile, store information and product details. We do not intend to disclose a Buyer’s complete payment credentials to Sellers.',
                            'We may disclose information where reasonably necessary to comply with law or legal process, respond to a court, government or regulatory request, investigate fraud, infringement or illegal activity, protect TexMela and its users, enforce our Terms and Conditions, or establish or defend legal rights.',
                            'If TexMela is involved in a merger, acquisition, restructuring, financing, asset sale or transfer of business, relevant information may be transferred as part of that transaction subject to appropriate protections. We may share information for another purpose where you have specifically authorised us to do so.',
                        ],
                    ],
                    [
                        'title' => '7. Sale of personal information',
                        'paragraphs' => [
                            'TexMela does not sell or rent users’ personal information to third parties in exchange for money. If our practices change, we will update this Privacy Policy and provide any choices required under applicable law.',
                        ],
                    ],
                    [
                        'title' => '8. Public information and marketplace visibility',
                        'body' => 'Information intentionally included in the following areas may be visible to the public:',
                        'items' => [
                            'Seller profile, store name and profile image;',
                            'Product listings, design previews and product descriptions;',
                            'Ratings, reviews and public comments; and',
                            'Seller location, if displayed.',
                        ],
                        'after' => 'Search engines may index publicly available pages. Removing information from TexMela may not immediately remove copies already indexed or cached by search engines or third-party services.',
                    ],
                    [
                        'title' => '9. Data retention',
                        'paragraphs' => [
                            'We retain personal information only for as long as reasonably necessary for the purpose for which it was collected or as required by law. Retention periods may depend on whether your account remains active, the status of purchases, sales or payouts, tax and accounting requirements, refund and chargeback periods, fraud-prevention requirements, copyright disputes, legal claims, regulatory obligations and security or backup cycles.',
                            'After an account is deleted, certain information may continue to be retained where legally required or necessary for fraud prevention, transaction records, dispute resolution or enforcement of our agreements. Information remaining in backups may be deleted according to our standard backup retention cycle.',
                        ],
                    ],
                    [
                        'title' => '10. Data security',
                        'body' => 'TexMela uses reasonable technical and organisational safeguards designed to protect personal information, including where appropriate:',
                        'items' => [
                            'Encryption in transit;',
                            'Secure password hashing;',
                            'Role-based access controls and restricted administrative access;',
                            'Security monitoring and activity logs;',
                            'Secure hosting and backups;',
                            'Payment processing through authorised providers; and',
                            'Regular updates and vulnerability management.',
                        ],
                        'after' => 'No website, database or online transmission is completely secure. Users are responsible for maintaining the confidentiality of their account credentials and should notify us immediately if they suspect unauthorised access. Where required by applicable law, we will notify affected users and relevant authorities of qualifying personal data breaches.',
                    ],
                    [
                        'title' => '11. International data transfers',
                        'paragraphs' => [
                            'TexMela or its service providers may process or store information in countries other than the country where you live. Where international transfers take place, we will use reasonable contractual, technical and organisational safeguards and comply with applicable restrictions on cross-border data transfers.',
                        ],
                    ],
                    [
                        'title' => '12. Your privacy rights',
                        'body' => 'Subject to applicable law, you may have the right to:',
                        'items' => [
                            'Request information about personal data being processed;',
                            'Access a summary of your personal information;',
                            'Correct inaccurate or misleading information and complete incomplete information;',
                            'Update outdated information or request deletion of personal information;',
                            'Withdraw consent and manage marketing preferences;',
                            'Raise a grievance regarding data processing;',
                            'Nominate another individual to exercise applicable rights in the event of death or incapacity;',
                            'Request information about relevant third parties with whom data has been shared, where required by law; and',
                            'Submit a complaint to the appropriate data-protection authority after using TexMela’s grievance process.',
                        ],
                        'after' => 'To protect users, we may verify your identity before completing a privacy request. We may decline or limit a request where permitted or required by law, including where information must be retained for an existing transaction, legal obligation, fraud investigation, dispute or legal claim.',
                    ],
                    [
                        'title' => '13. Account closure and data deletion',
                        'paragraphs' => [
                            'You may request account closure by using an available account setting or contacting us. Before closing an account, we may require completion of pending purchases or downloads, settlement of Seller commissions or payouts, resolution of disputes or chargebacks and verification of the account holder’s identity.',
                            'Account closure may permanently remove access to purchase history, saved items, Seller listings and digital downloads. Users should download permitted purchased files and payout records before requesting closure. Deletion of an account does not automatically remove information we are legally required or permitted to retain.',
                        ],
                    ],
                    [
                        'title' => '14. Marketing communications',
                        'paragraphs' => [
                            'Where permitted, we may send product and design recommendations, marketplace updates, offers and discount information, Seller opportunities, newsletters and promotional campaigns. You may opt out of promotional emails by using the unsubscribe link or contacting us.',
                            'Even after opting out of marketing, we may continue sending essential service communications relating to your account, purchases, payments, payouts, security or policy changes.',
                        ],
                    ],
                    [
                        'title' => '15. Children’s privacy',
                        'paragraphs' => [
                            'TexMela is not intended for individuals under 18 years of age. We do not knowingly permit children to independently create Buyer or Seller accounts or knowingly collect personal information from children without legally valid parental or guardian consent.',
                            'If you believe that a child has provided personal information to TexMela, please contact us so that we can review and delete the information where appropriate.',
                        ],
                    ],
                    [
                        'title' => '16. Third-party links and services',
                        'paragraphs' => [
                            'TexMela may contain links to third-party websites, payment gateways, social platforms or external services. We are not responsible for the privacy, security or content practices of those third parties. Users should review their respective privacy policies before providing information.',
                        ],
                    ],
                    [
                        'title' => '17. Changes to this Privacy Policy',
                        'paragraphs' => [
                            'We may update this Privacy Policy to reflect changes in Platform features, payment or Seller processes, service providers, security practices or applicable laws and regulations. The revised version will be published on TexMela with an updated Last Updated date.',
                            'Where a change materially affects your rights or the way we use personal information, we may provide additional notice through email, account notification or a website announcement.',
                        ],
                    ],
                    [
                        'title' => '18. Grievance and privacy contact',
                        'paragraphs' => [
                            'For questions, complaints, correction requests, account deletion requests or other privacy concerns, contact support@texmela.com.',
                            'For formal legal, copyright or data-protection notices, contact contact@texmela.com. Please include your name, account email, relevant URL or order reference and a clear description of your request.',
                            'TexMela is operated by Picode, Surat, Gujarat, India.',
                        ],
                    ],
                ],
            ],
            'licensing' => [
                'eyebrow' => 'TEXMELA LICENSING',
                'title' => 'Licensing & usage.',
                'intro' => 'Your purchase gives you a clear, practical licence to use the embroidery file while the original creator keeps ownership of the design.',
                'sections' => [
                    [
                        'title' => 'What your purchase includes',
                        'body' => 'After a successful payment, you may download the purchased digital file and use it to create finished physical products for yourself or for your customers, unless the listing says otherwise.',
                    ],
                    [
                        'title' => 'What you may not do',
                        'items' => [
                            'Resell, share, gift, sublicense or redistribute the original digital file.',
                            'Upload the file to a file-sharing service, marketplace, group or public download page.',
                            'Claim the digital design as your own or remove the creator attribution from the listing.',
                            'Bundle the raw file with another digital product or make it available for download with a physical product.',
                        ],
                    ],
                    [
                        'title' => 'Physical products and commercial use',
                        'body' => 'You may sell physical items made with the file, including embroidered garments, home goods and accessories. The licence covers the finished physical item only, not the source file. A stricter licence shown on a specific listing will apply to that design.',
                    ],
                    [
                        'title' => 'Creator ownership',
                        'body' => 'The vendor retains copyright and all intellectual-property rights in the design. Buying a file does not transfer copyright or give permission to modify and redistribute the digital source as a new product.',
                    ],
                    [
                        'title' => 'Copyright and reporting',
                        'body' => 'Only upload work you own or are authorised to sell. If you believe a listing infringes your rights, email support@texmela.com with the listing URL, order details and evidence so our team can review it.',
                    ],
                    [
                        'title' => 'Downloads and backups',
                        'body' => 'Downloads become available after payment is successfully confirmed. Keep a personal backup of files you purchase. If a download is missing or corrupted, contact support with your order number and we will investigate.',
                    ],
                    [
                        'title' => 'Questions',
                        'body' => 'support@texmela.com',
                    ],
                ],
            ],            'refund-policy' => [
                'eyebrow' => 'PAYMENT SUPPORT',
                'title' => 'Refund policy.',
                'intro' => 'Digital files are delivered immediately, so every request is reviewed carefully and fairly.',
                'sections' => [
                    ['title' => 'When to contact us', 'body' => 'Contact support if a payment was captured but a download is unavailable, a file is corrupted, or the wrong transaction was charged. Include your order number.'],
                    ['title' => 'Review process', 'body' => 'We verify the payment and download history before approving a refund. Approved refunds are sent through the original payment method when the gateway supports it.'],
                    ['title' => 'Vendor earnings', 'body' => 'When a refund is approved, the related vendor and marketplace ledger entries are reconciled so balances and financial history remain accurate.'],
                ],
            ],
            'contact' => [
                'eyebrow' => 'WE ARE HERE TO HELP',
                'title' => 'Talk to our team.',
                'intro' => 'Questions about a design, payment, KYC review or payout? Send us the details and we will route it to the right team.',
                'sections' => [
                    ['title' => 'Buyer support', 'body' => 'For payment or download help, include your order number and the email used at checkout.'],
                    ['title' => 'Vendor support', 'body' => 'For KYC, design review or withdrawal questions, include your store name and the relevant submission or request status.'],
                    ['title' => 'Email', 'body' => 'support@texmela.com'],
                ],
            ],
        ];

        abort_unless(isset($pages[$page]), 404);

        return Inertia::render('InfoPage', ['page' => [...$pages[$page], 'slug' => $page]]);
    }
}
