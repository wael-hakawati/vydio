import React from 'react';

export function BrandLogo({ siteName = 'Vydio', size = 'md' }) {
    const iconSize = size === 'sm' ? 'h-8 w-8' : 'h-9 w-9';
    const textSize = size === 'sm' ? 'text-lg' : 'text-xl';

    return (
        <span className="inline-flex items-center gap-2.5 font-extrabold tracking-tight text-navy-900">
            <span
                className={`${iconSize} inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-indigo-500 text-white shadow-sm shadow-brand-600/25`}
                aria-hidden="true"
            >
                <svg viewBox="0 0 24 24" className="h-5 w-5 fill-current">
                    <path d="M8.5 6.8c0-1.1 1.2-1.8 2.2-1.2l7.6 4.7c.9.6.9 1.9 0 2.5l-7.6 4.7c-1 .6-2.2-.1-2.2-1.2V6.8z" />
                </svg>
            </span>
            <span className={textSize}>{siteName}</span>
        </span>
    );
}
