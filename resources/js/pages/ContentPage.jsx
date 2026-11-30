import React, { useState } from 'react';
import { CheckCircle2, AlertCircle } from 'lucide-react';
import { api, extractApiError } from '../lib/api';
import { VideoInspector } from '../components/VideoInspector';
import { AdSlot } from '../components/AdSlot';

function RichTextBlocks({ content }) {
    if (!content) return null;
    const blocks = content.split(/\n\n+/);

    return (
        <div className="space-y-4 text-sm leading-relaxed text-slate-700 sm:text-base">
            {blocks.map((block, index) => {
                const trimmed = block.trim();
                if (trimmed.startsWith('## ')) {
                    return (
                        <h2 key={index} className="pt-3 text-xl font-bold text-navy-900">
                            {trimmed.slice(3)}
                        </h2>
                    );
                }
                if (trimmed.startsWith('- ')) {
                    const items = trimmed.split('\n').filter((line) => line.trim().startsWith('- '));
                    return (
                        <ul key={index} className="list-disc space-y-2 ps-5">
                            {items.map((line, i) => (
                                <li key={i}>{line.trim().slice(2).replace(/\*\*/g, '')}</li>
                            ))}
                        </ul>
                    );
                }
                return <p key={index}>{trimmed.replace(/\*\*/g, '')}</p>;
            })}
        </div>
    );
}

function DmcaForm({ t }) {
    const [form, setForm] = useState({
        claimant_name: '',
        claimant_email: '',
        organization: '',
        target_url: '',
        copyrighted_work_description: '',
        good_faith_statement: false,
        accuracy_statement: false,
        signature: '',
    });
    const [submitting, setSubmitting] = useState(false);
    const [error, setError] = useState('');
    const [referenceCode, setReferenceCode] = useState('');

    const onSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setReferenceCode('');
        setSubmitting(true);
        try {
            const { data } = await api.post('/dmca/complaints', form);
            setReferenceCode(data.reference_code);
            setForm({
                claimant_name: '',
                claimant_email: '',
                organization: '',
                target_url: '',
                copyrighted_work_description: '',
                good_faith_statement: false,
                accuracy_statement: false,
                signature: '',
            });
        } catch (err) {
            setError(extractApiError(err));
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <section className="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 className="text-xl font-bold text-navy-900">{t.forms.dmcaTitle}</h2>
            <p className="mt-1 text-sm text-slate-600">{t.forms.dmcaSubtitle}</p>

            {referenceCode && (
                <div className="mt-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                    <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                    <div>
                        <p className="font-semibold">Notice submitted successfully.</p>
                        <p className="mt-0.5">
                            Reference code: <span className="font-mono font-bold">{referenceCode}</span>
                        </p>
                    </div>
                </div>
            )}

            {error && (
                <div className="mt-4 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <AlertCircle className="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                    <p>{error}</p>
                </div>
            )}

            <form onSubmit={onSubmit} className="mt-6 space-y-4">
                <div className="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            {t.forms.claimantName} *
                        </label>
                        <input
                            type="text"
                            required
                            value={form.claimant_name}
                            onChange={(e) => setForm({ ...form, claimant_name: e.target.value })}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            {t.forms.claimantEmail} *
                        </label>
                        <input
                            type="email"
                            required
                            value={form.claimant_email}
                            onChange={(e) => setForm({ ...form, claimant_email: e.target.value })}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            {t.forms.organization}
                        </label>
                        <input
                            type="text"
                            value={form.organization}
                            onChange={(e) => setForm({ ...form, organization: e.target.value })}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            {t.forms.targetUrl} *
                        </label>
                        <input
                            type="url"
                            dir="ltr"
                            required
                            placeholder="https://..."
                            value={form.target_url}
                            onChange={(e) => setForm({ ...form, target_url: e.target.value })}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                </div>

                <div>
                    <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                        {t.forms.workDescription} *
                    </label>
                    <textarea
                        rows={4}
                        required
                        minLength={20}
                        value={form.copyrighted_work_description}
                        onChange={(e) =>
                            setForm({ ...form, copyrighted_work_description: e.target.value })
                        }
                        className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    />
                </div>

                <label className="flex items-start gap-2.5 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        required
                        checked={form.good_faith_statement}
                        onChange={(e) =>
                            setForm({ ...form, good_faith_statement: e.target.checked })
                        }
                        className="mt-1 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                    />
                    <span>{t.forms.goodFaith}</span>
                </label>

                <label className="flex items-start gap-2.5 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        required
                        checked={form.accuracy_statement}
                        onChange={(e) =>
                            setForm({ ...form, accuracy_statement: e.target.checked })
                        }
                        className="mt-1 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                    />
                    <span>{t.forms.accuracy}</span>
                </label>

                <div>
                    <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                        {t.forms.signature} *
                    </label>
                    <input
                        type="text"
                        required
                        value={form.signature}
                        onChange={(e) => setForm({ ...form, signature: e.target.value })}
                        className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    />
                </div>

                <button
                    type="submit"
                    disabled={submitting}
                    className="rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 disabled:opacity-70"
                >
                    {submitting ? t.forms.submitting : t.forms.submitDmca}
                </button>
            </form>
        </section>
    );
}

function ContactForm({ t }) {
    const [form, setForm] = useState({ name: '', email: '', subject: '', message: '' });
    const [submitting, setSubmitting] = useState(false);
    const [success, setSuccess] = useState('');
    const [error, setError] = useState('');

    const onSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setSuccess('');
        setSubmitting(true);
        try {
            const { data } = await api.post('/contact', form);
            setSuccess(data.message);
            setForm({ name: '', email: '', subject: '', message: '' });
        } catch (err) {
            setError(extractApiError(err));
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <section className="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 className="text-xl font-bold text-navy-900">{t.forms.contactTitle}</h2>

            {success && (
                <div className="mt-4 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                    <CheckCircle2 className="h-5 w-5 shrink-0 text-emerald-600" />
                    <span>{success}</span>
                </div>
            )}
            {error && (
                <div className="mt-4 flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <AlertCircle className="h-5 w-5 shrink-0 text-rose-600" />
                    <span>{error}</span>
                </div>
            )}

            <form onSubmit={onSubmit} className="mt-6 space-y-4">
                <div className="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            {t.forms.contactName} *
                        </label>
                        <input
                            type="text"
                            required
                            value={form.name}
                            onChange={(e) => setForm({ ...form, name: e.target.value })}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                    <div>
                        <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                            {t.forms.contactEmail} *
                        </label>
                        <input
                            type="email"
                            required
                            value={form.email}
                            onChange={(e) => setForm({ ...form, email: e.target.value })}
                            className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>
                </div>
                <div>
                    <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                        {t.forms.contactSubject} *
                    </label>
                    <input
                        type="text"
                        required
                        value={form.subject}
                        onChange={(e) => setForm({ ...form, subject: e.target.value })}
                        className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    />
                </div>
                <div>
                    <label className="mb-1.5 block text-xs font-semibold text-navy-800">
                        {t.forms.contactMessage} *
                    </label>
                    <textarea
                        rows={5}
                        required
                        minLength={10}
                        value={form.message}
                        onChange={(e) => setForm({ ...form, message: e.target.value })}
                        className="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    />
                </div>
                <button
                    type="submit"
                    disabled={submitting}
                    className="rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 disabled:opacity-70"
                >
                    {submitting ? t.forms.submitting : t.forms.submitContact}
                </button>
            </form>
        </section>
    );
}

export function ContentPage({ page, locale, t, settings, providers, onNavigate }) {
    if (!page) {
        return (
            <div className="mx-auto max-w-3xl px-4 py-20 text-center">
                <h1 className="text-2xl font-bold text-navy-900">
                    {locale === 'ar' ? 'الصفحة غير موجودة' : 'Page Not Found'}
                </h1>
                <button
                    type="button"
                    onClick={() => onNavigate('')}
                    className="mt-4 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white"
                >
                    {t.nav.home}
                </button>
            </div>
        );
    }

    const isLanding = page.page_type === 'landing';

    return (
        <article className="mx-auto max-w-4xl px-4 py-10 sm:px-6 sm:py-14">
            <nav aria-label="Breadcrumb" className="mb-6 text-xs text-slate-500">
                <ol className="flex items-center gap-2">
                    <li>
                        <a
                            href={locale === 'ar' ? '/ar' : '/'}
                            onClick={(e) => {
                                e.preventDefault();
                                onNavigate('');
                            }}
                            className="hover:text-brand-600"
                        >
                            {t.forms.homeBreadcrumb}
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li className="font-medium text-navy-800">{page.title}</li>
                </ol>
            </nav>

            <header className="mb-8">
                <h1 className="text-3xl font-extrabold tracking-tight text-navy-950 sm:text-4xl">
                    {page.title}
                </h1>
                {page.meta_description && (
                    <p className="mt-3 text-base text-slate-600">{page.meta_description}</p>
                )}
            </header>

            {isLanding && (
                <div className="mb-10">
                    <VideoInspector locale={locale} t={t} providers={providers} />
                </div>
            )}

            <div className="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-8">
                <RichTextBlocks content={page.content} />
            </div>

            {page.slug === 'dmca' && <DmcaForm t={t} />}
            {page.slug === 'contact-us' && <ContactForm t={t} />}

            <AdSlot
                adsConfig={settings?.ads}
                placement="footer"
                allowAds={Boolean(page.allow_ads)}
                label={t.footer.advertisement}
            />
        </article>
    );
}
