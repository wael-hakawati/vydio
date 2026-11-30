import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import '../css/app.css';
import { translations } from './i18n/translations';
import { api } from './lib/api';
import { Navbar } from './components/Navbar';
import { Footer } from './components/Footer';
import { HomePage } from './pages/HomePage';
import { ContentPage } from './pages/ContentPage';
import { AdminDashboard } from './pages/AdminDashboard';

function parseRoute(pathname) {
    const clean = pathname.replace(/\/+$/, '') || '/';
    if (clean === '/admin' || clean.startsWith('/admin/')) {
        return { isAdmin: true, locale: 'en', slug: '' };
    }
    if (clean === '/ar') {
        return { isAdmin: false, locale: 'ar', slug: '' };
    }
    if (clean.startsWith('/ar/')) {
        return { isAdmin: false, locale: 'ar', slug: clean.slice(4) };
    }
    if (clean === '/') {
        return { isAdmin: false, locale: 'en', slug: '' };
    }
    return { isAdmin: false, locale: 'en', slug: clean.slice(1) };
}

function getInitialData() {
    const el = document.getElementById('vydio-initial-data');
    if (!el) return null;
    try {
        return JSON.parse(el.textContent || '{}');
    } catch {
        return null;
    }
}

function App() {
    const initial = getInitialData();
    const initialRoute = parseRoute(window.location.pathname);

    const [route, setRoute] = useState(initialRoute);
    const [settings, setSettings] = useState(initial?.settings || {});
    const [providers, setProviders] = useState(initial?.providers || []);
    const [currentPage, setCurrentPage] = useState(initial?.currentPage || null);
    const [loadingPage, setLoadingPage] = useState(false);

    useEffect(() => {
        const handlePop = () => {
            const next = parseRoute(window.location.pathname);
            setRoute(next);
        };
        window.addEventListener('popstate', handlePop);
        return () => window.removeEventListener('popstate', handlePop);
    }, []);

    useEffect(() => {
        if (route.isAdmin) {
            document.documentElement.lang = 'en';
            document.documentElement.dir = 'ltr';
            return;
        }

        document.documentElement.lang = route.locale;
        document.documentElement.dir = route.locale === 'ar' ? 'rtl' : 'ltr';

        // Refresh localized bootstrap & page content on client navigation
        api.get('/bootstrap', { params: { lang: route.locale } })
            .then(({ data }) => {
                setSettings(data.settings);
                setProviders(data.providers);
            })
            .catch(() => {});

        if (!route.slug) {
            setCurrentPage(null);
            const title =
                route.locale === 'ar'
                    ? settings?.seo?.home_title_ar
                    : settings?.seo?.home_title_en;
            if (title) document.title = title;
            return;
        }

        setLoadingPage(true);
        api.get(`/pages/${route.slug}`, { params: { lang: route.locale } })
            .then(({ data }) => {
                setCurrentPage(data.page);
                if (data.page?.meta_title) {
                    document.title = data.page.meta_title;
                }
            })
            .catch(() => setCurrentPage(null))
            .finally(() => setLoadingPage(false));
    }, [route.isAdmin, route.locale, route.slug]);

    if (route.isAdmin) {
        return <AdminDashboard />;
    }

    const locale = route.locale === 'ar' ? 'ar' : 'en';
    const t = translations[locale];
    const siteName = settings?.site_name || 'Vydio';

    const navigateTo = (slug, targetLocale = locale) => {
        const path =
            targetLocale === 'ar'
                ? `/ar${slug ? `/${slug}` : ''}`
                : `/${slug}`;
        window.history.pushState({}, '', path);
        setRoute({ isAdmin: false, locale: targetLocale, slug });
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const toggleLocale = () => {
        const nextLocale = locale === 'en' ? 'ar' : 'en';
        navigateTo(route.slug, nextLocale);
    };

    return (
        <div className="flex min-h-screen flex-col bg-slate-50 text-navy-900">
            <Navbar
                siteName={siteName}
                locale={locale}
                t={t}
                currentSlug={route.slug}
                onNavigate={(slug) => navigateTo(slug)}
                onToggleLocale={toggleLocale}
            />

            <main className="flex-1">
                {!route.slug ? (
                    <HomePage
                        locale={locale}
                        t={t}
                        settings={settings}
                        providers={providers}
                    />
                ) : loadingPage ? (
                    <div className="mx-auto max-w-4xl px-4 py-16 text-center text-sm text-slate-500">
                        {locale === 'ar' ? 'جاري التحميل...' : 'Loading...'}
                    </div>
                ) : (
                    <ContentPage
                        page={currentPage}
                        locale={locale}
                        t={t}
                        settings={settings}
                        providers={providers}
                        onNavigate={(slug) => navigateTo(slug)}
                    />
                )}
            </main>

            <Footer
                siteName={siteName}
                organizationName={settings?.organization_name}
                locale={locale}
                t={t}
                onNavigate={(slug) => navigateTo(slug)}
            />
        </div>
    );
}

const mountEl = document.getElementById('vydio-app');
if (mountEl) {
    createRoot(mountEl).render(<App />);
}
