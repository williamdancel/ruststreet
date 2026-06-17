<script setup lang="ts">
import { ref, computed, watch } from 'vue'

const props = defineProps<{ url: string }>()

const visible = ref(true)
const playing = ref(false)
const minimized = ref(false)

// Extract YouTube video ID
const videoId = computed(() => {
    const match = props.url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w\-]{11})/)
    return match ? match[1] : null
})

const embedUrl = computed(() => {
    if (!videoId.value) return null
    return `https://www.youtube.com/embed/${videoId.value}?autoplay=1&loop=1&playlist=${videoId.value}&enablejsapi=1`
})

const thumbnail = computed(() => {
    if (!videoId.value) return null
    return `https://img.youtube.com/vi/${videoId.value}/mqdefault.jpg`
})

function togglePlay() { playing.value = !playing.value }
function close() { visible.value = false }
function toggle() { minimized.value = !minimized.value }
</script>

<template>
    <div v-if="visible && videoId" class="music-player" :class="{ minimized }">
        <div class="player-header">
            <span class="player-label">🎵 Profile Music</span>
            <div class="player-controls">
                <button @click="toggle" class="ctrl-btn">{{ minimized ? '▲' : '▼' }}</button>
                <button @click="close" class="ctrl-btn">✕</button>
            </div>
        </div>

        <div v-if="!minimized" class="player-body">
            <img :src="thumbnail!" alt="music thumbnail" class="player-thumb" />
            <iframe
                v-if="playing"
                :src="embedUrl!"
                class="yt-frame"
                allow="autoplay"
                frameborder="0"
            />
            <button v-if="!playing" class="play-btn" @click="playing = true">
                ▶ Play Music
            </button>
        </div>
    </div>
</template>

<style scoped>
.music-player {
    position: fixed;
    bottom: 20px; right: 20px;
    width: 260px;
    background: #2a2520;
    border: 1px solid #e8750a;
    border-radius: 10px;
    overflow: hidden;
    z-index: 999;
    box-shadow: 0 8px 32px #0009;
}
.music-player.minimized { width: 200px; }
.player-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 12px;
    background: #1a1714;
    border-bottom: 1px solid #3d3530;
}
.player-label { font-size: 12px; color: #e8750a; font-weight: 600; }
.player-controls { display: flex; gap: 6px; }
.ctrl-btn {
    background: none;
    border: none;
    color: #6b6055;
    cursor: pointer;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 4px;
    transition: color 0.15s;
}
.ctrl-btn:hover { color: #f0ebe3; }
.player-body { padding: 12px; display: flex; flex-direction: column; align-items: center; gap: 10px; }
.player-thumb {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #3d3530;
}
.yt-frame { display: none; }
.play-btn {
    width: 100%;
    padding: 8px;
    background: #e8750a;
    border: none;
    border-radius: 6px;
    color: #fff;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: background 0.2s;
}
.play-btn:hover { background: #cf6608; }
</style>