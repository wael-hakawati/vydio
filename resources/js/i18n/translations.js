export const translations = {
    en: {
        nav: {
            home: 'Home',
            youtube: 'YouTube Tool',
            instagram: 'Instagram Tool',
            facebook: 'Facebook Tool',
            about: 'About',
            contact: 'Contact',
            dmca: 'DMCA',
            switchLang: 'العربية',
        },
        hero: {
            badge: 'Compliant Video URL Inspector & Media Platform',
            headline: 'Inspect Video Links & Platform Permissions Instantly',
            subheadline:
                'Validate URLs, retrieve authorized metadata, and check official download capabilities across YouTube, Instagram, and Facebook — built for speed, security, and full copyright compliance.',
            inputLabel: 'Video URL',
            inputPlaceholder: 'Paste a YouTube, Instagram, or Facebook video URL...',
            actionButton: 'Inspect URL',
            inspecting: 'Inspecting...',
            supportedLabel: 'Supported Platforms',
            complianceNote:
                'Vydio never bypasses DRM, login walls, or platform Terms of Service. Downloads are only enabled when explicitly permitted by the provider and authorized by the rights holder.',
        },
        result: {
            provider: 'Platform',
            status: 'Status',
            mediaId: 'Media ID',
            canonicalUrl: 'Normalized URL',
            metadataTitle: 'Authorized Metadata',
            author: 'Creator / Channel',
            capabilitiesTitle: 'Platform Capability & Compliance',
            downloadPermitted: 'Authorized Download Enabled',
            downloadDisabled: 'Direct Download Disabled (Policy Protected)',
            formatsTitle: 'Available Formats & Outputs',
            downloadAction: 'Request Authorized Download',
            readOnly: 'Metadata Only',
            copyUrl: 'Copy Normalized URL',
            copied: 'Copied!',
        },
        howTo: {
            eyebrow: 'Simple 3-Step Workflow',
            title: 'How Vydio Works',
            subtitle: 'Designed to be effortless, transparent, and secure from the very first click.',
            steps: [
                {
                    title: '1. Paste a Video Link',
                    description: 'Copy any link from YouTube, Instagram, or Facebook and paste it into the inspector input above.',
                },
                {
                    title: '2. Security & Domain Verification',
                    description: 'Vydio validates the URL against strict provider allowlists and blocks unsafe or internal network targets.',
                },
                {
                    title: '3. View Metadata & Permissions',
                    description: 'Review authorized metadata, format information, and transparent platform download compliance rules.',
                },
            ],
        },
        features: {
            eyebrow: 'Platform Architecture',
            title: 'Built Like a Modern SaaS Platform',
            subtitle: 'Lightweight, modular, and engineered with security and legal compliance at its core.',
            items: [
                {
                    title: 'Modular Provider Engine',
                    description: 'YouTube, Instagram, and Facebook run as independent provider modules that can be enabled or disabled anytime.',
                },
                {
                    title: 'SSRF & DNS Rebinding Guard',
                    description: 'Blocks localhost, private IP ranges, non-standard ports, and internal network targets before outbound requests.',
                },
                {
                    title: 'Authorized Metadata Only',
                    description: 'Retrieves official oEmbed metadata when available without scraping private accounts or bypassing login controls.',
                },
                {
                    title: 'Zero Permanent Media Storage',
                    description: 'Vydio never archives or permanently stores video files on application servers; temporary artifacts auto-expire.',
                },
                {
                    title: 'Multilingual & Full RTL Support',
                    description: 'Seamless English and Arabic interfaces with proper right-to-left typography, localized SEO, and hreflang tags.',
                },
                {
                    title: 'Transparent Copyright Compliance',
                    description: 'Clear explanations whenever downloads are unsupported, paired with a dedicated DMCA takedown request workflow.',
                },
            ],
        },
        faq: {
            eyebrow: 'Frequently Asked Questions',
            title: 'Clear Answers About Vydio',
            items: [
                {
                    q: 'Why are YouTube downloads disabled by default?',
                    a: 'YouTube’s Terms of Service prohibit unauthorized third-party downloading. Vydio strictly respects platform terms and copyright law, keeping YouTube downloads disabled unless an official, authorized download mechanism is configured.',
                },
                {
                    q: 'What does Vydio do when I paste a video URL?',
                    a: 'Vydio validates the URL syntax and domain against strict allowlists, performs SSRF security checks, identifies the platform provider, retrieves authorized public metadata where permitted (such as official YouTube oEmbed), and displays the provider’s capability status.',
                },
                {
                    q: 'Does Vydio store any videos on its servers?',
                    a: 'No. Vydio never permanently stores video or audio files. If an authorized provider integration processes temporary files, they are served through short-lived links and automatically purged.',
                },
                {
                    q: 'Can I inspect private Instagram or Facebook videos?',
                    a: 'No. Vydio never bypasses authentication walls, privacy settings, or DRM protections. Access to restricted media requires official Meta Graph API authorization from the content owner.',
                },
                {
                    q: 'How do copyright owners submit a removal request?',
                    a: 'Rights holders can submit a formal notice at any time using our DMCA & Copyright Removal Requests page. Every submission receives a tracking reference code for prompt compliance review.',
                },
            ],
        },
        footer: {
            description:
                'A lightweight, secure, and compliance-first video URL inspection and authorized media tools platform.',
            toolsHeading: 'Platform Tools',
            legalHeading: 'Legal & Compliance',
            companyHeading: 'Company',
            rights: 'All rights reserved.',
            advertisement: 'Advertisement',
        },
        forms: {
            dmcaTitle: 'Submit a DMCA / Copyright Removal Notice',
            dmcaSubtitle: 'Provide accurate details so our compliance team can review your request promptly.',
            claimantName: 'Full Legal Name',
            claimantEmail: 'Email Address',
            organization: 'Organization / Rights Holder (Optional)',
            targetUrl: 'Target URL in Question',
            workDescription: 'Description of Copyrighted Work & Basis of Claim',
            goodFaith: 'I have a good-faith belief that the disputed use is not authorized by the copyright owner, its agent, or the law.',
            accuracy: 'I declare that the information in this notice is accurate and that I am the copyright owner or authorized to act on the owner’s behalf.',
            signature: 'Electronic Signature (Type your full name)',
            submitDmca: 'Submit Copyright Notice',
            contactTitle: 'Send Us a Message',
            contactName: 'Your Name',
            contactEmail: 'Your Email',
            contactSubject: 'Subject',
            contactMessage: 'Message',
            submitContact: 'Send Message',
            submitting: 'Submitting...',
            homeBreadcrumb: 'Home',
        },
    },
    ar: {
        nav: {
            home: 'الرئيسية',
            youtube: 'أداة يوتيوب',
            instagram: 'أداة إنستغرام',
            facebook: 'أداة فيسبوك',
            about: 'عن المنصة',
            contact: 'اتصل بنا',
            dmca: 'حقوق النشر DMCA',
            switchLang: 'English',
        },
        hero: {
            badge: 'منصة فحص روابط الفيديو المتوافقة مع السياسات',
            headline: 'افحص روابط الفيديو وصلاحيات المنصات فوراً',
            subheadline:
                'تحقق من صحة الروابط، واستعرض البيانات الوصفية المصرح بها، واطلع على حالة التنزيل الرسمية لمنصات يوتيوب وإنستغرام وفيسبوك — بسرعة وأمان وامتثال كامل لحقوق النشر.',
            inputLabel: 'رابط الفيديو',
            inputPlaceholder: 'الصق رابط فيديو من يوتيوب أو إنستغرام أو فيسبوك...',
            actionButton: 'فحص الرابط',
            inspecting: 'جاري الفحص...',
            supportedLabel: 'المنصات المدعومة',
            complianceNote:
                'لا تتجاوز فيدو أبداً أنظمة الحماية (DRM) أو قيود تسجيل الدخول أو شروط خدمة المنصات. لا يُفعّل التنزيل إلا عندما تسمح المنصة بذلك صراحة وبإذن صاحب الحقوق.',
        },
        result: {
            provider: 'المنصة',
            status: 'الحالة',
            mediaId: 'معرف الوسائط',
            canonicalUrl: 'الرابط الموحد',
            metadataTitle: 'البيانات الوصفية المصرح بها',
            author: 'القناة / المنشئ',
            capabilitiesTitle: 'صلاحيات المنصة والامتثال',
            downloadPermitted: 'التنزيل المصرح به مفعل',
            downloadDisabled: 'التنزيل المباشر معطل (حماية السياسات)',
            formatsTitle: 'الصيغ والمخرجات المتاحة',
            downloadAction: 'طلب تنزيل مصرح به',
            readOnly: 'بيانات وصفية فقط',
            copyUrl: 'نسخ الرابط الموحد',
            copied: 'تم النسخ!',
        },
        howTo: {
            eyebrow: 'ثلاث خطوات بسيطة',
            title: 'كيف تعمل منصة فيدو؟',
            subtitle: 'تجربة سريعة وواضحة وآمنة منذ اللحظة الأولى.',
            steps: [
                {
                    title: '1. الصق رابط الفيديو',
                    description: 'انسخ أي رابط من يوتيوب أو إنستغرام أو فيسبوك والصقه في حقل الفحص أعلاه.',
                },
                {
                    title: '2. التحقق الأمني وفحص النطاق',
                    description: 'تتحقق فيدو من صحة الرابط وفق قوائم النطاقات المسموحة وتحظر أي عناوين داخلية أو غير آمنة.',
                },
                {
                    title: '3. استعراض البيانات والصلاحيات',
                    description: 'شاهد البيانات الوصفية المصرح بها وتفاصيل الصيغ وسياسات التنزيل الخاصة بالمنصة بوضوح تام.',
                },
            ],
        },
        features: {
            eyebrow: 'بنية المنصة',
            title: 'مصممة بمعايير منصات SaaS الاحترافية',
            subtitle: 'خفيفة، معيارية، ومبنية على الأمان والامتثال القانوني منذ السطر الأول.',
            items: [
                {
                    title: 'معمارية مزودين معيارية',
                    description: 'تعمل تكاملات يوتيوب وإنستغرام وفيسبوك كوحدات مستقلة يمكن تفعيلها أو تعطيلها من لوحة التحكم.',
                },
                {
                    title: 'حماية SSRF ومنع إعادة ربط DNS',
                    description: 'حظر تلقائي لعناوين localhost وعناوين IP الخاصة والمنافذ غير القياسية قبل أي اتصال خارجي.',
                },
                {
                    title: 'بيانات وصفية مصرح بها فقط',
                    description: 'استرداد بيانات oEmbed الرسمية عند توفرها دون كشط الحسابات الخاصة أو تجاوز تسجيل الدخول.',
                },
                {
                    title: 'عدم تخزين ملفات الفيديو نهائياً',
                    description: 'لا تخزن فيدو ملفات الفيديو بشكل دائم على الخوادم، وتُحذف أي ملفات معالجة مؤقتة تلقائياً.',
                },
                {
                    title: 'دعم كامل للغتين العربية والإنجليزية',
                    description: 'واجهة عربية أصيلة باتجاه RTL كامل، مع وسوم SEO وروابط hreflang لكلتا اللغتين.',
                },
                {
                    title: 'شفافية وامتثال لحقوق النشر',
                    description: 'توضيحات صريحة عند عدم توفر التنزيل، مع نظام مخصص لتقديم ومراجعة طلبات DMCA.',
                },
            ],
        },
        faq: {
            eyebrow: 'الأسئلة الشائعة',
            title: 'إجابات واضحة حول فيدو',
            items: [
                {
                    q: 'لماذا يكون تنزيل فيديوهات يوتيوب معطلاً افتراضياً؟',
                    a: 'تمنع شروط خدمة يوتيوب تنزيل الفيديوهات عبر أطراف ثالثة بدون تصريح. تلتزم فيدو بهذه الشروط وتُبقي تنزيل يوتيوب معطلاً ما لم تتوفر آلية رسمية ومصرح بها.',
                },
                {
                    q: 'ماذا تفعل فيدو عند لصق رابط فيديو؟',
                    a: 'تتحقق فيدو من بنية الرابط والنطاق المسموح وتجري فحوصات أمان SSRF، ثم تتعرف على المنصة وتستعرض البيانات الوصفية المصرح بها (مثل oEmbed) وحالة الصلاحيات.',
                },
                {
                    q: 'هل تخزن فيدو الفيديوهات على خوادمها؟',
                    a: 'لا، لا تقوم فيدو بتخزين ملفات الفيديو أو الصوت بشكل دائم على الخوادم.',
                },
                {
                    q: 'هل يمكن فحص فيديوهات إنستغرام أو فيسبوك الخاصة؟',
                    a: 'لا، لا تتجاوز فيدو قيود تسجيل الدخول أو إعدادات الخصوصية أو أنظمة DRM. يتطلب الوصول للمحتوى المحمي تفويضاً رسمياً عبر Meta Graph API من مالك المحتوى.',
                },
                {
                    q: 'كيف يمكن لأصحاب الحقوق تقديم طلب إزالة؟',
                    a: 'يمكن تقديم إشعار رسمي في أي وقت عبر صفحة طلبات إزالة حقوق النشر (DMCA)، مع إصدار رقم مرجعي فوري للمتابعة.',
                },
            ],
        },
        footer: {
            description: 'منصة خفيفة وآمنة ومتوافقة مع السياسات لفحص روابط الفيديو وأدوات الوسائط المصرح بها.',
            toolsHeading: 'أدوات المنصات',
            legalHeading: 'الصفحات القانونية والامتثال',
            companyHeading: 'عن المنصة',
            rights: 'جميع الحقوق محفوظة.',
            advertisement: 'إعلان',
        },
        forms: {
            dmcaTitle: 'تقديم إشعار حقوق النشر / طلب إزالة DMCA',
            dmcaSubtitle: 'يرجى تزويدنا ببيانات دقيقة ليتمكن فريق الامتثال من مراجعة طلبك بسرعة.',
            claimantName: 'الاسم القانوني الكامل',
            claimantEmail: 'البريد الإلكتروني',
            organization: 'المؤسسة / صاحب الحقوق (اختياري)',
            targetUrl: 'الرابط المعني بالبلاغ',
            workDescription: 'وصف العمل المحمي بحقوق النشر وتفاصيل المطالبة',
            goodFaith: 'أقر بحسن نية أن الاستخدام محل النزاع غير مصرح به من قبل مالك حقوق النشر أو وكيله أو القانون.',
            accuracy: 'أقر بأن المعلومات الواردة في هذا الإشعار دقيقة وأنني مالك الحقوق أو مفوض بالنيابة عنه.',
            signature: 'التوقيع الإلكتروني (اكتب اسمك الكامل)',
            submitDmca: 'إرسال إشعار حقوق النشر',
            contactTitle: 'أرسل لنا رسالة',
            contactName: 'الاسم',
            contactEmail: 'البريد الإلكتروني',
            contactSubject: 'الموضوع',
            contactMessage: 'الرسالة',
            submitContact: 'إرسال الرسالة',
            submitting: 'جاري الإرسال...',
            homeBreadcrumb: 'الرئيسية',
        },
    },
};
