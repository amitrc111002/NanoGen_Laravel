<div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none" aria-hidden="true">
    <!-- Base Background -->
    <div class="absolute inset-0 bg-[#020617]"></div>
    
    <!-- Noise Texture Overlay -->
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>

    <!-- Floating Blobs (More Prominent) -->
    <div class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] bg-blue-500/20 rounded-full blur-[140px] animate-ambient-1"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] bg-purple-500/20 rounded-full blur-[140px] animate-ambient-2"></div>
    <div class="absolute top-[30%] right-[-5%] w-[40%] h-[40%] bg-indigo-500/15 rounded-full blur-[120px] animate-ambient-3"></div>

    <!-- Abstract Floating Lines -->
    <div class="absolute top-[10%] left-[20%] w-[300px] h-[1px] bg-gradient-to-r from-transparent via-blue-400/30 to-transparent rotate-45 animate-float-line-1"></div>
    <div class="absolute bottom-[20%] right-[15%] w-[400px] h-[1px] bg-gradient-to-r from-transparent via-purple-400/30 to-transparent -rotate-12 animate-float-line-2"></div>
    <div class="absolute top-[50%] left-[40%] w-[200px] h-[1px] bg-gradient-to-r from-transparent via-blue-300/20 to-transparent rotate-[120deg] animate-float-line-3"></div>
</div>

<style>
    @keyframes ambient-1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(8%, 12%) scale(1.1); }
        66% { transform: translate(-5%, 8%) scale(0.9); }
    }
    @keyframes ambient-2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(-8%, -10%) scale(0.95); }
        66% { transform: translate(12%, -5%) scale(1.05); }
    }
    @keyframes ambient-3 {
        0%, 100% { transform: translate(0, 0) opacity(0.4); }
        50% { transform: translate(-10%, 10%) opacity(0.7); }
    }
    
    @keyframes float-line {
        0%, 100% { transform: translate(0, 0) rotate(var(--rotation)); opacity: 0.2; }
        50% { transform: translate(20px, -20px) rotate(var(--rotation)); opacity: 0.5; }
    }

    .animate-ambient-1 { animation: ambient-1 20s infinite ease-in-out; }
    .animate-ambient-2 { animation: ambient-2 25s infinite ease-in-out; }
    .animate-ambient-3 { animation: ambient-3 18s infinite ease-in-out; }

    .animate-float-line-1 { --rotation: 45deg; animation: float-line 12s infinite ease-in-out; }
    .animate-float-line-2 { --rotation: -12deg; animation: float-line 15s infinite ease-in-out; }
    .animate-float-line-3 { --rotation: 120deg; animation: float-line 18s infinite ease-in-out; }
</style>
