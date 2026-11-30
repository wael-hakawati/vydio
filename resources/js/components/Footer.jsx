import React from 'react';
import { BrandLogo } from './BrandLogo';

export function Footer({ siteName, organizationName, locale, t, onNavigate }) {
    const year = new Date().getFullYear();

    const toolLinks = [
        { slug: 'youtube-video-tool', label: t.nav.youtube },
        { slug: 'instagram-video-tool', label: t.nav.instagram },
        { slug: 'facebook-video-tool', label: t.nav.facebook },
    ];

    const legalLinks = [
        { slug: 'privacy-policy', label: locale === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' },
        { slug: 'terms-of-service', label: locale === 'ar' ? 'شروط الاستخدام' : 'Terms of Service' },
        { slug: 'copyright-policy', label: locale === 'ar' ? 'سياسة حقوق النشر' : 'Copyright Policy' },
        { slug: 'dmca', label: locale === 'ar' ? 'طلبات إزالة DMCA' : 'DMCA / Removal Requests' },
        { slug: 'acceptable-use-policy', label: locale === 'ar' ? 'سياسة الاستخدام المقبول' : 'Acceptable Use Policy' },
    ];

    const companyLinks = [
        { slug: 'about-us', label: t.nav.about },
        { slug: 'contact-us', label: t.nav.contact },
    ];

    const makeHref = (slug) => (locale === 'ar' ? `/ar/${slug}` : `/${slug}`);

    return (
        <footer className="mt-20 border-t border-slate-200 bg-white">
            <div className="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div className="grid gap-10 md:grid-cols-4">
                    <div className="md:col-span-1">
                        <BrandLogo siteName={siteName} size="sm" />
                        <p className="mt-3 text-sm leading-relaxed text-slate-600">
                            {t.footer.description}
                        </p>
                    </div>

                    <div>
                        <h3 className="text-xs font-semibold uppercase tracking-wider text-navy-900">
                            {t.footer.toolsHeading}
                        </h3>
                        <ul className="mt-3 space-y-2.5 text-sm">
                            {toolLinks.map((item) => (
                                <li key={item.slug}>
                                    <a
                                        href={makeHref(item.slug)}
                                        onClick={(e) => {
                                            e.preventDefault();
                                            onNavigate(item.slug);
                                        }}
                                        className="text-slate-600 transition hover:text-brand-600"
                                    >
                                        {item.label}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div>
                        <h3 className="text-xs font-semibold uppercase tracking-wider text-navy-900">
                            {t.footer.legalHeading}
                        </h3>
                        <ul className="mt-3 space-y-2.5 text-sm">
                            {legalLinks.map((item) => (
                                <li key={item.slug}>
                                    <a
                                        href={makeHref(item.slug)}
                                        onClick={(e) => {
                                            e.preventDefault();
                                            onNavigate(item.slug);
                                        }}
                                        className="text-slate-600 transition hover:text-brand-600"
                                    >
                                        {item.label}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div>
                        <h3 className="text-xs font-semibold uppercase tracking-wider text-navy-900">
                            {t.footer.companyHeading}
                        </h3>
                        <ul className="mt-3 space-y-2.5 text-sm">
                            {companyLinks.map((item) => (
                                <li key={item.slug}>
                                    <a
                                        href={makeHref(item.slug)}
                                        onClick={(e) => {
                                            e.preventDefault();
                                            onNavigate(item.slug);
                                        }}
                                        className="text-slate-600 transition hover:text-brand-600"
                                    >
                                        {item.label}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>
                </div>

                <div className="mt-10 flex flex-col items-center justify-between gap-3 border-t border-slate-100 pt-6 text-xs text-slate-500 sm:flex-row">
                    <p>
                        © {year} {organizationName || siteName}. {t.footer.rights}
                    </p>
                    <div className="flex items-center gap-4">
                        <a href="/sitemap.xml" className="hover:text-brand-600">
                            Sitemap
                        </a>
                        <a href="/robots.txt" className="hover:text-brand-600">
                            Robots.txt
                        </a>
                    </div>
                </div>
            </div>
        </footer>
    );
}
