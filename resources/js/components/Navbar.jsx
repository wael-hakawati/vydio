import React, { useState } from 'react';
import { Globe, Menu, X } from 'lucide-react';
import { BrandLogo } from './BrandLogo';

export function Navbar({ siteName, locale, t, currentSlug, onNavigate, onToggleLocale }) {
    const [mobileOpen, setMobileOpen] = useState(false);

    const links = [
        { slug: '', label: t.nav.home },
        { slug: 'youtube-video-tool', label: t.nav.youtube },
        { slug: 'instagram-video-tool', label: t.nav.instagram },
        { slug: 'facebook-video-tool', label: t.nav.facebook },
        { slug: 'about-us', label: t.nav.about },
        { slug: 'contact-us', label: t.nav.contact },
    ];

    const handleLink = (e, slug) => {
        e.preventDefault();
        setMobileOpen(false);
        onNavigate(slug);
    };

    return (
        <header className="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
            <div className="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
                <a
                    href={locale === 'ar' ? '/ar' : '/'}
                    onClick={(e) => handleLink(e, '')}
                    className="focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 rounded-lg"
                >
                    <BrandLogo siteName={siteName} />
                </a>

                <nav aria-label="Primary" className="hidden items-center gap-1 md:flex">
                    {links.map((item) => {
                        const active = currentSlug === item.slug;
                        const href = locale === 'ar'
                            ? `/ar${item.slug ? `/${item.slug}` : ''}`
                            : `/${item.slug}`;
                        return (
                            <a
                                key={item.slug || 'home'}
                                href={href}
                                onClick={(e) => handleLink(e, item.slug)}
                                className={`rounded-lg px-3 py-2 text-sm font-medium transition-colors ${
                                    active
                                        ? 'bg-brand-50 text-brand-700'
                                        : 'text-slate-600 hover:bg-slate-100 hover:text-navy-900'
                                }`}
                            >
                                {item.label}
                            </a>
                        );
                    })}
                </nav>

                <div className="flex items-center gap-2">
                    <button
                        type="button"
                        onClick={onToggleLocale}
                        className="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-navy-800 shadow-sm transition hover:border-brand-300 hover:text-brand-700"
                    >
                        <Globe className="h-4 w-4 text-brand-600" aria-hidden="true" />
                        <span>{t.nav.switchLang}</span>
                    </button>

                    <button
                        type="button"
                        onClick={() => setMobileOpen((v) => !v)}
                        aria-expanded={mobileOpen}
                        aria-label="Toggle navigation menu"
                        className="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-navy-800 md:hidden"
                    >
                        {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
                    </button>
                </div>
            </div>

            {mobileOpen && (
                <nav
                    aria-label="Mobile"
                    className="border-t border-slate-200 bg-white px-4 py-3 md:hidden"
                >
                    <div className="flex flex-col gap-1">
                        {links.map((item) => {
                            const active = currentSlug === item.slug;
                            return (
                                <a
                                    key={item.slug || 'home'}
                                    href={locale === 'ar' ? `/ar/${item.slug}` : `/${item.slug}`}
                                    onClick={(e) => handleLink(e, item.slug)}
                                    className={`rounded-lg px-3 py-2.5 text-sm font-medium ${
                                        active
                                            ? 'bg-brand-50 text-brand-700'
                                            : 'text-slate-700 hover:bg-slate-100'
                                    }`}
                                >
                                    {item.label}
                                </a>
                            );
                        })}
                    </div>
                </nav>
            )}
        </header>
    );
}
