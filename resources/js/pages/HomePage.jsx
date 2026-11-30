import React from 'react';
import {
    ChevronDown,
    Cpu,
    FileCheck2,
    Globe2,
    HardDrive,
    Layers,
    ShieldAlert,
} from 'lucide-react';
import { VideoInspector } from '../components/VideoInspector';
import { AdSlot } from '../components/AdSlot';

const featureIcons = [Layers, ShieldAlert, FileCheck2, HardDrive, Globe2, Cpu];

export function HomePage({ locale, t, settings, providers }) {
    return (
        <div>
            {/* Optional Header Ad Placement (strictly off by default, never inside hero button area) */}
            <AdSlot
                adsConfig={settings?.ads}
                placement="header"
                allowAds={true}
                label={t.footer.advertisement}
            />

            {/* Hero Section */}
            <section className="relative overflow-hidden bg-gradient-to-b from-white via-indigo-50/35 to-slate-50 pb-16 pt-14 sm:pt-20">
                <div className="mx-auto max-w-5xl px-4 text-center sm:px-6">
                    <span className="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3.5 py-1 text-xs font-semibold text-brand-700">
                        {t.hero.badge}
                    </span>

                    <h1 className="mx-auto mt-5 max-w-3xl text-3xl font-extrabold tracking-tight text-navy-950 sm:text-5xl sm:leading-tight">
                        {t.hero.headline}
                    </h1>

                    <p className="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        {t.hero.subheadline}
                    </p>

                    <div className="mt-8">
                        <VideoInspector locale={locale} t={t} providers={providers} />
                    </div>
                </div>
            </section>

            {/* How It Works */}
            <section className="mx-auto max-w-6xl px-4 py-16 sm:px-6">
                <div className="mx-auto max-w-2xl text-center">
                    <p className="text-xs font-semibold uppercase tracking-widest text-brand-600">
                        {t.howTo.eyebrow}
                    </p>
                    <h2 className="mt-2 text-2xl font-bold tracking-tight text-navy-900 sm:text-3xl">
                        {t.howTo.title}
                    </h2>
                    <p className="mt-2.5 text-sm text-slate-600 sm:text-base">
                        {t.howTo.subtitle}
                    </p>
                </div>

                <div className="mt-10 grid gap-6 md:grid-cols-3">
                    {t.howTo.steps.map((step, idx) => (
                        <div
                            key={idx}
                            className="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md"
                        >
                            <div className="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-sm font-bold text-brand-700">
                                0{idx + 1}
                            </div>
                            <h3 className="mt-4 text-base font-bold text-navy-900">{step.title}</h3>
                            <p className="mt-2 text-sm leading-relaxed text-slate-600">
                                {step.description}
                            </p>
                        </div>
                    ))}
                </div>
            </section>

            {/* Optional Homepage Content Ad Placement (separated from action buttons) */}
            <AdSlot
                adsConfig={settings?.ads}
                placement="homepage_content"
                allowAds={true}
                label={t.footer.advertisement}
            />

            {/* Features Section */}
            <section className="border-y border-slate-200/70 bg-white py-16">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <div className="mx-auto max-w-2xl text-center">
                        <p className="text-xs font-semibold uppercase tracking-widest text-brand-600">
                            {t.features.eyebrow}
                        </p>
                        <h2 className="mt-2 text-2xl font-bold tracking-tight text-navy-900 sm:text-3xl">
                            {t.features.title}
                        </h2>
                        <p className="mt-2.5 text-sm text-slate-600 sm:text-base">
                            {t.features.subtitle}
                        </p>
                    </div>

                    <div className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        {t.features.items.map((item, idx) => {
                            const Icon = featureIcons[idx % featureIcons.length];
                            return (
                                <article
                                    key={idx}
                                    className="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-6 transition hover:border-brand-200 hover:bg-white hover:shadow-sm"
                                >
                                    <div className="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-200/80">
                                        <Icon className="h-5 w-5" aria-hidden="true" />
                                    </div>
                                    <h3 className="mt-4 text-base font-bold text-navy-900">
                                        {item.title}
                                    </h3>
                                    <p className="mt-2 text-sm leading-relaxed text-slate-600">
                                        {item.description}
                                    </p>
                                </article>
                            );
                        })}
                    </div>
                </div>
            </section>

            {/* FAQ Section (Native accessible <details>/<summary>) */}
            <section className="mx-auto max-w-3xl px-4 py-16 sm:px-6">
                <div className="text-center">
                    <p className="text-xs font-semibold uppercase tracking-widest text-brand-600">
                        {t.faq.eyebrow}
                    </p>
                    <h2 className="mt-2 text-2xl font-bold tracking-tight text-navy-900 sm:text-3xl">
                        {t.faq.title}
                    </h2>
                </div>

                <div className="mt-8 space-y-3">
                    {t.faq.items.map((item, idx) => (
                        <details
                            key={idx}
                            className="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm open:border-brand-200 open:ring-1 open:ring-brand-100"
                        >
                            <summary className="flex cursor-pointer items-center justify-between gap-4 font-semibold text-navy-900">
                                <span>{item.q}</span>
                                <ChevronDown
                                    className="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-180"
                                    aria-hidden="true"
                                />
                            </summary>
                            <p className="mt-3 text-sm leading-relaxed text-slate-600">{item.a}</p>
                        </details>
                    ))}
                </div>
            </section>

            {/* Optional Footer Ad Placement */}
            <AdSlot
                adsConfig={settings?.ads}
                placement="footer"
                allowAds={true}
                label={t.footer.advertisement}
            />
        </div>
    );
}
