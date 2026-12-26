<?php

it('opens the sidebar and offsets content on desktop initial load', function () {
    loginAsUser();

    $page = visit('/dashboard')->on()->desktop();

    $page->assertNoJavaScriptErrors()
        ->assertPresent('#sidebar');

    $layout = $page->script(<<<'JS'
        () => {
            const sidebar = document.querySelector('#sidebar');
            const content = sidebar?.nextElementSibling;
            const toggleButton = document.querySelector('button[aria-label="Toggle Sidebar"]');
            const contentStyle = content ? getComputedStyle(content) : null;
            const sidebarRect = sidebar?.getBoundingClientRect();

            return {
                sidebarClass: sidebar?.className ?? '',
                contentClass: content?.className ?? '',
                sidebarLeft: sidebarRect?.left ?? null,
                contentPaddingLeft: contentStyle?.paddingLeft ?? '',
                hasCloseIcon: Boolean(toggleButton?.querySelector('.lucide-panel-left-close')),
            };
        }
    JS);

    expect($layout['contentClass'])->toContain('lg:pl-72')
        ->and($layout['contentPaddingLeft'])->toBe('288px')
        ->and($layout['sidebarClass'])->toContain('lg:translate-x-0')
        ->and($layout['sidebarLeft'])->toBe(0)
        ->and($layout['hasCloseIcon'])->toBeTrue();
});

it('hides the sidebar and keeps content unpadded on mobile initial load', function () {
    loginAsUser();

    $page = visit('/dashboard')->on()->mobile();

    $page->assertNoJavaScriptErrors()
        ->assertPresent('#sidebar');

    $layout = $page->script(<<<'JS'
        () => {
            const sidebar = document.querySelector('#sidebar');
            const content = sidebar?.nextElementSibling;
            const toggleButton = document.querySelector('button[aria-label="Toggle Sidebar"]');
            const contentStyle = content ? getComputedStyle(content) : null;
            const sidebarRect = sidebar?.getBoundingClientRect();

            return {
                sidebarClass: sidebar?.className ?? '',
                contentClass: content?.className ?? '',
                contentPaddingLeft: contentStyle?.paddingLeft ?? '',
                sidebarRight: sidebarRect?.right ?? 0,
                hasOpenIcon: Boolean(toggleButton?.querySelector('.lucide-panel-left-open')),
            };
        }
    JS);

    expect($layout['contentClass'])->toContain('pl-0')
        ->and($layout['contentPaddingLeft'])->toBe('0px')
        ->and($layout['sidebarClass'])->toContain('-translate-x-[calc(100%+3rem)]')
        ->and($layout['sidebarRight'])->toBeLessThanOrEqual(0)
        ->and($layout['hasOpenIcon'])->toBeTrue();
});

it('toggles the sidebar and content padding on desktop', function () {
    loginAsUser();

    $page = visit('/dashboard')->on()->desktop();

    $page->click('Toggle Sidebar');

    $closed = $page->script(<<<'JS'
        () => {
            const sidebar = document.querySelector('#sidebar');
            const content = sidebar?.nextElementSibling;
            const toggleButton = document.querySelector('button[aria-label="Toggle Sidebar"]');

            return {
                sidebarClass: sidebar?.className ?? '',
                contentClass: content?.className ?? '',
                hasOpenIcon: Boolean(toggleButton?.querySelector('.lucide-panel-left-open')),
            };
        }
    JS);

    expect($closed['contentClass'])->toContain('pl-0')
        ->and($closed['contentClass'])->not->toContain('lg:pl-72')
        ->and($closed['sidebarClass'])->toContain('-translate-x-[calc(100%+3rem)]')
        ->and($closed['hasOpenIcon'])->toBeTrue();

    $page->click('Toggle Sidebar')
        ->assertNoJavaScriptErrors();

    $opened = $page->script(<<<'JS'
        () => {
            const sidebar = document.querySelector('#sidebar');
            const content = sidebar?.nextElementSibling;
            const toggleButton = document.querySelector('button[aria-label="Toggle Sidebar"]');

            return {
                sidebarClass: sidebar?.className ?? '',
                contentClass: content?.className ?? '',
                hasCloseIcon: Boolean(toggleButton?.querySelector('.lucide-panel-left-close')),
            };
        }
    JS);

    expect($opened['contentClass'])->toContain('lg:pl-72')
        ->and($opened['sidebarClass'])->toContain('translate-x-0')
        ->and($opened['hasCloseIcon'])->toBeTrue();
});
