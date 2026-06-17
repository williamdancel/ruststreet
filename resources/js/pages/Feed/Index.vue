<script setup lang="ts">
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import PostCard from '@/Components/PostCard.vue'
import CreatePost from '@/Components/CreatePost.vue'

const props = defineProps<{
    posts: {
        data: any[]
        current_page: number
        last_page: number
        next_page_url: string | null
    }
}>()

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)
</script>

<template>
    <AppLayout>
        <div class="feed-layout">
            <!-- Main feed column -->
            <div class="feed-main">
                <CreatePost :user="auth" />

                <div class="feed-list">
                    <template v-if="posts.data.length > 0">
                        <PostCard
                            v-for="post in posts.data"
                            :key="post.id"
                            :post="post"
                            :auth-user="auth"
                        />
                    </template>

                    <div v-else class="feed-empty">
                        <p class="empty-icon">🏚</p>
                        <p class="empty-title">Your feed is empty</p>
                        <p class="empty-sub">Follow some players or join a clan to see posts here.</p>
                    </div>

                    <!-- Pagination -->
                    <div v-if="posts.last_page > 1" class="feed-pagination">
                        
                            v-if="posts.next_page_url"
                            :href="posts.next_page_url"
                            class="load-more-btn"
                        >
                            Load more posts
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right sidebar -->
            <aside class="feed-sidebar">
                <div class="sidebar-widget">
                    <p class="widget-title">Your Profile</p>
                    <div class="profile-mini">
                        <img
                            :src="auth?.avatar_url ?? '/images/default-avatar.png'"
                            :alt="auth?.name"
                            class="profile-mini-avatar"
                        />
                        <div>
                            <p class="profile-mini-name">{{ auth?.name }}</p>
                            <p class="profile-mini-tag">{{ auth?.profile?.game_tag ?? 'No tag set' }}</p>
                        </div>
                    </div>
                    <div class="profile-mini-stats">
                        <div class="mini-stat">
                            <span class="mini-stat-val">{{ auth?.profile?.total_posts ?? 0 }}</span>
                            <span class="mini-stat-label">Posts</span>
                        </div>
                        <div class="mini-stat">
                            <span class="mini-stat-val">{{ auth?.profile?.total_followers ?? 0 }}</span>
                            <span class="mini-stat-label">Followers</span>
                        </div>
                        <div class="mini-stat">
                            <span class="mini-stat-val">{{ auth?.profile?.total_following ?? 0 }}</span>
                            <span class="mini-stat-label">Following</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </AppLayout>
</template>

<style scoped>
.feed-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 24px;
    max-width: 1100px;
    margin: 0 auto;
}
.feed-main { display: flex; flex-direction: column; gap: 16px; }
.feed-list  { display: flex; flex-direction: column; gap: 12px; }

.feed-empty {
    text-align: center;
    padding: 60px 20px;
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 12px;
}
.empty-icon  { font-size: 40px; margin-bottom: 12px; }
.empty-title { font-size: 16px; font-weight: 600; color: #f0ebe3; margin-bottom: 6px; }
.empty-sub   { font-size: 13px; color: #6b6055; }

.feed-pagination { display: flex; justify-content: center; padding: 16px 0; }
.load-more-btn {
    padding: 10px 28px;
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 8px;
    color: #c4a882;
    font-size: 13px;
    text-decoration: none;
    transition: border-color 0.2s, color 0.2s;
}
.load-more-btn:hover { border-color: #e8750a; color: #e8750a; }

/* Right sidebar */
.feed-sidebar { display: flex; flex-direction: column; gap: 16px; }
.sidebar-widget {
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 12px;
    padding: 16px;
}
.widget-title {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b6055;
    margin-bottom: 14px;
}
.profile-mini {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}
.profile-mini-avatar {
    width: 44px; height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e8750a;
}
.profile-mini-name { font-size: 14px; font-weight: 600; color: #f0ebe3; }
.profile-mini-tag  { font-size: 12px; color: #6b6055; margin-top: 2px; }
.profile-mini-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    border-top: 1px solid #3d3530;
    padding-top: 14px;
}
.mini-stat { text-align: center; }
.mini-stat-val   { display: block; font-family: 'JetBrains Mono', monospace; font-size: 16px; font-weight: 600; color: #e8750a; }
.mini-stat-label { display: block; font-size: 10px; color: #6b6055; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.05em; }
</style>