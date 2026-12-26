<script lang="ts">
    import {
        PanelLeftClose as SidebarClose,
        PanelLeftOpen as SidebarOpen,
        ChevronDown,
        Settings,
        LogOut,
    } from '@lucide/svelte/icons';
    import { stopPropagation } from '@/helpers.js';
    import { cubicOut } from 'svelte/easing';
    import { inertia, page } from '@inertiajs/svelte';
    import { fromAction } from 'svelte/attachments';
    import AuthenticatedSessionController from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
    import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
    import { onMount } from 'svelte';
    import { isDesktop, sidebar } from '@/shared/sidebar.svelte.js';

    let mounted = $state(false);
    let dropdownIsOpen = $state(false);

    function toggleDropdown() {
        dropdownIsOpen = !dropdownIsOpen;
    }

    function closeDropdown() {
        dropdownIsOpen = false;
    }

    onMount(() => {
        mounted = true;
    });

    function scaleFromTopRight(
        node: HTMLElement,
        { delay, duration }: { delay: number; duration: number },
    ) {
        return {
            delay,
            duration,
            easing: cubicOut,
            css: (t: number) => `
        transform: scale(${0.75 + t * 0.25});
        opacity: ${t};
        transform-origin: top right;`,
        };
    }
</script>

<svelte:window onclick={closeDropdown} />

<header class="sticky top-0 z-50 h-16 bg-white">
    <nav
        aria-label="Global"
        class="flex h-full items-center justify-between border-b border-zinc-200 p-4 lg:px-4"
    >
        <div class="flex items-center gap-x-4 lg:flex-1">
            <button
                onclick={() => sidebar.toggle()}
                type="button"
                class="inline-flex size-10 cursor-pointer items-center justify-center rounded-lg text-zinc-500 transition-colors duration-200 hover:bg-zinc-200/50 hover:text-zinc-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-200"
                aria-label="Toggle Sidebar"
            >
                <span class="sr-only">Toggle Sidebar</span>

                {#if !mounted}
                    <SidebarOpen class="size-5 lg:hidden" />
                    <SidebarClose class="hidden size-5 lg:block" />
                {:else if sidebar.isOpen ?? isDesktop.current}
                    <SidebarClose class="size-5" />
                {:else}
                    <SidebarOpen class="size-5" />
                {/if}
            </button>

            <!-- Separator -->
            <div
                class="hidden lg:block lg:h-6 lg:w-px lg:bg-zinc-200"
                aria-hidden="true"
            ></div>

            <div class="hidden lg:flex lg:shrink-0 lg:items-center lg:gap-2">
                <img
                    src="{page.props.asset.url}/icons/logo.svg"
                    alt="logo"
                    class="size-8"
                />
                <span class="text-xl font-semibold">{page.props.app.name}</span>
            </div>
        </div>

        <div class="hidden lg:flex lg:gap-x-12"></div>

        <div class="flex flex-1 items-center justify-end gap-x-4">
            <!-- Separator -->
            <div
                class="hidden lg:block lg:h-6 lg:w-px lg:bg-zinc-200"
                aria-hidden="true"
            ></div>

            <!-- Profile dropdown -->
            <div class="relative">
                <button
                    onclick={stopPropagation(toggleDropdown)}
                    type="button"
                    class="-m-1.5 flex cursor-pointer items-center p-1.5"
                    id="user-menu-button"
                    aria-expanded="false"
                    aria-haspopup="true"
                >
                    <span class="sr-only">Open user menu</span>

                    <span
                        class="flex size-8 items-center justify-center rounded-full bg-zinc-100 text-zinc-900"
                    >
                        {page.props.auth.user.name.charAt(0).toUpperCase()}
                    </span>

                    <span class="hidden lg:flex lg:items-center">
                        <span
                            class="ml-4 text-base/6 font-semibold text-zinc-900"
                            aria-hidden="true"
                        >
                            {page.props.auth.user.name}
                        </span>
                        <ChevronDown class="ml-2 size-5 text-zinc-400" />
                    </span>
                </button>

                <!-- Dropdown menu, show/hide based on dropdownIsOpen state. -->
                {#if dropdownIsOpen}
                    <div
                        transition:scaleFromTopRight={{
                            delay: 0,
                            duration: 100,
                        }}
                        class="absolute right-0 z-10 mt-2.5 w-32 rounded-md bg-white py-2 shadow-lg ring-1 ring-zinc-900/5 focus:outline-hidden"
                        role="menu"
                        aria-orientation="vertical"
                        aria-labelledby="user-menu-button"
                        tabindex="-1"
                    >
                        <a
                            {@attach fromAction(inertia, () => ({}))}
                            href={ProfileController.edit().url}
                            class="flex w-full items-center gap-2 px-3 py-2 text-left text-base text-zinc-900 hover:bg-zinc-100"
                            role="menuitem"
                            tabindex="-1"
                            id="user-menu-item-0"
                        >
                            <Settings class="size-4" />
                            <span>Settings</span>
                        </a>
                        <button
                            {@attach fromAction(inertia, () => ({
                                href: AuthenticatedSessionController.destroy()
                                    .url,
                                method: AuthenticatedSessionController.destroy()
                                    .method,
                            }))}
                            type="button"
                            class="flex w-full cursor-pointer items-center gap-2 px-3 py-2 text-left text-base text-zinc-900 hover:bg-zinc-100"
                            role="menuitem"
                            tabindex="-1"
                            id="user-menu-item-1"
                        >
                            <LogOut class="size-4" />
                            <span>Sign out</span>
                        </button>
                    </div>
                {/if}
            </div>
        </div>
    </nav>
</header>
