<script setup lang="ts">
import { computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import {
    LayoutGrid, Users, Shield, CircleUser,
    Bell, Plus, Radiation, LogOut, LogIn, ShieldCheck,
} from '@lucide/vue'
import {
    Sidebar, SidebarContent, SidebarFooter, SidebarHeader,
    SidebarMenu, SidebarMenuItem, SidebarMenuButton,
    SidebarGroup, SidebarGroupLabel, SidebarGroupContent,
} from '@/components/ui/sidebar'
import { logout } from '@/routes'
import { index as feedIndex } from '@/routes/feed'
import { index as playersIndex } from '@/routes/players'
import { index as clansIndex } from '@/routes/clans'
import { show as userShow } from '@/routes/users'
import { index as notifIndex } from '@/routes/notifications'
import { create as clanCreate, show as clanShow } from '@/routes/clans'
import { edit as profileEdit } from '@/routes/profile'
import { dashboard as adminDashboard } from '@/routes/admin'

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)
const unread = computed(() => (page.props.unreadNotifications as number) ?? 0)
const url = computed(() => page.url)

function isActive(path: string) { return url.value.startsWith(path) }
function doLogout() { router.post(logout().url) }
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader class="border-b border-[#3d3530] bg-gradient-to-b from-[#1a1714] to-[#100e0c]">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="feedIndex().url" class="flex items-center gap-2.5 no-underline">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#ff9438] to-[#e8650a] shadow-lg shadow-[#ff7b1a44]">
                                <Radiation class="h-4.5 w-4.5 text-white" :size="18" />
                            </span>
                            <span class="font-display text-lg tracking-wide font-semibold">
                                <span class="text-gradient-fire">RUST</span><span class="text-[#f5f0e8]">STREET</span>
                            </span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="bg-[#100e0c]">
            <SidebarGroup>
                <SidebarGroupLabel class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a7e72]">Main</SidebarGroupLabel>
                <SidebarGroupContent>
                    <SidebarMenu>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child :is-active="isActive('/feed')" class="rs-side-link">
                                <Link :href="feedIndex().url"><LayoutGrid :size="17" /><span class="text-[13.5px]">Feed</span></Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child :is-active="isActive('/players')" class="rs-side-link">
                                <Link :href="playersIndex().url"><Users :size="17" /><span class="text-[13.5px]">Players</span></Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child :is-active="isActive('/clans')" class="rs-side-link">
                                <Link :href="clansIndex().url"><Shield :size="17" /><span class="text-[13.5px]">Clans</span></Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>

            <SidebarGroup v-if="auth">
                <SidebarGroupLabel class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a7e72]">Social</SidebarGroupLabel>
                <SidebarGroupContent>
                    <SidebarMenu>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child class="rs-side-link">
                                <Link :href="userShow(auth.name).url"><CircleUser :size="17" /><span class="text-[13.5px]">My Profile</span></Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child :is-active="isActive('/notifications')" class="rs-side-link">
                                <Link :href="notifIndex().url" class="relative">
                                    <Bell :size="17" /><span class="text-[13.5px]">Notifications</span>
                                    <span v-if="unread > 0" class="ml-auto flex h-5 min-w-5 animate-pulse-glow items-center justify-center rounded-full bg-gradient-to-br from-[#ff9438] to-[#e8650a] px-1.5 text-[10px] font-bold text-white">{{ unread }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>

            <SidebarGroup v-if="auth">
                <SidebarGroupLabel class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a7e72]">My Clans</SidebarGroupLabel>
                <SidebarGroupContent>
                    <SidebarMenu>
                        <SidebarMenuItem v-for="clan in (auth.active_clans ?? [])" :key="clan.id">
                            <SidebarMenuButton as-child class="rs-side-link">
                                <Link :href="clanShow(clan.slug).url" class="flex items-center gap-2">
                                    <img :src="clan.avatar_url ?? '/images/default-clan-avatar.png'" :alt="clan.name" class="h-6 w-6 rounded-md border border-[#3d3530] object-cover" />
                                    <span class="truncate text-[13.5px]">{{ clan.name }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child class="rs-side-link rs-side-link--accent">
                                <Link :href="clanCreate().url"><Plus :size="17" /><span class="text-[13.5px] font-medium">Create Clan</span></Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>

            <SidebarGroup v-if="auth?.is_admin">
                <SidebarGroupLabel class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a7e72]">Admin</SidebarGroupLabel>
                <SidebarGroupContent>
                    <SidebarMenu>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child :is-active="isActive('/admin')" class="rs-side-link rs-side-link--admin">
                                <Link :href="adminDashboard().url"><ShieldCheck :size="17" /><span class="text-[13.5px] font-semibold">Admin Panel</span></Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter class="border-t border-[#3d3530] bg-gradient-to-t from-[#1a1714] to-[#100e0c] p-3">
            <!-- Auth user card -->
            <div v-if="auth" class="flex items-center gap-3 rounded-xl bg-[#ffffff06] p-2 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:p-1.5">
                <img
                    :src="auth.avatar_url ?? '/images/default-avatar.png'"
                    :alt="auth.name"
                    class="h-9 w-9 flex-shrink-0 rounded-full border-2 border-[#ff7b1a] object-cover shadow-lg shadow-[#ff7b1a33]"
                />
                <div class="min-w-0 flex-1 group-data-[collapsible=icon]:hidden">
                    <p class="truncate text-sm font-semibold text-[#f5f0e8]">{{ auth.name }}</p>
                    <Link :href="profileEdit().url" class="text-xs text-[#8a7e72] transition-colors hover:text-[#ff9438]">Edit Profile</Link>
                </div>
                <button
                    class="flex-shrink-0 rounded-lg p-1.5 text-[#8a7e72] transition hover:bg-[#ef444422] hover:text-[#ef4444] group-data-[collapsible=icon]:hidden"
                    title="Logout"
                    @click="doLogout"
                >
                    <LogOut :size="16" />
                </button>
            </div>

            <!-- Collapsed-only logout icon -->
            <button
                v-if="auth"
                class="hidden w-full items-center justify-center rounded-lg p-2 text-[#8a7e72] transition hover:bg-[#ef444422] hover:text-[#ef4444] group-data-[collapsible=icon]:mt-1 group-data-[collapsible=icon]:flex"
                title="Logout"
                @click="doLogout"
            >
                <LogOut :size="16" />
            </button>

            <!-- Guest links -->
            <div v-else class="flex flex-col gap-2 group-data-[collapsible=icon]:hidden">
                <Link href="/login" class="flex items-center justify-center rounded-xl border-1.5 border-[#ff7b1a55] bg-[#ff7b1a0d] py-2.5 text-sm font-semibold text-[#ff9438] transition hover:bg-[#ff7b1a1f] hover:border-[#ff7b1a]">Sign In</Link>
                <Link href="/register" class="flex items-center justify-center rounded-xl bg-gradient-to-r from-[#ff9438] to-[#e8650a] py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#ff7b1a44] transition hover:shadow-[#ff7b1a66]">Register</Link>
            </div>

            <!-- Collapsed-only guest icon -->
            <Link
                v-if="!auth"
                href="/login"
                class="hidden w-full items-center justify-center rounded-lg p-2 text-[#ff9438] transition hover:bg-[#ff7b1a1f] group-data-[collapsible=icon]:flex"
                title="Sign In"
            >
                <LogIn :size="16" />
            </Link>

            <!-- Legal links -->
            <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1 px-1 group-data-[collapsible=icon]:hidden">
                <Link href="/about" class="text-[10px] text-[#5c5249] transition-colors hover:text-[#d4b896]">About</Link>
                <Link href="/privacy" class="text-[10px] text-[#5c5249] transition-colors hover:text-[#d4b896]">Privacy</Link>
                <Link href="/terms" class="text-[10px] text-[#5c5249] transition-colors hover:text-[#d4b896]">Terms</Link>
                <Link href="/contact" class="text-[10px] text-[#5c5249] transition-colors hover:text-[#d4b896]">Contact</Link>
            </div>
        </SidebarFooter>
    </Sidebar>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.text-gradient-fire {
    background: linear-gradient(120deg, #ff9438, #ff7b1a 60%, #d4520a);
    -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
}
:deep(.rs-side-link) {
    color: #d4b896 !important; border-radius: 9px !important; gap: 11px !important;
    transition: all 0.18s ease !important; margin-bottom: 1px;
}
:deep(.rs-side-link:hover) { background: #ffffff0a !important; color: #f5f0e8 !important; }
:deep(.rs-side-link[data-active="true"]) {
    background: linear-gradient(90deg, #ff7b1a22, #ff7b1a08) !important;
    color: #ff9438 !important; font-weight: 600 !important;
    box-shadow: inset 2px 0 0 #ff7b1a;
}
:deep(.rs-side-link--accent) { color: #ff9438 !important; }
:deep(.rs-side-link--admin) { color: #ff7b1a !important; }
:deep(.rs-side-link--admin[data-active="true"]) { background: linear-gradient(90deg, #ff7b1a33, #ff7b1a0a) !important; }
.animate-pulse-glow { animation: pulse-glow 2.5s ease-in-out infinite; }
@keyframes pulse-glow { 0%,100%{box-shadow:0 0 8px -2px #ff7b1a88} 50%{box-shadow:0 0 16px -2px #ff7b1aaa} }
</style>