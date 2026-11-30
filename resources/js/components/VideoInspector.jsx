import React, { useState } from 'react';
import {
    AlertCircle,
    CheckCircle2,
    Copy,
    ExternalLink,
    Info,
    Link2,
    Loader2,
    Lock,
    ShieldCheck,
} from 'lucide-react';
import { api, extractApiError } from '../lib/api';

function PlatformIcon({ slug }) {
    if (slug === 'youtube') {
        return (
            <svg viewBox="0 0 24 24" className="h-4 w-4 fill-red-600" aria-hidden="true">
                <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z" />
            </svg>
        );
    }
    if (slug === 'instagram') {
        return (
            <svg viewBox="0 0 24 24" className="h-4 w-4 fill-pink-600" aria-hidden="true">
                <path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1.1.4 2.2.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1.1.4-2.2.4-1.3.1-1.6.1-4.9.1s-3.6 0-4.8-.1c-1.2-.1-1.8-.2-2.2-.4a3.9 3.9 0 0 1-1.4-.9 3.9 3.9 0 0 1-.9-1.4c-.2-.4-.4-1.1-.4-2.2-.1-1.3-.1-1.6-.1-4.8s0-3.6.1-4.8c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1.1-.4 2.2-.4 1.2-.1 1.6-.1 4.8-.1ZM12 6.8A5.2 5.2 0 1 0 17.2 12 5.2 5.2 0 0 0 12 6.8Zm0 8.6A3.4 3.4 0 1 1 15.4 12 3.4 3.4 0 0 1 12 15.4Zm6.6-8.8a1.2 1.2 0 1 1-1.2-1.2 1.2 1.2 0 0 1 1.2 1.2Z" />
            </svg>
        );
    }
    return (
        <svg viewBox="0 0 24 24" className="h-4 w-4 fill-blue-600" aria-hidden="true">
            <path d="M22.7 12A10.7 10.7 0 1 0 10.3 22.6v-7.5H7.6V12h2.7V9.6c0-2.7 1.6-4.2 4-4.2 1.2 0 2.4.2 2.4.2v2.6h-1.4c-1.3 0-1.7.8-1.7 1.7V12h3l-.5 3.1h-2.5v7.5A10.7 10.7 0 0 0 22.7 12Z" />
        </svg>
    );
}

export function VideoInspector({ locale, t, providers = [], placeholderOverride = null }) {
    const [url, setUrl] = useState('');
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [result, setResult] = useState(null);
    const [downloadFeedback, setDownloadFeedback] = useState('');
    const [copied, setCopied] = useState(false);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setDownloadFeedback('');

        const trimmed = url.trim();
        if (!trimmed) {
            setError(
                locale === 'ar'
                    ? 'يرجى إدخال رابط فيديو صحيح أولاً.'
                    : 'Please paste a valid video URL first.'
            );
            return;
        }

        setLoading(true);
        try {
            const { data } = await api.post('/tools/inspect', {
                url: trimmed,
                locale,
            });
            setResult(data);
        } catch (err) {
            const payload = err?.response?.data;
            if (payload && payload.provider) {
                setResult(payload);
            } else {
                setResult(null);
                setError(extractApiError(err));
            }
        } finally {
            setLoading(false);
        }
    };

    const handleDownloadRequest = async (formatId) => {
        if (!result?.normalized_url) return;
        setDownloadFeedback('');
        try {
            const { data } = await api.post('/tools/download', {
                url: result.normalized_url,
                format_id: formatId,
                locale,
            });
            setDownloadFeedback(data.message || 'Request processed.');
        } catch (err) {
            setDownloadFeedback(extractApiError(err));
        }
    };

    const handleCopy = async () => {
        if (!result?.normalized_url) return;
        try {
            await navigator.clipboard.writeText(result.normalized_url);
            setCopied(true);
            setTimeout(() => setCopied(false), 1800);
        } catch {
            // Ignore clipboard errors in non-HTTPS contexts
        }
    };

    return (
        <div className="mx-auto w-full max-w-3xl">
            <form
                onSubmit={handleSubmit}
                className="rounded-2xl border border-slate-200/90 bg-white p-3 shadow-lg shadow-slate-900/5 sm:p-4"
                noValidate
            >
                <label htmlFor="vydio-url-input" className="sr-only">
                    {t.hero.inputLabel}
                </label>
                <div className="flex flex-col gap-3 sm:flex-row">
                    <div className="relative flex-1">
                        <Link2
                            className="pointer-events-none absolute top-1/2 start-3.5 h-5 w-5 -translate-y-1/2 text-slate-400"
                            aria-hidden="true"
                        />
                        <input
                            id="vydio-url-input"
                            type="url"
                            dir="ltr"
                            value={url}
                            onChange={(e) => setUrl(e.target.value)}
                            placeholder={placeholderOverride || t.hero.inputPlaceholder}
                            className="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3.5 ps-11 pe-4 text-sm text-navy-900 placeholder:text-slate-400 transition focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-500/15"
                            required
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={loading}
                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm shadow-brand-600/25 transition hover:bg-brand-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/30 disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        {loading && <Loader2 className="h-4 w-4 animate-spin" aria-hidden="true" />}
                        <span>{loading ? t.hero.inspecting : t.hero.actionButton}</span>
                    </button>
                </div>

                {/* Supported platforms row */}
                <div className="mt-3.5 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <span className="font-medium text-slate-500">{t.hero.supportedLabel}:</span>
                    <div className="flex flex-wrap items-center gap-2">
                        {providers.map((p) => (
                            <span
                                key={p.slug}
                                className={`inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-medium ${
                                    p.is_enabled
                                        ? 'border-slate-200 bg-slate-50 text-navy-800'
                                        : 'border-slate-200 bg-slate-100 text-slate-400 line-through'
                                }`}
                            >
                                <PlatformIcon slug={p.slug} />
                                <span>{p.name}</span>
                            </span>
                        ))}
                    </div>
                </div>
            </form>

            <p className="mt-3 flex items-start justify-center gap-2 text-center text-xs leading-relaxed text-slate-500">
                <ShieldCheck className="mt-0.5 h-4 w-4 shrink-0 text-brand-600" aria-hidden="true" />
                <span>{t.hero.complianceNote}</span>
            </p>

            {/* Error alert */}
            {error && (
                <div
                    role="alert"
                    className="fade-in-up mt-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"
                >
                    <AlertCircle className="mt-0.5 h-5 w-5 shrink-0 text-rose-600" aria-hidden="true" />
                    <p>{error}</p>
                </div>
            )}

            {/* Inspection Result Card */}
            {result && (
                <section
                    aria-live="polite"
                    className="fade-in-up mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white text-start shadow-md shadow-slate-900/5"
                >
                    <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-4">
                        <div className="flex items-center gap-2.5">
                            <PlatformIcon slug={result.provider?.slug} />
                            <span className="font-semibold text-navy-900">
                                {result.provider?.name}
                            </span>
                            {result.media_id && (
                                <span className="rounded-md bg-white px-2 py-0.5 font-mono text-xs text-slate-600 ring-1 ring-slate-200">
                                    ID: {result.media_id}
                                </span>
                            )}
                        </div>
                        <span
                            className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ${
                                result.capabilities?.download_permitted
                                    ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                                    : result.status === 'blocked' || result.status === 'failed'
                                        ? 'bg-rose-50 text-rose-700 ring-1 ring-rose-200'
                                        : 'bg-amber-50 text-amber-800 ring-1 ring-amber-200'
                            }`}
                        >
                            {result.capabilities?.download_permitted ? (
                                <CheckCircle2 className="h-3.5 w-3.5" aria-hidden="true" />
                            ) : (
                                <Lock className="h-3.5 w-3.5" aria-hidden="true" />
                            )}
                            <span>
                                {result.capabilities?.download_permitted
                                    ? t.result.downloadPermitted
                                    : result.status === 'blocked' || result.status === 'failed'
                                        ? result.error_code || result.status
                                        : t.result.downloadDisabled}
                            </span>
                        </span>
                    </div>

                    <div className="space-y-5 p-5">
                        {/* Metadata preview if available */}
                        {(result.metadata?.title || result.metadata?.thumbnail_url) && (
                            <div className="flex flex-col gap-4 rounded-xl border border-slate-100 bg-slate-50/60 p-4 sm:flex-row">
                                {result.metadata.thumbnail_url && (
                                    <img
                                        src={result.metadata.thumbnail_url}
                                        alt={result.metadata.title || 'Video thumbnail'}
                                        loading="lazy"
                                        className="h-28 w-full rounded-lg object-cover sm:w-44"
                                    />
                                )}
                                <div className="min-w-0 flex-1">
                                    <p className="text-xs font-semibold uppercase tracking-wider text-brand-600">
                                        {t.result.metadataTitle}
                                    </p>
                                    {result.metadata.title && (
                                        <h3 className="mt-1 text-base font-bold text-navy-900">
                                            {result.metadata.title}
                                        </h3>
                                    )}
                                    {result.metadata.author_name && (
                                        <p className="mt-1 text-sm text-slate-600">
                                            {t.result.author}:{' '}
                                            <span className="font-medium text-navy-800">
                                                {result.metadata.author_name}
                                            </span>
                                        </p>
                                    )}
                                </div>
                            </div>
                        )}

                        {/* Normalized URL */}
                        {result.normalized_url && (
                            <div className="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200/80 bg-slate-50 px-3.5 py-2.5 text-xs">
                                <span className="truncate font-mono text-slate-700" dir="ltr">
                                    {result.normalized_url}
                                </span>
                                <div className="flex items-center gap-2">
                                    <button
                                        type="button"
                                        onClick={handleCopy}
                                        className="inline-flex items-center gap-1 rounded-lg bg-white px-2.5 py-1 font-medium text-navy-800 ring-1 ring-slate-200 hover:bg-slate-100"
                                    >
                                        <Copy className="h-3.5 w-3.5" aria-hidden="true" />
                                        <span>{copied ? t.result.copied : t.result.copyUrl}</span>
                                    </button>
                                    <a
                                        href={result.normalized_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="inline-flex items-center gap-1 rounded-lg bg-white px-2.5 py-1 font-medium text-brand-700 ring-1 ring-slate-200 hover:bg-brand-50"
                                    >
                                        <ExternalLink className="h-3.5 w-3.5" aria-hidden="true" />
                                    </a>
                                </div>
                            </div>
                        )}

                        {/* Transparent Compliance Explanation */}
                        {result.message && (
                            <div className="flex items-start gap-3 rounded-xl border border-indigo-100 bg-indigo-50/70 p-4 text-sm text-navy-800">
                                <Info className="mt-0.5 h-5 w-5 shrink-0 text-brand-600" aria-hidden="true" />
                                <div>
                                    <p className="font-semibold text-navy-900">
                                        {t.result.capabilitiesTitle}
                                    </p>
                                    <p className="mt-1 leading-relaxed text-slate-700">
                                        {result.message}
                                    </p>
                                </div>
                            </div>
                        )}

                        {/* Available formats */}
                        {Array.isArray(result.formats) && result.formats.length > 0 && (
                            <div>
                                <h4 className="mb-2.5 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    {t.result.formatsTitle}
                                </h4>
                                <div className="divide-y divide-slate-100 rounded-xl border border-slate-200">
                                    {result.formats.map((fmt) => (
                                        <div
                                            key={fmt.format_id}
                                            className="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm"
                                        >
                                            <div>
                                                <p className="font-semibold text-navy-900">{fmt.label}</p>
                                                <p className="text-xs text-slate-500">
                                                    {fmt.container.toUpperCase()}
                                                    {fmt.resolution ? ` • ${fmt.resolution}` : ''}
                                                </p>
                                            </div>
                                            {fmt.downloadable ? (
                                                <button
                                                    type="button"
                                                    onClick={() => handleDownloadRequest(fmt.format_id)}
                                                    className="rounded-lg bg-brand-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-700"
                                                >
                                                    {t.result.downloadAction}
                                                </button>
                                            ) : (
                                                <span className="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                                    <Lock className="h-3.5 w-3.5" aria-hidden="true" />
                                                    <span>{t.result.readOnly}</span>
                                                </span>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                        {downloadFeedback && (
                            <p className="rounded-lg bg-slate-100 px-3.5 py-2.5 text-xs text-navy-800">
                                {downloadFeedback}
                            </p>
                        )}
                    </div>
                </section>
            )}
        </div>
    );
}
