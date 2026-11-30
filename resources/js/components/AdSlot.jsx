import React, { useEffect, useRef } from 'react';

/**
 * Policy-compliant Advertising Slot.
 * - Strictly disabled unless ads.enabled === true AND slot.enabled === true.
 * - Never rendered on disallowed pages (DMCA, Copyright Policy, Admin).
 * - Never placed inside or beside action/download buttons.
 * - Clearly labeled as Advertisement to prevent accidental clicks.
 */
export function AdSlot({ adsConfig, placement, allowAds = true, label = 'Advertisement' }) {
    const desktopRef = useRef(null);
    const mobileRef = useRef(null);

    const slot = adsConfig?.slots?.[placement];
    const shouldRender = Boolean(allowAds && adsConfig?.enabled && slot?.enabled);

    const hasAdSense = Boolean(
        adsConfig?.adsense_publisher_id && (slot?.desktop_slot || slot?.mobile_slot)
    );
    const hasCustomCode = Boolean(slot?.custom_code && slot.custom_code.trim() !== '');

    useEffect(() => {
        if (!shouldRender || !hasAdSense || typeof window === 'undefined') {
            return;
        }
        try {
            if (window.adsbygoogle && Array.isArray(window.adsbygoogle)) {
                window.adsbygoogle.push({});
            }
        } catch {
            // AdSense script not loaded or blocked by client.
        }
    }, [shouldRender, hasAdSense, placement]);

    if (!shouldRender || (!hasAdSense && !hasCustomCode)) {
        return null;
    }

    return (
        <aside
            aria-label={label}
            className="mx-auto my-6 max-w-5xl px-4"
        >
            <div className="rounded-xl border border-slate-200/80 bg-white p-3 text-center shadow-sm">
                <p className="mb-2 text-[11px] font-medium uppercase tracking-wider text-slate-400">
                    {label}
                </p>

                {hasCustomCode ? (
                    <div
                        className="overflow-hidden"
                        dangerouslySetInnerHTML={{ __html: slot.custom_code }}
                    />
                ) : (
                    <>
                        {slot.desktop_slot && (
                            <div ref={desktopRef} className="hidden md:block">
                                <ins
                                    className="adsbygoogle block"
                                    style={{ display: 'block', minHeight: '90px' }}
                                    data-ad-client={adsConfig.adsense_publisher_id}
                                    data-ad-slot={slot.desktop_slot}
                                    data-ad-format="auto"
                                    data-full-width-responsive="true"
                                />
                            </div>
                        )}
                        {slot.mobile_slot && (
                            <div ref={mobileRef} className="block md:hidden">
                                <ins
                                    className="adsbygoogle block"
                                    style={{ display: 'block', minHeight: '100px' }}
                                    data-ad-client={adsConfig.adsense_publisher_id}
                                    data-ad-slot={slot.mobile_slot}
                                    data-ad-format="auto"
                                    data-full-width-responsive="true"
                                />
                            </div>
                        )}
                    </>
                )}
            </div>
        </aside>
    );
}
