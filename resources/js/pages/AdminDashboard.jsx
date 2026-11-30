import React, { useEffect, useState } from 'react';
import {
    Activity,
    AlertTriangle,
    BarChart3,
    FileText,
    Globe,
    LogOut,
    Megaphone,
    Settings,
    ShieldAlert,
    Sliders,
} from 'lucide-react';
import { api, extractApiError } from '../lib/api';
import { BrandLogo } from '../components/BrandLogo';

function AdminLogin({ onLoggedIn }) {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);
        try {
            const { data } = await api.post('/admin/login', { email, password });
            onLoggedIn(data.user);
        } catch (err) {
            setError(extractApiError(err, 'Invalid credentials.'));
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="flex min-h-screen items-center justify-center bg-slate-50 px-4">
            <div className="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-lg shadow-slate-900/5">
                <div className="mb-6 flex flex-col items-center text-center">
                    <BrandLogo siteName="Vydio Admin" />
                    <p className="mt-2 text-sm text-slate-500">
                        Sign in with an administrator or editor account.
                    </p>
                </div>

                {error && (
                    <div className="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            Email Address
                        </label>
                        <input
                            type="email"
                            required
                            autoComplete="email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            Password
                        </label>
                        <input
                            type="password"
                            required
                            autoComplete="current-password"
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full rounded-xl bg-brand-600 py-3 text-sm font-semibold text-white shadow-sm hover:bg-brand-700 disabled:opacity-70"
                    >
                        {loading ? 'Signing in...' : 'Sign In'}
                    </button>
                </form>

                <div className="mt-6 text-center">
                    <a href="/" className="text-xs font-medium text-slate-500 hover:text-brand-600">
                        ← Return to Vydio Homepage
                    </a>
                </div>
            </div>
        </div>
    );
}

export function AdminDashboard() {
    const [user, setUser] = useState(null);
    const [checkingAuth, setCheckingAuth] = useState(true);
    const [activeTab, setActiveTab] = useState('overview');
    const [toast, setToast] = useState('');
    const [errorBanner, setErrorBanner] = useState('');

    // Data states
    const [overview, setOverview] = useState(null);
    const [providers, setProviders] = useState([]);
    const [settings, setSettings] = useState(null);
    const [pages, setPages] = useState([]);
    const [selectedPage, setSelectedPage] = useState(null);
    const [logs, setLogs] = useState([]);
    const [logFilter, setLogFilter] = useState({ provider: '', status: '' });
    const [complaints, setComplaints] = useState([]);
    const [messages, setMessages] = useState([]);

    const notify = (msg) => {
        setToast(msg);
        setErrorBanner('');
        setTimeout(() => setToast(''), 3200);
    };

    const fail = (err) => {
        setErrorBanner(extractApiError(err));
    };

    useEffect(() => {
        api.get('/admin/me')
            .then(({ data }) => setUser(data.user))
            .catch(() => setUser(null))
            .finally(() => setCheckingAuth(false));
    }, []);

    useEffect(() => {
        if (!user) return;
        loadTabData(activeTab);
    }, [user, activeTab]);

    const loadTabData = async (tab) => {
        setErrorBanner('');
        try {
            if (tab === 'overview') {
                const { data } = await api.get('/admin/overview');
                setOverview(data);
            } else if (tab === 'providers') {
                const { data } = await api.get('/admin/providers');
                setProviders(data.providers);
            } else if (tab === 'settings' || tab === 'ads') {
                const { data } = await api.get('/admin/settings');
                setSettings(data.settings);
            } else if (tab === 'seo') {
                const [settingsRes, pagesRes] = await Promise.all([
                    api.get('/admin/settings').catch(() => null),
                    api.get('/admin/pages'),
                ]);
                if (settingsRes) setSettings(settingsRes.data.settings);
                setPages(pagesRes.data.pages);
                if (!selectedPage && pagesRes.data.pages.length > 0) {
                    setSelectedPage(pagesRes.data.pages[0]);
                }
            } else if (tab === 'logs') {
                const params = {};
                if (logFilter.provider) params.provider = logFilter.provider;
                if (logFilter.status) params.status = logFilter.status;
                const { data } = await api.get('/admin/logs', { params });
                setLogs(data.data || []);
            } else if (tab === 'compliance') {
                const [cRes, mRes] = await Promise.all([
                    api.get('/admin/complaints'),
                    api.get('/admin/messages'),
                ]);
                setComplaints(cRes.data.complaints);
                setMessages(mRes.data.messages);
            }
        } catch (err) {
            fail(err);
        }
    };

    const handleLogout = async () => {
        await api.post('/admin/logout');
        setUser(null);
    };

    const saveProvider = async (provider) => {
        try {
            const { data } = await api.put(`/admin/providers/${provider.id}`, {
                is_enabled: provider.is_enabled,
                downloads_enabled: provider.downloads_enabled,
                compliance_notice_en: provider.compliance_notice_en,
                compliance_notice_ar: provider.compliance_notice_ar,
            });
            setProviders((prev) => prev.map((p) => (p.id === provider.id ? data.provider : p)));
            notify(`${provider.name} settings saved.`);
        } catch (err) {
            fail(err);
        }
    };

    const saveSettingsSubset = async (subset, label = 'Settings') => {
        try {
            const { data } = await api.put('/admin/settings', subset);
            setSettings(data.settings);
            notify(`${label} saved successfully.`);
        } catch (err) {
            fail(err);
        }
    };

    const saveSelectedPage = async () => {
        if (!selectedPage) return;
        try {
            const { data } = await api.put(`/admin/pages/${selectedPage.id}`, {
                is_published: selectedPage.is_published,
                allow_ads: selectedPage.allow_ads,
                title_en: selectedPage.title_en,
                title_ar: selectedPage.title_ar,
                meta_title_en: selectedPage.meta_title_en,
                meta_title_ar: selectedPage.meta_title_ar,
                meta_description_en: selectedPage.meta_description_en,
                meta_description_ar: selectedPage.meta_description_ar,
                content_en: selectedPage.content_en,
                content_ar: selectedPage.content_ar,
            });
            setPages((prev) => prev.map((p) => (p.id === data.page.id ? data.page : p)));
            setSelectedPage(data.page);
            notify(`Page "${data.page.slug}" updated.`);
        } catch (err) {
            fail(err);
        }
    };

    const updateComplaintStatus = async (complaint, status) => {
        try {
            const { data } = await api.put(`/admin/complaints/${complaint.id}`, {
                status,
                admin_notes: complaint.admin_notes || '',
            });
            setComplaints((prev) =>
                prev.map((c) => (c.id === complaint.id ? data.complaint : c))
            );
            notify(`Complaint ${complaint.reference_code} marked as ${status}.`);
        } catch (err) {
            fail(err);
        }
    };

    if (checkingAuth) {
        return (
            <div className="flex min-h-screen items-center justify-center bg-slate-50 text-sm text-slate-500">
                Loading Vydio Admin...
            </div>
        );
    }

    if (!user) {
        return <AdminLogin onLoggedIn={setUser} />;
    }

    const isAdmin = user.role === 'admin';

    const navItems = [
        { id: 'overview', label: 'Overview', icon: BarChart3, show: true },
        { id: 'providers', label: 'Providers', icon: Sliders, show: isAdmin },
        { id: 'seo', label: 'SEO & Pages', icon: Globe, show: true },
        { id: 'ads', label: 'Advertising', icon: Megaphone, show: isAdmin },
        { id: 'settings', label: 'Website & Limits', icon: Settings, show: isAdmin },
        { id: 'logs', label: 'Request Logs', icon: Activity, show: true },
        { id: 'compliance', label: 'DMCA & Inbox', icon: ShieldAlert, show: true },
    ].filter((i) => i.show);

    const maxDailyTotal = Math.max(
        1,
        ...(overview?.daily || []).map((d) => d.total)
    );

    return (
        <div className="flex min-h-screen bg-slate-50 text-navy-900" dir="ltr">
            {/* Sidebar */}
            <aside className="hidden w-64 shrink-0 border-r border-slate-200 bg-white p-5 lg:flex lg:flex-col">
                <BrandLogo siteName="Vydio Admin" size="sm" />
                <p className="mt-2 text-xs text-slate-500">
                    Signed in as <span className="font-semibold text-navy-800">{user.name}</span> ({user.role})
                </p>

                <nav className="mt-6 flex-1 space-y-1">
                    {navItems.map((item) => {
                        const Icon = item.icon;
                        const active = activeTab === item.id;
                        return (
                            <button
                                key={item.id}
                                type="button"
                                onClick={() => setActiveTab(item.id)}
                                className={`flex w-full items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-sm font-medium transition ${
                                    active
                                        ? 'bg-brand-50 text-brand-700'
                                        : 'text-slate-600 hover:bg-slate-100 hover:text-navy-900'
                                }`}
                            >
                                <Icon className="h-4 w-4" />
                                <span>{item.label}</span>
                            </button>
                        );
                    })}
                </nav>

                <div className="space-y-2 border-t border-slate-100 pt-4">
                    <a
                        href="/"
                        className="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100"
                    >
                        View Public Site ↗
                    </a>
                    <button
                        type="button"
                        onClick={handleLogout}
                        className="flex w-full items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50"
                    >
                        <LogOut className="h-4 w-4" />
                        <span>Sign Out</span>
                    </button>
                </div>
            </aside>

            {/* Main content */}
            <div className="flex-1 overflow-x-hidden">
                {/* Mobile tab bar */}
                <div className="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
                    <BrandLogo siteName="Vydio Admin" size="sm" />
                    <button
                        type="button"
                        onClick={handleLogout}
                        className="text-xs font-semibold text-rose-600"
                    >
                        Sign Out
                    </button>
                </div>
                <div className="flex gap-1 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2 lg:hidden">
                    {navItems.map((item) => (
                        <button
                            key={item.id}
                            type="button"
                            onClick={() => setActiveTab(item.id)}
                            className={`whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-semibold ${
                                activeTab === item.id
                                    ? 'bg-brand-600 text-white'
                                    : 'bg-slate-100 text-slate-700'
                            }`}
                        >
                            {item.label}
                        </button>
                    ))}
                </div>

                <main className="mx-auto max-w-6xl p-5 sm:p-8">
                    {toast && (
                        <div className="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                            {toast}
                        </div>
                    )}
                    {errorBanner && (
                        <div className="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                            {errorBanner}
                        </div>
                    )}

                    {/* OVERVIEW TAB */}
                    {activeTab === 'overview' && overview && (
                        <div className="space-y-6">
                            <h1 className="text-2xl font-bold text-navy-950">Dashboard Overview</h1>

                            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                {[
                                    { label: 'Total Requests', value: overview.summary.total_requests },
                                    { label: 'Successful', value: overview.summary.successful_requests },
                                    { label: 'Policy Unsupported', value: overview.summary.unsupported_requests },
                                    { label: 'Failed / Blocked', value: overview.summary.failed_requests },
                                ].map((kpi) => (
                                    <div
                                        key={kpi.label}
                                        className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                                    >
                                        <p className="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            {kpi.label}
                                        </p>
                                        <p className="mt-2 text-3xl font-extrabold text-navy-950">
                                            {kpi.value}
                                        </p>
                                    </div>
                                ))}
                            </div>

                            {/* Daily 14-day chart */}
                            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <h2 className="text-base font-bold text-navy-900">
                                    Daily Requests (Last 14 Days)
                                </h2>
                                <div className="mt-5 grid h-44 grid-cols-14 items-end gap-2" style={{ gridTemplateColumns: 'repeat(14, minmax(0, 1fr))' }}>
                                    {overview.daily.map((d) => {
                                        const pct = Math.max(4, Math.round((d.total / maxDailyTotal) * 100));
                                        return (
                                            <div key={d.date} className="flex flex-col items-center gap-1">
                                                <span className="text-[10px] font-semibold text-slate-500">
                                                    {d.total}
                                                </span>
                                                <div
                                                    className="w-full rounded-t-md bg-brand-500/85"
                                                    style={{ height: `${pct}%` }}
                                                    title={`${d.date}: ${d.total} requests`}
                                                />
                                                <span className="text-[10px] text-slate-400">
                                                    {d.date.slice(5)}
                                                </span>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>

                            {/* Monthly table */}
                            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <h2 className="text-base font-bold text-navy-900">
                                    Monthly Statistics (Last 6 Months)
                                </h2>
                                <div className="mt-4 overflow-x-auto">
                                    <table className="w-full text-left text-sm">
                                        <thead>
                                            <tr className="border-b border-slate-100 text-xs uppercase text-slate-500">
                                                <th className="py-2">Month</th>
                                                <th className="py-2">Total</th>
                                                <th className="py-2">Successful</th>
                                                <th className="py-2">Other / Failed</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-100">
                                            {overview.monthly.map((m) => (
                                                <tr key={m.month}>
                                                    <td className="py-2.5 font-mono text-xs">{m.month}</td>
                                                    <td className="py-2.5 font-semibold">{m.total}</td>
                                                    <td className="py-2.5 text-emerald-700">{m.successful}</td>
                                                    <td className="py-2.5 text-slate-600">{m.failed}</td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* PROVIDERS TAB */}
                    {activeTab === 'providers' && (
                        <div className="space-y-6">
                            <div>
                                <h1 className="text-2xl font-bold text-navy-950">Provider Management</h1>
                                <p className="mt-1 text-sm text-slate-600">
                                    Enable or disable individual platforms independently. Downloads remain disabled unless an authorized integration is configured.
                                </p>
                            </div>

                            <div className="space-y-4">
                                {providers.map((provider, idx) => (
                                    <div
                                        key={provider.id}
                                        className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                                    >
                                        <div className="flex flex-wrap items-center justify-between gap-4">
                                            <div>
                                                <h2 className="text-lg font-bold text-navy-900">
                                                    {provider.name}
                                                </h2>
                                                <p className="text-xs text-slate-500">
                                                    Allowed domains: {(provider.allowed_domains || []).join(', ')}
                                                </p>
                                            </div>
                                            <div className="flex flex-wrap items-center gap-4 text-sm">
                                                <label className="inline-flex items-center gap-2 font-medium">
                                                    <input
                                                        type="checkbox"
                                                        checked={Boolean(provider.is_enabled)}
                                                        onChange={(e) => {
                                                            const next = [...providers];
                                                            next[idx] = { ...provider, is_enabled: e.target.checked };
                                                            setProviders(next);
                                                        }}
                                                    />
                                                    <span>Provider Enabled</span>
                                                </label>
                                                <label className="inline-flex items-center gap-2 font-medium">
                                                    <input
                                                        type="checkbox"
                                                        checked={Boolean(provider.downloads_enabled)}
                                                        onChange={(e) => {
                                                            const next = [...providers];
                                                            next[idx] = { ...provider, downloads_enabled: e.target.checked };
                                                            setProviders(next);
                                                        }}
                                                    />
                                                    <span>Authorized Downloads</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div className="mt-4 grid gap-4 md:grid-cols-2">
                                            <div>
                                                <label className="mb-1 block text-xs font-semibold text-slate-600">
                                                    Compliance Notice (English)
                                                </label>
                                                <textarea
                                                    rows={3}
                                                    value={provider.compliance_notice_en || ''}
                                                    onChange={(e) => {
                                                        const next = [...providers];
                                                        next[idx] = { ...provider, compliance_notice_en: e.target.value };
                                                        setProviders(next);
                                                    }}
                                                    className="w-full rounded-xl border border-slate-200 p-3 text-xs"
                                                />
                                            </div>
                                            <div>
                                                <label className="mb-1 block text-xs font-semibold text-slate-600">
                                                    Compliance Notice (Arabic)
                                                </label>
                                                <textarea
                                                    rows={3}
                                                    dir="rtl"
                                                    value={provider.compliance_notice_ar || ''}
                                                    onChange={(e) => {
                                                        const next = [...providers];
                                                        next[idx] = { ...provider, compliance_notice_ar: e.target.value };
                                                        setProviders(next);
                                                    }}
                                                    className="w-full rounded-xl border border-slate-200 p-3 text-xs"
                                                />
                                            </div>
                                        </div>

                                        <div className="mt-4 flex justify-end">
                                            <button
                                                type="button"
                                                onClick={() => saveProvider(provider)}
                                                className="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-700"
                                            >
                                                Save {provider.name}
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* SEO & PAGES TAB */}
                    {activeTab === 'seo' && (
                        <div className="space-y-8">
                            <h1 className="text-2xl font-bold text-navy-950">SEO & Content Pages</h1>

                            {isAdmin && settings && (
                                <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                    <h2 className="text-base font-bold text-navy-900">Homepage SEO Metadata</h2>
                                    <div className="mt-4 grid gap-4 md:grid-cols-2">
                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Home Title (EN)</label>
                                            <input
                                                type="text"
                                                value={settings.seo_home_title_en || ''}
                                                onChange={(e) => setSettings({ ...settings, seo_home_title_en: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                            />
                                        </div>
                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Home Title (AR)</label>
                                            <input
                                                type="text"
                                                dir="rtl"
                                                value={settings.seo_home_title_ar || ''}
                                                onChange={(e) => setSettings({ ...settings, seo_home_title_ar: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                            />
                                        </div>
                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Meta Description (EN)</label>
                                            <textarea
                                                rows={2}
                                                value={settings.seo_home_description_en || ''}
                                                onChange={(e) => setSettings({ ...settings, seo_home_description_en: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 p-3 text-sm"
                                            />
                                        </div>
                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Meta Description (AR)</label>
                                            <textarea
                                                rows={2}
                                                dir="rtl"
                                                value={settings.seo_home_description_ar || ''}
                                                onChange={(e) => setSettings({ ...settings, seo_home_description_ar: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 p-3 text-sm"
                                            />
                                        </div>
                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Canonical Base URL</label>
                                            <input
                                                type="url"
                                                value={settings.canonical_base_url || ''}
                                                onChange={(e) => setSettings({ ...settings, canonical_base_url: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                            />
                                        </div>
                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Open Graph Image URL</label>
                                            <input
                                                type="url"
                                                value={settings.seo_og_image_url || ''}
                                                onChange={(e) => setSettings({ ...settings, seo_og_image_url: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                            />
                                        </div>
                                    </div>
                                    <div className="mt-4 flex justify-end">
                                        <button
                                            type="button"
                                            onClick={() =>
                                                saveSettingsSubset(
                                                    {
                                                        seo_home_title_en: settings.seo_home_title_en,
                                                        seo_home_title_ar: settings.seo_home_title_ar,
                                                        seo_home_description_en: settings.seo_home_description_en,
                                                        seo_home_description_ar: settings.seo_home_description_ar,
                                                        canonical_base_url: settings.canonical_base_url,
                                                        seo_og_image_url: settings.seo_og_image_url || null,
                                                    },
                                                    'SEO settings'
                                                )
                                            }
                                            className="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-700"
                                        >
                                            Save Homepage SEO
                                        </button>
                                    </div>
                                </div>
                            )}

                            {/* Editable Legal & SEO Pages */}
                            <div className="grid gap-6 lg:grid-cols-3">
                                <div className="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                                    <h2 className="mb-3 flex items-center gap-2 text-sm font-bold text-navy-900">
                                        <FileText className="h-4 w-4 text-brand-600" />
                                        <span>Editable Pages ({pages.length})</span>
                                    </h2>
                                    <div className="space-y-1">
                                        {pages.map((p) => (
                                            <button
                                                key={p.id}
                                                type="button"
                                                onClick={() => setSelectedPage(p)}
                                                className={`flex w-full items-center justify-between rounded-xl px-3 py-2 text-left text-xs font-medium ${
                                                    selectedPage?.id === p.id
                                                        ? 'bg-brand-50 text-brand-700'
                                                        : 'text-slate-700 hover:bg-slate-100'
                                                }`}
                                            >
                                                <span className="truncate">{p.title_en}</span>
                                                <span className="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] uppercase text-slate-500">
                                                    {p.page_type}
                                                </span>
                                            </button>
                                        ))}
                                    </div>
                                </div>

                                {selectedPage && (
                                    <div className="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                                        <div className="flex flex-wrap items-center justify-between gap-2">
                                            <h3 className="font-bold text-navy-900">/{selectedPage.slug}</h3>
                                            <div className="flex items-center gap-4 text-xs font-semibold">
                                                <label className="inline-flex items-center gap-1.5">
                                                    <input
                                                        type="checkbox"
                                                        checked={Boolean(selectedPage.is_published)}
                                                        onChange={(e) =>
                                                            setSelectedPage({ ...selectedPage, is_published: e.target.checked })
                                                        }
                                                    />
                                                    Published
                                                </label>
                                                <label className="inline-flex items-center gap-1.5">
                                                    <input
                                                        type="checkbox"
                                                        checked={Boolean(selectedPage.allow_ads)}
                                                        disabled={['dmca', 'copyright-policy'].includes(selectedPage.slug)}
                                                        onChange={(e) =>
                                                            setSelectedPage({ ...selectedPage, allow_ads: e.target.checked })
                                                        }
                                                    />
                                                    Allow Ads
                                                </label>
                                            </div>
                                        </div>

                                        <div className="grid gap-3 sm:grid-cols-2">
                                            <input
                                                type="text"
                                                placeholder="Title (EN)"
                                                value={selectedPage.title_en}
                                                onChange={(e) => setSelectedPage({ ...selectedPage, title_en: e.target.value })}
                                                className="rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                            />
                                            <input
                                                type="text"
                                                dir="rtl"
                                                placeholder="Title (AR)"
                                                value={selectedPage.title_ar}
                                                onChange={(e) => setSelectedPage({ ...selectedPage, title_ar: e.target.value })}
                                                className="rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                            />
                                            <input
                                                type="text"
                                                placeholder="Meta Description (EN)"
                                                value={selectedPage.meta_description_en || ''}
                                                onChange={(e) => setSelectedPage({ ...selectedPage, meta_description_en: e.target.value })}
                                                className="rounded-xl border border-slate-200 px-3 py-2 text-xs"
                                            />
                                            <input
                                                type="text"
                                                dir="rtl"
                                                placeholder="Meta Description (AR)"
                                                value={selectedPage.meta_description_ar || ''}
                                                onChange={(e) => setSelectedPage({ ...selectedPage, meta_description_ar: e.target.value })}
                                                className="rounded-xl border border-slate-200 px-3 py-2 text-xs"
                                            />
                                        </div>

                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Content (English)</label>
                                            <textarea
                                                rows={5}
                                                value={selectedPage.content_en}
                                                onChange={(e) => setSelectedPage({ ...selectedPage, content_en: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 p-3 text-xs font-mono"
                                            />
                                        </div>
                                        <div>
                                            <label className="mb-1 block text-xs font-semibold">Content (Arabic)</label>
                                            <textarea
                                                rows={5}
                                                dir="rtl"
                                                value={selectedPage.content_ar}
                                                onChange={(e) => setSelectedPage({ ...selectedPage, content_ar: e.target.value })}
                                                className="w-full rounded-xl border border-slate-200 p-3 text-xs"
                                            />
                                        </div>

                                        <div className="flex justify-end">
                                            <button
                                                type="button"
                                                onClick={saveSelectedPage}
                                                className="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-700"
                                            >
                                                Save Page
                                            </button>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    )}

                    {/* ADVERTISING TAB */}
                    {activeTab === 'ads' && settings && (
                        <div className="space-y-6">
                            <div>
                                <h1 className="text-2xl font-bold text-navy-950">Advertising Management</h1>
                                <p className="mt-1 text-sm text-slate-600">
                                    Disabled by default. Configure Google AdSense or custom slots only on policy-compliant pages.
                                </p>
                            </div>

                            <div className="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs leading-relaxed text-amber-900">
                                <AlertTriangle className="mt-0.5 h-5 w-5 shrink-0 text-amber-600" />
                                <div>
                                    <p className="font-bold">Google Publisher Policies Notice</p>
                                    <p className="mt-1">
                                        Ads are never placed beside or inside action/download buttons, are always clearly labeled as Advertisement, and are automatically disabled on DMCA, Copyright Policy, and Admin pages. Enabling AdSense does not guarantee approval.
                                    </p>
                                </div>
                            </div>

                            <div className="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div className="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                                    <label className="inline-flex items-center gap-2.5 text-sm font-bold text-navy-900">
                                        <input
                                            type="checkbox"
                                            checked={Boolean(settings.ads_enabled)}
                                            onChange={(e) => setSettings({ ...settings, ads_enabled: e.target.checked })}
                                        />
                                        <span>Enable Global Advertising</span>
                                    </label>
                                    <div className="w-full sm:w-72">
                                        <label className="mb-1 block text-xs font-semibold text-slate-600">
                                            Google AdSense Publisher ID
                                        </label>
                                        <input
                                            type="text"
                                            placeholder="ca-pub-1234567890123456"
                                            value={settings.adsense_publisher_id || ''}
                                            onChange={(e) =>
                                                setSettings({ ...settings, adsense_publisher_id: e.target.value })
                                            }
                                            className="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono"
                                        />
                                    </div>
                                </div>

                                {[
                                    { key: 'header', title: 'Header Ad Placement' },
                                    { key: 'homepage', title: 'Homepage Content Ad Placement' },
                                    { key: 'footer', title: 'Footer Ad Placement' },
                                ].map((slot) => (
                                    <div key={slot.key} className="space-y-3 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                                        <label className="inline-flex items-center gap-2 text-sm font-semibold text-navy-900">
                                            <input
                                                type="checkbox"
                                                checked={Boolean(settings[`ads_${slot.key}_enabled`])}
                                                onChange={(e) =>
                                                    setSettings({
                                                        ...settings,
                                                        [`ads_${slot.key}_enabled`]: e.target.checked,
                                                    })
                                                }
                                            />
                                            <span>{slot.title}</span>
                                        </label>
                                        <div className="grid gap-3 sm:grid-cols-2">
                                            <input
                                                type="text"
                                                placeholder="Desktop AdSense Slot ID"
                                                value={settings[`ads_${slot.key}_desktop_slot`] || ''}
                                                onChange={(e) =>
                                                    setSettings({
                                                        ...settings,
                                                        [`ads_${slot.key}_desktop_slot`]: e.target.value,
                                                    })
                                                }
                                                className="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-mono"
                                            />
                                            <input
                                                type="text"
                                                placeholder="Mobile AdSense Slot ID"
                                                value={settings[`ads_${slot.key}_mobile_slot`] || ''}
                                                onChange={(e) =>
                                                    setSettings({
                                                        ...settings,
                                                        [`ads_${slot.key}_mobile_slot`]: e.target.value,
                                                    })
                                                }
                                                className="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-mono"
                                            />
                                        </div>
                                        <textarea
                                            rows={2}
                                            placeholder="Optional Custom Ad HTML Code"
                                            value={settings[`ads_${slot.key}_custom_code`] || ''}
                                            onChange={(e) =>
                                                setSettings({
                                                    ...settings,
                                                    [`ads_${slot.key}_custom_code`]: e.target.value,
                                                })
                                            }
                                            className="w-full rounded-xl border border-slate-200 bg-white p-2.5 text-xs font-mono"
                                        />
                                    </div>
                                ))}

                                <div className="flex justify-end">
                                    <button
                                        type="button"
                                        onClick={() =>
                                            saveSettingsSubset(
                                                {
                                                    ads_enabled: Boolean(settings.ads_enabled),
                                                    adsense_publisher_id: settings.adsense_publisher_id || '',
                                                    ads_header_enabled: Boolean(settings.ads_header_enabled),
                                                    ads_header_desktop_slot: settings.ads_header_desktop_slot || '',
                                                    ads_header_mobile_slot: settings.ads_header_mobile_slot || '',
                                                    ads_header_custom_code: settings.ads_header_custom_code || '',
                                                    ads_homepage_enabled: Boolean(settings.ads_homepage_enabled),
                                                    ads_homepage_desktop_slot: settings.ads_homepage_desktop_slot || '',
                                                    ads_homepage_mobile_slot: settings.ads_homepage_mobile_slot || '',
                                                    ads_homepage_custom_code: settings.ads_homepage_custom_code || '',
                                                    ads_footer_enabled: Boolean(settings.ads_footer_enabled),
                                                    ads_footer_desktop_slot: settings.ads_footer_desktop_slot || '',
                                                    ads_footer_mobile_slot: settings.ads_footer_mobile_slot || '',
                                                    ads_footer_custom_code: settings.ads_footer_custom_code || '',
                                                },
                                                'Advertising settings'
                                            )
                                        }
                                        className="rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-brand-700"
                                    >
                                        Save Advertising Settings
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* WEBSITE & RATE LIMIT SETTINGS TAB */}
                    {activeTab === 'settings' && settings && (
                        <div className="space-y-6">
                            <h1 className="text-2xl font-bold text-navy-950">Website, Maintenance & Rate Limits</h1>

                            <div className="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div className="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label className="mb-1 block text-xs font-semibold">Site Name</label>
                                        <input
                                            type="text"
                                            value={settings.site_name || ''}
                                            onChange={(e) => setSettings({ ...settings, site_name: e.target.value })}
                                            className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-1 block text-xs font-semibold">Support Email</label>
                                        <input
                                            type="email"
                                            value={settings.support_email || ''}
                                            onChange={(e) => setSettings({ ...settings, support_email: e.target.value })}
                                            className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                        />
                                    </div>
                                </div>

                                <div className="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <label className="inline-flex items-center gap-2 text-sm font-bold text-navy-900">
                                        <input
                                            type="checkbox"
                                            checked={Boolean(settings.maintenance_mode)}
                                            onChange={(e) =>
                                                setSettings({ ...settings, maintenance_mode: e.target.checked })
                                            }
                                        />
                                        <span>Enable Maintenance Mode (Public site returns HTTP 503; Admin stays accessible)</span>
                                    </label>
                                    <div className="mt-3 grid gap-3 sm:grid-cols-2">
                                        <input
                                            type="text"
                                            placeholder="Maintenance Message (EN)"
                                            value={settings.maintenance_message_en || ''}
                                            onChange={(e) =>
                                                setSettings({ ...settings, maintenance_message_en: e.target.value })
                                            }
                                            className="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs"
                                        />
                                        <input
                                            type="text"
                                            dir="rtl"
                                            placeholder="Maintenance Message (AR)"
                                            value={settings.maintenance_message_ar || ''}
                                            onChange={(e) =>
                                                setSettings({ ...settings, maintenance_message_ar: e.target.value })
                                            }
                                            className="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs"
                                        />
                                    </div>
                                </div>

                                <div className="grid gap-4 sm:grid-cols-3">
                                    <div>
                                        <label className="mb-1 block text-xs font-semibold">Inspect Rate Limit / min</label>
                                        <input
                                            type="number"
                                            min={1}
                                            max={300}
                                            value={settings.rate_limit_inspect_per_minute ?? 30}
                                            onChange={(e) =>
                                                setSettings({
                                                    ...settings,
                                                    rate_limit_inspect_per_minute: Number(e.target.value),
                                                })
                                            }
                                            className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-1 block text-xs font-semibold">Download Rate Limit / min</label>
                                        <input
                                            type="number"
                                            min={1}
                                            max={120}
                                            value={settings.rate_limit_download_per_minute ?? 10}
                                            onChange={(e) =>
                                                setSettings({
                                                    ...settings,
                                                    rate_limit_download_per_minute: Number(e.target.value),
                                                })
                                            }
                                            className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-1 block text-xs font-semibold">Form Submissions / min</label>
                                        <input
                                            type="number"
                                            min={1}
                                            max={60}
                                            value={settings.rate_limit_forms_per_minute ?? 5}
                                            onChange={(e) =>
                                                setSettings({
                                                    ...settings,
                                                    rate_limit_forms_per_minute: Number(e.target.value),
                                                })
                                            }
                                            className="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                                        />
                                    </div>
                                </div>

                                <div className="flex justify-end">
                                    <button
                                        type="button"
                                        onClick={() =>
                                            saveSettingsSubset(
                                                {
                                                    site_name: settings.site_name,
                                                    support_email: settings.support_email,
                                                    maintenance_mode: Boolean(settings.maintenance_mode),
                                                    maintenance_message_en: settings.maintenance_message_en,
                                                    maintenance_message_ar: settings.maintenance_message_ar,
                                                    rate_limit_inspect_per_minute: Number(settings.rate_limit_inspect_per_minute),
                                                    rate_limit_download_per_minute: Number(settings.rate_limit_download_per_minute),
                                                    rate_limit_forms_per_minute: Number(settings.rate_limit_forms_per_minute),
                                                },
                                                'Website & security settings'
                                            )
                                        }
                                        className="rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-brand-700"
                                    >
                                        Save Settings
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* REQUEST LOGS TAB */}
                    {activeTab === 'logs' && (
                        <div className="space-y-5">
                            <div className="flex flex-wrap items-center justify-between gap-3">
                                <h1 className="text-2xl font-bold text-navy-950">Request Logs</h1>
                                <div className="flex gap-2">
                                    <select
                                        value={logFilter.provider}
                                        onChange={(e) => setLogFilter({ ...logFilter, provider: e.target.value })}
                                        className="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs"
                                    >
                                        <option value="">All Providers</option>
                                        <option value="youtube">YouTube</option>
                                        <option value="instagram">Instagram</option>
                                        <option value="facebook">Facebook</option>
                                        <option value="unknown">Unknown</option>
                                    </select>
                                    <select
                                        value={logFilter.status}
                                        onChange={(e) => setLogFilter({ ...logFilter, status: e.target.value })}
                                        className="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs"
                                    >
                                        <option value="">All Statuses</option>
                                        <option value="inspected">Inspected</option>
                                        <option value="unsupported">Unsupported</option>
                                        <option value="blocked">Blocked</option>
                                        <option value="failed">Failed</option>
                                    </select>
                                    <button
                                        type="button"
                                        onClick={() => loadTabData('logs')}
                                        className="rounded-xl bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white"
                                    >
                                        Apply
                                    </button>
                                </div>
                            </div>

                            <div className="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="border-b border-slate-100 bg-slate-50 text-slate-500">
                                            <th className="px-4 py-3">Provider</th>
                                            <th className="px-4 py-3">Status</th>
                                            <th className="px-4 py-3">URL</th>
                                            <th className="px-4 py-3">Latency</th>
                                            <th className="px-4 py-3">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-100">
                                        {logs.length === 0 && (
                                            <tr>
                                                <td colSpan={5} className="px-4 py-8 text-center text-slate-400">
                                                    No requests logged yet.
                                                </td>
                                            </tr>
                                        )}
                                        {logs.map((log) => (
                                            <tr key={log.id}>
                                                <td className="px-4 py-3 font-semibold uppercase">{log.provider_slug}</td>
                                                <td className="px-4 py-3">
                                                    <span className="rounded-full bg-slate-100 px-2.5 py-0.5 font-semibold">
                                                        {log.status}
                                                    </span>
                                                </td>
                                                <td className="max-w-xs truncate px-4 py-3 font-mono text-slate-600">
                                                    {log.normalized_url}
                                                </td>
                                                <td className="px-4 py-3 text-slate-500">{log.response_time_ms} ms</td>
                                                <td className="px-4 py-3 text-slate-500">
                                                    {new Date(log.created_at).toLocaleString()}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}

                    {/* COMPLIANCE & INBOX TAB */}
                    {activeTab === 'compliance' && (
                        <div className="space-y-8">
                            <h1 className="text-2xl font-bold text-navy-950">DMCA Complaints & Contact Inbox</h1>

                            <div className="space-y-3">
                                <h2 className="text-base font-bold text-navy-900">
                                    Copyright Removal Notices ({complaints.length})
                                </h2>
                                {complaints.length === 0 ? (
                                    <p className="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-500">
                                        No DMCA notices submitted yet.
                                    </p>
                                ) : (
                                    complaints.map((c) => (
                                        <div key={c.id} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                            <div className="flex flex-wrap items-center justify-between gap-2">
                                                <span className="font-mono text-xs font-bold text-brand-700">
                                                    {c.reference_code}
                                                </span>
                                                <div className="flex items-center gap-2">
                                                    {['pending', 'reviewing', 'resolved', 'rejected'].map((st) => (
                                                        <button
                                                            key={st}
                                                            type="button"
                                                            onClick={() => updateComplaintStatus(c, st)}
                                                            className={`rounded-lg px-2.5 py-1 text-xs font-semibold ${
                                                                c.status === st
                                                                    ? 'bg-brand-600 text-white'
                                                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                                            }`}
                                                        >
                                                            {st}
                                                        </button>
                                                    ))}
                                                </div>
                                            </div>
                                            <p className="mt-2 text-sm font-semibold">
                                                {c.claimant_name} ({c.claimant_email})
                                            </p>
                                            <p className="mt-1 break-all font-mono text-xs text-slate-600">
                                                {c.target_url}
                                            </p>
                                            <p className="mt-2 text-xs text-slate-700">
                                                {c.copyrighted_work_description}
                                            </p>
                                        </div>
                                    ))
                                )}
                            </div>

                            <div className="space-y-3">
                                <h2 className="text-base font-bold text-navy-900">
                                    Contact Messages ({messages.length})
                                </h2>
                                {messages.length === 0 ? (
                                    <p className="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-500">
                                        No contact messages yet.
                                    </p>
                                ) : (
                                    messages.map((m) => (
                                        <div key={m.id} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                            <p className="text-sm font-bold text-navy-900">{m.subject}</p>
                                            <p className="text-xs text-slate-500">
                                                From {m.name} ({m.email})
                                            </p>
                                            <p className="mt-2 text-sm text-slate-700">{m.message}</p>
                                        </div>
                                    ))
                                )}
                            </div>
                        </div>
                    )}
                </main>
            </div>
        </div>
    );
}
