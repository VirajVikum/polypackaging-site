import React from 'react';
import { flushSync } from 'react-dom';
import { Link } from '@inertiajs/react';

interface Product {
  image: string;
  title: string;
  description: string;
  slug?: string;
}

interface ProductSliderProps {
  products: Product[];
}

export const ProductSlider: React.FC<ProductSliderProps> = ({ products }) => {
  const getVisibleCount = (): number => {
    if (typeof window === 'undefined') return 4;
    if (window.innerWidth < 640) return 1;
    if (window.innerWidth < 1024) return 2;
    return 4;
  };

  const [visibleCount, setVisibleCount] = React.useState<number>(getVisibleCount);
  const total = products.length;
  const [start, setStart] = React.useState(0);
  const [isAnimating, setIsAnimating] = React.useState(false);
  const wrapperRef = React.useRef<HTMLDivElement>(null);
  const trackRef = React.useRef<HTMLDivElement>(null);
  const pendingDirection = React.useRef<'next' | 'prev'>('next');

  // slotWidth = one card's share of the visible area
  const getSlotWidth = (): number => {
    if (!wrapperRef.current) return 0;
    return wrapperRef.current.offsetWidth / visibleCount;
  };

  // Snap track to neutral position (hiding the extra left card) without animation
  const resetPosition = (): void => {
    if (!trackRef.current) return;
    const slotWidth = getSlotWidth();
    if (slotWidth === 0) return;
    trackRef.current.style.transition = 'none';
    trackRef.current.style.transform = `translateX(${-slotWidth}px)`;
  };

  // Set neutral position on mount and when layout changes
  React.useLayoutEffect(() => {
    resetPosition();
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [visibleCount, products]);

  React.useEffect(() => {
    const handleResize = () => setVisibleCount(getVisibleCount());
    window.addEventListener('resize', handleResize);
    return () => window.removeEventListener('resize', handleResize);
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  const slide = (direction: 'next' | 'prev'): void => {
    if (isAnimating || !trackRef.current || !wrapperRef.current) return;
    const slotWidth = getSlotWidth();
    if (slotWidth === 0) return;

    pendingDirection.current = direction;
    setIsAnimating(true);

    // Slide the track one slot in the chosen direction
    const targetX = direction === 'next' ? -2 * slotWidth : 0;
    trackRef.current.style.transition = 'transform 600ms cubic-bezier(0.4, 0, 0.2, 1)';
    trackRef.current.style.transform = `translateX(${targetX}px)`;
  };

  const handleTransitionEnd = (e: React.TransitionEvent<HTMLDivElement>): void => {
    // Guard against child element transitions
    if (e.target !== trackRef.current) return;

    // flushSync: commit the new `start` to the DOM synchronously before we
    // reset the track position, so there is no frame where wrong cards show.
    flushSync(() => {
      if (pendingDirection.current === 'next') {
        setStart(s => (s + 1) % total);
      } else {
        setStart(s => (s - 1 + total) % total);
      }
      setIsAnimating(false);
    });

    // DOM now has the new cards — snap track back to neutral, invisible to user
    resetPosition();
  };

  // Stable ref so the interval always calls the latest `slide` without re-creating
  const slideRef = React.useRef(slide);
  slideRef.current = slide;

  React.useEffect(() => {
    const interval = setInterval(() => slideRef.current('next'), 3500);
    return () => clearInterval(interval);
  }, []);

  // Always render visibleCount + 2 cards: one hidden left, visibleCount visible, one hidden right
  const cards = Array.from({ length: visibleCount + 2 }, (_, i) => {
    const idx = ((start - 1 + i) % total + total) % total;
    return { product: products[idx], idx };
  });

  return (
    <div className="relative w-full max-w-6xl mx-auto flex items-center overflow-visible">
      <div className="flex flex-col justify-center items-center h-full mr-2">
        <button
          className="rounded-full bg-red-600 hover:bg-red-700 p-2 shadow disabled:opacity-40"
          aria-label="Previous slide"
          onClick={() => slide('prev')}
          disabled={isAnimating}
        >
          <svg width="22" height="22" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 15L6 9L12 3" stroke="white" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round"/>
          </svg>
        </button>
      </div>

      <div ref={wrapperRef} className="relative flex-1 overflow-hidden">
        <div
          ref={trackRef}
          className="flex items-stretch"
          style={{ width: `${((visibleCount + 2) / visibleCount) * 100}%` }}
          onTransitionEnd={handleTransitionEnd}
        >
          {cards.map(({ product, idx }, i) => (
            <div
              key={i}
              className="product-card flex-1 px-2 sm:px-3"
            >
              <div
                className="bg-white text-black rounded-2xl shadow-lg border-2 border-red-600 flex flex-col items-stretch overflow-hidden transition-transform hover:-translate-y-1"
                style={{ height: '340px', minHeight: '300px', maxHeight: '380px' }}
              >
                <div className="w-full flex items-center justify-center overflow-hidden" style={{ height: '50%' }}>
                  <img src={product.image} alt={product.title} className="w-full h-full object-cover shadow" style={{ objectFit: 'cover', height: '100%' }} />
                </div>
                <div className="flex-1 flex flex-col items-center pb-3 pt-3 px-3 sm:pb-5 sm:pt-5 sm:px-5 min-h-0" style={{ height: '60%', minHeight: 0, overflow: 'visible' }}>
                  <div className="w-full flex-1 flex flex-col justify-start min-h-0">
                    <div className="font-bold text-base sm:text-lg mb-2 mt-0 text-center">{product.title}</div>
                    <div
                      className="text-xs sm:text-sm opacity-80 mb-4 text-center wrap-break-word overflow-auto min-h-[4.2em] sm:min-h-[5em]"
                      style={{ wordBreak: 'break-word', lineHeight: '1.3em', display: 'block', minHeight: '4.2em' }}
                    >
                      {product.description}
                    </div>
                  </div>
                  {product.slug ? (
                    <Link
                      href={`/products/${product.slug}`}
                      className="px-3 py-1 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition w-full mt-auto text-xs sm:text-base border border-red-600 text-center block"
                      style={{ marginBottom: 0 }}
                    >
                      More
                    </Link>
                  ) : (
                    <button className="px-3 py-1 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition w-full mt-auto text-xs sm:text-base border border-red-600" style={{ marginBottom: 0 }}>More</button>
                  )}
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>

      <div className="flex flex-col justify-center items-center h-full ml-2">
        <button
          className="rounded-full bg-red-600 hover:bg-red-700 p-2 shadow disabled:opacity-40"
          aria-label="Next slide"
          onClick={() => slide('next')}
          disabled={isAnimating}
        >
          <svg width="22" height="22" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 3L12 9L6 15" stroke="white" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round"/>
          </svg>
        </button>
      </div>
    </div>
  );
};
