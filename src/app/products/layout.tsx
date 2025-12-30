import React from 'react';
import { ProductSidebar } from '@/components/layout/ProductSidebar';

export default function ProductsLayout({
    children,
}: {
    children: React.ReactNode;
}): JSX.Element {
    return (
        <div className="min-h-screen bg-slate-50">
            {/* 
                We remove the padding-top here because the individual pages 
                often have a Hero section that wants to be full-width at the top.
                However, to make the sidebar sit correctly with the content, 
                we might need to adjust the page structure.
                
                Strategy:
                The PageHero in the children usually takes full width. 
                If we put the sidebar next to it, the Hero will be squeezed.
                
                Better Approach:
                The Sidebar should probably only appear *below* the Hero section, 
                alongside the main content. But since the Hero is part of the `page.tsx`,
                we can't easily inject the sidebar "in the middle" of the page component 
                from the layout level without restructuring every page.

                Alternative "Floating" Sidebar:
                We can have the layout render the sidebar, but maybe sticky on the left?
                
                Let's stick to a standard layout:
                Top: Navigation (Global)
                Main:
                   - If PageHero is present, it spans full width (it's in the child).
                   - BUT, the user wants "complete site navigation on each screen left bar".
                   
                If I wrap everything in a flex container, the Hero will be sidebar-constrained.
                That is actually okay and often preferred for "Dashboard" or "Documentation" style layouts,
                but for a Marketing/Product site, usually the Hero is full width.

                Let's look at the Legacy site's `product_sidebar.php`. 
                It was included in `contentInnerLeft`. So it WAS side-by-side with content.
                The legacy site did NOT have massive full-width hero banners on product pages 
                (except maybe the slider on home). The product pages had a main content area.

                Current Design: 
                My `PageHero` is full width `h-[50vh]`. 
                
                Compromise:
                I will render the `children` (Page) as is.
                I will allow the `Page` to handle the Hero.
                BUT, the `Page` needs to be responsible for the layout split *after* the hero.
                
                Wait, that requires editing EVERY page file.
                
                Easiest way to satisfy "Left Bar" requirement globally:
                Put the sidebar in the Layout.
                Let it encroach on the Hero? No, that looks bad.
                
                User said: "use the smae iamges.. but i think thats all done.. the oissue is the design... i need cmplete site naviagatiohn on each sscreen left bar maybe"

                Let's try a layout where the sidebar is always visible on the left, 
                even if it squeezes the hero slightly, OR we push the content down.

                Actually, looking at `PanasonicPage`... it has a `main`.
                
                Let's UPDATE `PanasonicPage` (and others) to accept a `sidebar` prop? No.
                
                Let's create a layout that provides a 2-column grid.
                The Hero will have to live INSIDE the right column if we do this at the layout level.
                This effectively turns the site into a "Sidebar Layout" for all product pages.
                This is likely what the user expects given the legacy site structure.
            */}

            <div className="container mx-auto px-6 py-10">
                <div className="relative flex flex-col gap-8 lg:flex-row">
                    {/* Sticky Sidebar */}
                    <aside className="hidden w-80 shrink-0 lg:block">
                        <div className="sticky top-24">
                            <ProductSidebar />
                        </div>
                    </aside>

                    {/* Main Content Area */}
                    <div className="min-w-0 flex-1">
                        {children}
                    </div>
                </div>
            </div>
        </div>
    );
}
