import { useState, useEffect } from 'react';

const FALLBACK_BREAKPOINT = 768;

function mobileQuery(): MediaQueryList | null {
  if (typeof window === 'undefined' || typeof window.matchMedia !== 'function') return null;
  const declared = getComputedStyle(document.documentElement)
    .getPropertyValue('--breakpoint-md')
    .trim();
  const px = Number.parseInt(declared, 10);
  const breakpoint = Number.isFinite(px) && px > 0 ? px : FALLBACK_BREAKPOINT;
  return window.matchMedia(`(max-width: ${breakpoint - 0.02}px)`);
}

export function useIsMobile() {
  const [isMobile, setIsMobile] = useState<boolean>(() => mobileQuery()?.matches ?? false);

  useEffect(() => {
    const mq = mobileQuery();
    if (!mq) return;

    setIsMobile(mq.matches);

    const onChange = (e: MediaQueryListEvent) => setIsMobile(e.matches);
    mq.addEventListener('change', onChange);
    return () => mq.removeEventListener('change', onChange);
  }, []);

  return isMobile;
}

export default useIsMobile;
