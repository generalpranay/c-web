<?php get_header(); ?>

<!-- Hero Section: The Weekly Pulse -->
<section class="relative overflow-hidden pt-xl pb-20">
    <div class="max-w-container-max mx-auto px-gutter relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-lg items-center">
        <div class="text-center lg:text-left">
            <span class="inline-block bg-secondary-container text-on-secondary-container px-4 py-1 rounded-full font-label-sm text-label-sm mb-md uppercase tracking-widest">Fresh Perspectives</span>
            <h1 class="font-headline-xl text-headline-xl text-on-background mb-sm leading-tight">
                The <span class="text-primary italic">Weekly</span> Pulse
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant mb-lg max-w-lg mx-auto lg:mx-0">
                Curated stories built on human curiosity, not algorithmic noise. Join 50,000+ neighbors sharing the heart of what matters.
            </p>
            <form class="js-newsletter-form flex flex-col sm:flex-row gap-sm max-w-md mx-auto lg:mx-0">
                <label class="sr-only" for="newsletter-email-hero">Email address</label>
                <input class="flex-grow rounded-xl border-none bg-surface-container-lowest px-6 py-4 font-body-md focus:ring-2 focus:ring-primary-container text-on-surface transition-all"
                       id="newsletter-email-hero" name="email" autocomplete="email" required
                       placeholder="Enter your email" type="email"/>
                <button class="bg-primary text-on-primary px-8 py-4 rounded-xl font-headline-md text-headline-md font-bold shadow-lg hover:shadow-xl transition-all hover:-translate-y-1 active:translate-y-0"
                        type="submit">
                    Join Us
                </button>
            </form>
            <p class="mt-sm font-label-sm text-label-sm text-on-surface-variant opacity-70">No spam. Just heart. Once a week.</p>
        </div>
        <div class="relative flex justify-center items-center">
            <div class="relative w-full max-w-md aspect-square bg-tertiary-container rounded-[20%_40%_30%_50%] overflow-hidden">
                <img class="w-full h-full object-cover mix-blend-multiply opacity-90"
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuACHE36YakINdYfF9lysU9BN8lsnlb1fF_A0YpqPbH2G6NmPcnIGIPEDGmUXN82A-xB0PMIA2n83iiKrCn8U7M2PsmQjlAKVSUzRUm6l9PG36Xz82QqxVal0BuZrmK81zvEIZaRfnNh-BZRpM-czzY94iS8p1rINn1P0U8wwDZ6PAv2AUb-dZajqFfAKNOUPG4rIFT-BuICSTStE8brcrQt-3yguC_j7T3YMvImZKncg_QvVFIMjBW_Xt70Nz4WtH5EprxjCAAOzFj3"
                     alt="A warm, candid photograph of a diverse group of three friends sitting on a sunny outdoor park bench, laughing and sharing a physical magazine."/>
            </div>
            <div class="absolute -top-4 -right-4 bg-secondary-container p-4 rounded-full shadow-lg rotate-12">
                <span class="material-symbols-outlined text-on-secondary-container text-4xl" style="font-variation-settings: 'FILL' 1;">favorite</span>
            </div>
            <div class="absolute -bottom-8 -left-8 bg-primary-container p-6 rounded-xl shadow-lg -rotate-6">
                <span class="material-symbols-outlined text-on-primary-container text-5xl" style="font-variation-settings: 'FILL' 1;">auto_stories</span>
            </div>
        </div>
    </div>
</section>

<!-- Featured Stories Section -->
<section class="py-xl bg-surface-container-lowest">
    <div class="max-w-container-max mx-auto px-gutter">
        <div class="flex flex-col md:flex-row justify-between items-end mb-lg gap-md">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-background">This Week's Curations</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Hand-picked by our editors for the curious mind.</p>
            </div>
            <a class="font-label-md text-label-md text-primary font-bold flex items-center gap-xs hover:underline" href="#">
                View All Stories <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-md">

            <div class="group flex flex-col bg-surface rounded-xl overflow-hidden tonal-elevation border border-outline-variant/30 hover:-translate-y-2 transition-transform duration-300">
                <div class="h-64 overflow-hidden relative">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuChZocq39R1TqsN1HEyJM7lc3GGElIbW3s08xmkRr1DH6UPJZJvwvu24cPOSopr10IFXu27QF6D-fzyWszgy5p79EVhv0Euy0ojMiNJAoI_3EOej8y6DiaTr2H1Qra4-4KyMCWE5HHhYCG_Q-wcIhwuw4gx_0RFRp-22mfKp7dQWcAk_Sxb0XxWB8r2A0Q4L_aN2h5n4YWzCNVlXN8N_nnFFDvMmu6SkIYxB7Z78uIrE2Sgi2cTmYVul4ffE3walWcn_1t_6_l4T2pa"
                         alt="A close-up photograph of a hand holding a steaming ceramic mug of coffee against a rainy window."/>
                    <span class="absolute top-4 left-4 bg-tertiary text-on-tertiary px-3 py-1 rounded-full font-label-sm text-label-sm">Life</span>
                </div>
                <div class="p-md flex-grow flex flex-col">
                    <h3 class="font-headline-md text-headline-md mb-sm group-hover:text-primary transition-colors">The Art of Slow Mornings</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-md line-clamp-2">How reclaiming your first hour can redefine your entire outlook on the creative process.</p>
                    <div class="mt-auto flex items-center gap-sm">
                        <div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center font-bold text-on-secondary-fixed">MB</div>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface">Maya Brooks</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant opacity-70">6 min read</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group flex flex-col bg-surface rounded-xl overflow-hidden tonal-elevation border border-outline-variant/30 hover:-translate-y-2 transition-transform duration-300">
                <div class="h-64 overflow-hidden relative">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCm9oSJhEepiJuZ61jsIn3geOZzYNCeiEX0EsKYXE-BsiHe4OPv44tRbB-32rChyTaHer8tGzVfpzZ7S6vfGsekh6jwqOjdhpSE2iga2cQItVf1iyRHOWh5FgMBkZWmWOI3zeD-6F6GJR5cFgrdy_k5r6xaSc1PV8wkd89Y_NYVWgwsKR9SfZqBHq813DI31CyL-nRUUE0RsnaHWSiQgETUoiYknZeViX5x9tSOvnzF6CCw0LA-Dl03o_4RAbZPJdWvmA8DL7Bh4IMB"
                         alt="A vibrant shot of a neighborhood community garden where people of various ages are working together."/>
                    <span class="absolute top-4 left-4 bg-secondary text-on-secondary px-3 py-1 rounded-full font-label-sm text-label-sm">Community</span>
                </div>
                <div class="p-md flex-grow flex flex-col">
                    <h3 class="font-headline-md text-headline-md mb-sm group-hover:text-primary transition-colors">Neighborhood Roots</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-md line-clamp-2">The small acts of local kindness that are building stronger cities from the ground up.</p>
                    <div class="mt-auto flex items-center gap-sm">
                        <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center font-bold text-on-primary-fixed">JT</div>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface">Julian Thorne</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant opacity-70">8 min read</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group flex flex-col bg-surface rounded-xl overflow-hidden tonal-elevation border border-outline-variant/30 hover:-translate-y-2 transition-transform duration-300">
                <div class="h-64 overflow-hidden relative">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuDLaM7PBYYtHHo3sPupefrUJKbc7BmwIDu360njZ7rE93YlhSnhbGx270Cagmx2l9r6zQo4Yj7EwPIW8ndnXkqRAdhkuK2RU5vhf0fAD-Z_5jNxfzF7eOSfteg7FRAa2Xm7TJQSoih95HpoEqKYU5QDzFcLRRyg3uyksssjEMsM6pdYRRzPYbgWYZYem6eXvKqctyWHO6zhH9a7s6DpSHvnzbD1h8dbIORtDaRAxbLoPii4wLt96-LiyoxmLrjIO7RXQWofQKV-apB7"
                         alt="A beautiful, cluttered artist's desk filled with sketches, open notebooks, and paintbrushes."/>
                    <span class="absolute top-4 left-4 bg-primary text-on-primary px-3 py-1 rounded-full font-label-sm text-label-sm">Craft</span>
                </div>
                <div class="p-md flex-grow flex flex-col">
                    <h3 class="font-headline-md text-headline-md mb-sm group-hover:text-primary transition-colors">Finding the Analog Flow</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-md line-clamp-2">Why physical notebooks and tactile tools are making a comeback in our daily workflows.</p>
                    <div class="mt-auto flex items-center gap-sm">
                        <div class="w-10 h-10 rounded-full bg-tertiary-fixed flex items-center justify-center font-bold text-on-tertiary-fixed">EF</div>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface">Elena Frost</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant opacity-70">4 min read</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Community Spotlight (Bento Grid) -->
<section class="py-xl bg-surface">
    <div class="max-w-container-max mx-auto px-gutter">
        <div class="text-center mb-xl">
            <h2 class="font-headline-lg text-headline-lg text-on-background">Community Spotlight</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">Celebrating the humans behind the curiosity. Real stories from our subscribers.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 grid-rows-2 gap-base h-auto md:h-[600px]">

            <div class="md:col-span-2 md:row-span-2 bg-secondary-container rounded-3xl p-lg flex flex-col justify-end relative overflow-hidden tonal-elevation">
                <div class="absolute top-0 right-0 w-48 h-48 bg-white/20 rounded-full -mr-24 -mt-24 blur-3xl"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-sm mb-md">
                        <span class="material-symbols-outlined text-on-secondary-container" style="font-variation-settings: 'FILL' 1;">stars</span>
                        <span class="font-label-md text-label-md uppercase tracking-wider text-on-secondary-container">Member of the Month</span>
                    </div>
                    <h3 class="font-headline-lg text-headline-lg text-on-secondary-container mb-sm">Meet Sam, the urban beekeeper from Portland.</h3>
                    <p class="font-body-md text-body-md text-on-secondary-container/80 mb-md">"InsightCorp helps me stay connected to global ideas while I'm tending to my local hives."</p>
                    <button class="bg-on-secondary-container text-secondary-container px-6 py-3 rounded-full font-label-md text-label-md">Read Sam's Story</button>
                </div>
            </div>

            <div class="md:col-span-2 bg-tertiary-container rounded-3xl p-md flex items-center gap-md tonal-elevation">
                <div class="w-20 h-20 shrink-0 rounded-full border-4 border-white/30 overflow-hidden">
                    <img class="w-full h-full object-cover"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCAUFP7OQLeUHmK44KTtXzLAwqYYX8VpJArNR8IXC2ZdnzvaXb9To5wYrDpUkhZEXHmKGD2CCWb803awEKvaKGhoYKw64__RaNeJRCg6yHWH2il8u9XQUb4tWJBrNiPLN_jBDRvZH1d2qFkrfJ-faWH4O70lLt-0qhnjSl00xV7SNtsCIrk8vUmPG0jUw10zmLPgr7SXc97JJwTSj5ID_0j4mCoNX1yTUMetEIAFjqRCOA2nQ1rcR6celr_BAP5kYAalJN4CF9f9U6i"
                         alt="Portrait of an elderly man with kind eyes smiling warmly."/>
                </div>
                <div>
                    <p class="font-headline-md text-headline-md text-on-tertiary-container">New Local Chapter</p>
                    <p class="font-body-md text-body-md text-on-tertiary-container/80">London readers are meeting this Saturday at Hyde Park.</p>
                </div>
            </div>

            <div class="bg-primary-container rounded-3xl p-md flex flex-col justify-center items-center text-center tonal-elevation">
                <span class="material-symbols-outlined text-on-primary-container text-5xl mb-sm">volunteer_activism</span>
                <p class="font-label-md text-label-md text-on-primary-container">5,200+ Books Donated</p>
            </div>

            <div class="bg-surface-container-high rounded-3xl p-md flex flex-col justify-center tonal-elevation border border-primary/10">
                <p class="font-body-md text-body-md italic text-on-surface-variant">"The only newsletter that makes me feel more human every time I open it."</p>
                <p class="font-label-sm text-label-sm mt-sm font-bold">— Sarah G.</p>
            </div>

        </div>
    </div>
</section>

<!-- From the Archive -->
<section class="py-xl bg-surface-container-low overflow-hidden">
    <div class="max-w-container-max mx-auto px-gutter mb-lg">
        <h2 class="font-headline-lg text-headline-lg text-on-background">From the Archive</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">Classic reads that still spark joy.</p>
    </div>
    <div class="flex gap-md px-gutter overflow-x-auto pb-md" style="scrollbar-width:none;">

        <div class="min-w-[300px] bg-white p-sm rounded-xl hand-drawn-border border-2 border-secondary tonal-elevation">
            <img class="w-full h-40 object-cover rounded-lg mb-sm"
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuA9dHVm0_EU0q2h_MoX5GpG6bMaVjBe_FY-LNWdtLoEvskSLNCuf5a04PNIYwG75dfkk-jLB0JtzY2H3zCD_C1zCFJxmkHeMD9yu4531_x5vmUrouycAKLjO-7OfvXjLOh6XwlQowrQhflG2QNGGxtsfE0ZDuS8GnzviXbwgEZuf2hOdBWAgcCbV_TgRsBiwWwpfp9yKKI5kiBH21lE_moozwebKSKd0T-NB1QIeVWJyCWvjP1AFB9Qt9GhodQ86CJj6-1VmSB6623s"
                 alt="Vintage-style illustration of a quill pen and ink bottle on parchment."/>
            <p class="font-label-sm text-label-sm text-secondary uppercase mb-xs">Issue #042</p>
            <h4 class="font-headline-md text-headline-md mb-sm">The Lost Art of Letter Writing</h4>
        </div>

        <div class="min-w-[300px] bg-white p-sm rounded-xl hand-drawn-border border-2 border-tertiary tonal-elevation">
            <img class="w-full h-40 object-cover rounded-lg mb-sm"
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuD4k5JEwBGI4FMf28P3Ypr0hKosrzRTWgZ7DDvQxF3bkc3GXFGm41XNswii1rWxHFEhIhfQyiVnf-bwLxAd-BWYliXAONzO3tDGV1yCXhufLoG-6O5T5ECZVQfGprCDlfigLOJ54KqMVGbEYZLcLMLOA4ZNCPE3FbYiN2ggtmH6XeZyhF9Z9mL6E_Ws5DuvxJDM3BmZrjRzpnNFR7bR2NVgvoS-R-qrlX3RXrWJgz29Vo3VKLrxByWXM4HXC7tMRpXZcm60lV6zYZee"
                 alt="Warm illustration of a cozy bookstore at night glowing onto a cobblestone street."/>
            <p class="font-label-sm text-label-sm text-tertiary uppercase mb-xs">Issue #012</p>
            <h4 class="font-headline-md text-headline-md mb-sm">Why We Need Physical Spaces</h4>
        </div>

        <div class="min-w-[300px] bg-white p-sm rounded-xl hand-drawn-border border-2 border-primary tonal-elevation">
            <img class="w-full h-40 object-cover rounded-lg mb-sm"
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuAx_OcRHSxCW5z1pHiFF2LKcpxTI1l1ah1XflWsDZmJyDk1YYZrVJP2pKeLe2-KzxGQy5Tftt769RuYjGbC2gSAKrB3wzOOIl9T138VHg9th4miI7tBaY3qAeDcN4m1uKEkgxx5pdBrjJXsr3WqqlB2mw2zBMTFxJ3mqVDo3doFnfXBj9Q-pR7nUI9wF4CHwvLXHwvPk-tI13gT37z6jruA6AXk6IlgE8rP_TM87Oi6xBPXvpbk6OgX5bYy5paXEegNGkuQWl5J534G"
                 alt="Playful illustration of diverse people dancing in a circle."/>
            <p class="font-label-sm text-label-sm text-primary uppercase mb-xs">Issue #088</p>
            <h4 class="font-headline-md text-headline-md mb-sm">The Science of Shared Laughter</h4>
        </div>

        <div class="min-w-[300px] bg-white p-sm rounded-xl hand-drawn-border border-2 border-on-surface-variant/30 tonal-elevation">
            <img class="w-full h-40 object-cover rounded-lg mb-sm"
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuD2GXe44v03_cfBOEc7LAxG8aVhESPRChlasPjnpDeSXWIWXSA_EwpbrpCh2ja5UN--_jZs-vhn1pCmG9nFTfc_pVl9mEg8eaCz3h6kyxubzLOtLtoNmaonPUzlXBMcd8OMVUsN97Ac80lG_Y7GDY7xnEr4dLN5rtNlREzV50bux_nK3nNUwrQOayB4n3p2JIqUkgb9u3XwHF6ttD3LjUaSnO5i8cgkUMweJD0_A26EzeeEprRsVIuoJZfHp6t-cUxahxXDP-JfeFwg"
                 alt="Artistic photograph of a wildflower growing through a crack in city pavement."/>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-xs">Issue #105</p>
            <h4 class="font-headline-md text-headline-md mb-sm">Resilience in the Concrete Jungle</h4>
        </div>

    </div>
</section>

<!-- Meet the Editors -->
<section class="py-xl">
    <div class="max-w-container-max mx-auto px-gutter">
        <div class="text-center mb-xl">
            <h2 class="font-headline-lg text-headline-lg text-on-background">Human-First Authorship</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant">We don't use bots. Every word is written, edited, and loved by us.</p>
        </div>
        <div class="flex flex-wrap justify-center gap-xl">

            <div class="text-center group">
                <div class="w-40 h-40 mx-auto rounded-full p-2 border-4 border-dashed border-primary mb-md group-hover:rotate-6 transition-transform">
                    <img class="w-full h-full object-cover rounded-full"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuA0DQZFmvQVve8g8qyWCCF3Nprll49lqUA-V6Owu_A7jJrvpfPM92wbZhkPK1Ip-060a3XCXSb9beIOlo9yr7VNby8WQgyiylt-XiUUCt6VcVW48icWYPJBFbnCdwrpLJXzMGSOxSFEZM5pqTbdQZJEjgaKP8jZrvPCJZUgqf2SjM31guHdZ6FjtAzwGJSAJc5kpJTh3HW9UWPIMtSftpCUwp_1vpbknc0NEqCbvmu3p4O36XSvGdcnmyOVH0uoOHgaOUI2b8pM1FkG"
                         alt="Clara Jenkins, Chief Curiosity Officer."/>
                </div>
                <h4 class="font-headline-md text-headline-md">Clara Jenkins</h4>
                <p class="font-label-md text-label-md text-primary">Chief Curiosity Officer</p>
            </div>

            <div class="text-center group">
                <div class="w-40 h-40 mx-auto rounded-full p-2 border-4 border-dashed border-secondary mb-md group-hover:-rotate-6 transition-transform">
                    <img class="w-full h-full object-cover rounded-full"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCo4Lrxu22uY_Nfq5PF2O3eMCoVgFo2jp1hQtYodKIOEWS-yplAk5O0Pw_K6bZs5nmQ1h4fGe7jPjxhhTjPMvGgdK4qworLRziGmWRQbUXxyHpDsK0Dr3__IsOhtIqZh2Uf7tgurHSVuds8JtJuRqxO8CQkSdZz7Yvx6zNwIjNdIeQ01HYZ4n9t6qWKZ6LERGqoN7MDzqJe8zUvrZg-oV-BcAppPwyDNW-VCnhez-yB0bRQWAw2bixStLi7wi8B7EpN5h6VtToHNqHF"
                         alt="Marcus Vane, Culture Lead."/>
                </div>
                <h4 class="font-headline-md text-headline-md">Marcus Vane</h4>
                <p class="font-label-md text-label-md text-secondary">Culture Lead</p>
            </div>

            <div class="text-center group">
                <div class="w-40 h-40 mx-auto rounded-full p-2 border-4 border-dashed border-tertiary mb-md group-hover:rotate-12 transition-transform">
                    <img class="w-full h-full object-cover rounded-full"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7skHKskJ9WKN6LJ1I7srceeSGBK9dwpGhLQC3LHsatcBBcB9ESzz5Ex-q4nBCF_ORFgYqt-zgVkIwwGR6tmLjvMRh_M5TVTVQbONbu0OBMW4cHZWyOwiEM0W-HQ6nrXqY-_l2t9X4ER1AjnAZqzPNXIdK-HrSgBOlVdakZtY0fKXCzy7IXo-tPwoCBe9lkWpptGj5zRobUE3hBBGNaSWaI73IHkPDLyZCs-xyVtnh5pcun3Rc2x_BuNx2V0VOUo-AazE3iHx0HDH_"
                         alt="Sasha Li, Visual Storyteller."/>
                </div>
                <h4 class="font-headline-md text-headline-md">Sasha Li</h4>
                <p class="font-label-md text-label-md text-tertiary">Visual Storyteller</p>
            </div>

        </div>
    </div>
</section>

<!-- Newsletter CTA Final -->
<section class="max-w-container-max mx-auto px-gutter mb-xl">
    <div class="bg-primary text-on-primary rounded-[40px] p-lg md:p-xl text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <div class="absolute top-0 left-0 w-64 h-64 border-8 border-white rounded-full -ml-32 -mt-32"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 border-8 border-white rounded-full -mr-48 -mb-48"></div>
        </div>
        <div class="relative z-10">
            <h2 class="font-headline-xl text-headline-xl mb-md">Ready to join the pulse?</h2>
            <p class="font-body-lg text-body-lg mb-lg max-w-xl mx-auto opacity-90">
                Join our growing community of 50,000+ curious souls. No algorithms, no bots, just heart-centered stories delivered to your inbox.
            </p>
            <form class="js-newsletter-form flex flex-col sm:flex-row gap-sm justify-center max-w-lg mx-auto">
                <label class="sr-only" for="newsletter-email-cta">Email address</label>
                <input class="px-6 py-4 rounded-xl border-none text-on-surface focus:ring-4 focus:ring-white/20 sm:w-80"
                       id="newsletter-email-cta" name="email" autocomplete="email" required
                       placeholder="hello@yourstory.com" type="email"/>
                <button class="bg-white text-primary px-10 py-4 rounded-xl font-headline-md text-headline-md font-bold hover:bg-secondary-container hover:text-on-secondary-container transition-all"
                        type="submit">Sign Me Up!</button>
            </form>
        </div>
    </div>
</section>

<?php get_footer(); ?>
