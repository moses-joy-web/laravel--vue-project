<template>
  <div id="app">
    <div class="container">
      <!-- Header -->
      <header class="header">
        <div class="header-content">
          <div class="logo">
            <svg class="github-icon" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
            </svg>
            <h1>GitHub Portfolio Explorer</h1>
          </div>
          <p class="subtitle">Discover amazing developers and their repositories</p>
        </div>
      </header>
      
      <!-- Search Section -->
      <section class="search-section">
        <div class="search-container">
          <div class="search-box">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input 
              v-model="username" 
              placeholder="Enter GitHub username (e.g., torvalds, octocat)"
              @keyup.enter="searchUser"
              class="search-input"
            />
            <button @click="searchUser" :disabled="loading || !username.trim()" class="search-btn">
              <svg v-if="loading" class="spinner" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-dasharray="60" stroke-dashoffset="60">
                  <animate attributeName="stroke-dashoffset" dur="1s" values="60;0" repeatCount="indefinite"/>
                </circle>
              </svg>
              <span v-else>Search</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Error Message -->
      <div v-if="error" class="error-card">
        <svg class="error-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="15" y1="9" x2="9" y2="15"></line>
          <line x1="9" y1="9" x2="15" y2="15"></line>
        </svg>
        <span>{{ error }}</span>
      </div>

      <!-- User Profile -->
      <div v-if="userData" class="profile-card">
        <div class="profile-header">
          <div class="avatar-container">
            <img :src="userData.avatar_url" :alt="userData.login" class="avatar" />
            <div class="avatar-ring"></div>
          </div>
          <div class="profile-info">
            <h2 class="profile-name">{{ userData.name || userData.login }}</h2>
            <p class="profile-username">@{{ userData.login }}</p>
            <p v-if="userData.bio" class="profile-bio">{{ userData.bio }}</p>
            <div class="profile-links">
              <a v-if="userData.blog" :href="userData.blog" target="_blank" class="profile-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                  <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
                Website
              </a>
              <a v-if="userData.twitter_username" :href="`https://twitter.com/${userData.twitter_username}`" target="_blank" class="profile-link">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                </svg>
                @{{ userData.twitter_username }}
              </a>
            </div>
          </div>
        </div>
        
        <div class="stats-grid">
          <div class="stat-item">
            <div class="stat-number">{{ userData.public_repos }}</div>
            <div class="stat-label">Repositories</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">{{ userData.followers }}</div>
            <div class="stat-label">Followers</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">{{ userData.following }}</div>
            <div class="stat-label">Following</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">{{ userData.public_gists }}</div>
            <div class="stat-label">Gists</div>
          </div>
        </div>
        
        <div class="profile-footer">
          <a :href="userData.html_url" target="_blank" class="github-btn">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
            </svg>
            View on GitHub
          </a>
        </div>
      </div>

      <!-- Repositories -->
      <div v-if="repos.length > 0" class="repos-section">
        <div class="section-header">
          <h3>Recent Repositories</h3>
          <span class="repo-count">{{ repos.length }} repositories</span>
        </div>
        <div class="repo-grid">
          <div v-for="repo in repos" :key="repo.id" class="repo-card">
            <div class="repo-header">
              <h4 class="repo-name">
                <a :href="repo.html_url" target="_blank">{{ repo.name }}</a>
              </h4>
              <div class="repo-visibility" :class="repo.private ? 'private' : 'public'">
                {{ repo.private ? 'Private' : 'Public' }}
              </div>
            </div>
            <p v-if="repo.description" class="repo-description">{{ repo.description }}</p>
            <div class="repo-stats">
              <div class="repo-stat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"></polygon>
                </svg>
                <span>{{ repo.stargazers_count }}</span>
              </div>
              <div class="repo-stat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path d="M6 9l6 6 6-6"></path>
                </svg>
                <span>{{ repo.forks_count }}</span>
              </div>
              <div v-if="repo.language" class="repo-language">
                <div class="language-dot" :style="{ backgroundColor: getLanguageColor(repo.language) }"></div>
                <span>{{ repo.language }}</span>
              </div>
            </div>
            <div class="repo-footer">
              <span class="repo-updated">Updated {{ formatDate(repo.updated_at) }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'App',
  data() {
    return {
      username: '',
      userData: null,
      repos: [],
      loading: false,
      error: null
    };
  },
  methods: {
    async searchUser() {
      if (!this.username.trim()) return;
      
      this.loading = true;
      this.error = null;
      
      try {
        const response = await axios.get(`/api/github/${this.username}`);
        this.userData = response.data.user;
        this.repos = response.data.repos;
      } catch (error) {
        this.error = 'User not found or API error';
      } finally {
        this.loading = false;
      }
    },
    formatDate(dateString) {
      const date = new Date(dateString);
      const now = new Date();
      const diffTime = Math.abs(now - date);
      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
      
      if (diffDays === 1) return 'yesterday';
      if (diffDays < 7) return `${diffDays} days ago`;
      if (diffDays < 30) return `${Math.ceil(diffDays / 7)} weeks ago`;
      if (diffDays < 365) return `${Math.ceil(diffDays / 30)} months ago`;
      return `${Math.ceil(diffDays / 365)} years ago`;
    },
    getLanguageColor(language) {
      const colors = {
        'JavaScript': '#f7df1e',
        'TypeScript': '#3178c6',
        'Python': '#3776ab',
        'Java': '#ed8b00',
        'C++': '#00599c',
        'C': '#a8b9cc',
        'C#': '#239120',
        'PHP': '#777bb4',
        'Ruby': '#cc342d',
        'Go': '#00add8',
        'Rust': '#000000',
        'Swift': '#fa7343',
        'Kotlin': '#7f52ff',
        'Dart': '#0175c2',
        'HTML': '#e34f26',
        'CSS': '#1572b6',
        'SCSS': '#cf649a',
        'Vue': '#4fc08d',
        'React': '#61dafb',
        'Angular': '#dd0031',
        'Node.js': '#339933',
        'Shell': '#89e051',
        'PowerShell': '#012456',
        'Dockerfile': '#384d54',
        'YAML': '#cb171e',
        'JSON': '#000000',
        'Markdown': '#083fa1',
        'SQL': '#336791',
        'R': '#276dc3',
        'MATLAB': '#e16737',
        'Scala': '#dc322f',
        'Clojure': '#5881d8',
        'Haskell': '#5d4f85',
        'Elixir': '#6e4a7e',
        'Lua': '#000080',
        'Perl': '#39457e',
        'Objective-C': '#438eff',
        'Assembly': '#6e4c13',
        'Vim script': '#199f4b',
        'Emacs Lisp': '#c065db',
        'TeX': '#3d6117',
        'Makefile': '#427819',
        'CMake': '#064f8c',
        'Batchfile': '#c1f12e',
        'Docker': '#384d54',
        'Vue': '#4fc08d',
        'Svelte': '#ff3e00',
        'Solidity': '#363636',
        'WebAssembly': '#654ff0',
        'Zig': '#f7a41d',
        'Crystal': '#000100',
        'Nim': '#ffc200',
        'OCaml': '#ec6813',
        'F#': '#b845fc',
        'Erlang': '#a90533',
        'Elm': '#60b5cc',
        'PureScript': '#1d222d',
        'Reason': '#ff5847',
        'CoffeeScript': '#244776',
        'LiveScript': '#499886',
        'MoonScript': '#ff4585',
        'Julia': '#a270ba',
        'Racket': '#3c5caa',
        'Scheme': '#1e4a72',
        'Common Lisp': '#3fb68b',
        'Prolog': '#74283c',
        'Mercury': '#ff2b2b',
        'Tcl': '#e4cc98',
        'Smalltalk': '#596706',
        'Fortran': '#4d41b1',
        'COBOL': '#005ca5',
        'Ada': '#02f88c',
        'Pascal': '#e3f171',
        'Delphi': '#ee1f35',
        'Lisp': '#4fb185',
        'AutoHotkey': '#6594b9',
        'AutoIt': '#1c3552',
        'VBScript': '#15dcdc',
        'AppleScript': '#101f1f',
        'Tcl': '#e4cc98',
        'Awk': '#c30e9b',
        'Sed': '#64b970',
        'Bash': '#89e051',
        'Fish': '#ddd6a3',
        'Zsh': '#89e051',
        'PowerShell': '#012456',
        'Batch': '#c1f12e',
        'Dockerfile': '#384d54',
        'Makefile': '#427819',
        'CMake': '#064f8c',
        'Gradle': '#02303a',
        'Maven': '#c71a36',
        'Ant': '#a9157e',
        'Rake': '#701516',
        'Grunt': '#fba919',
        'Gulp': '#cf4647',
        'Webpack': '#8dd6f9',
        'Rollup': '#ec4a3f',
        'Parcel': '#f8c291',
        'Vite': '#646cff',
        'Babel': '#f9dc3e',
        'ESLint': '#4b32c3',
        'Prettier': '#f7b93e',
        'Jest': '#c21325',
        'Mocha': '#8d6748',
        'Chai': '#a30701',
        'Cypress': '#17202c',
        'Playwright': '#2eaf5d',
        'Puppeteer': '#40b5a4',
        'Selenium': '#43b02a',
        'Protractor': '#ed1a3a',
        'Karma': '#0a9fd4',
        'Jasmine': '#8a4182',
        'QUnit': '#3709ff',
        'Ava': '#0d83cd',
        'Tape': '#7c5def',
        'Vitest': '#6e9f18',
        'Supertest': '#c21325',
        'Sinon': '#c21325',
        'Enzyme': '#8d6748',
        'Testing Library': '#e33332',
        'Storybook': '#ff4785',
        'Docusaurus': '#2e8555',
        'Next.js': '#000000',
        'Nuxt.js': '#00c58e',
        'Gatsby': '#663399',
        'Sapper': '#ff3e00',
        'SvelteKit': '#ff3e00',
        'Astro': '#ff5d01',
        'Remix': '#000000',
        'Solid': '#2c4f7c',
        'Qwik': '#ac7ef4',
        'Lit': '#324fff',
        'Stencil': '#233447',
        'Alpine.js': '#8bc0d0',
        'Stimulus': '#77e8b9',
        'Hotwire': '#6366f1',
        'Phoenix': '#fd4f00',
        'Rails': '#cc0000',
        'Sinatra': '#000000',
        'Hanami': '#d52d2d',
        'Padrino': '#8e2e00',
        'Grape': '#cc0000',
        'Rack': '#000000',
        'Cuba': '#000000',
        'Ramaze': '#000000',
        'Merb': '#000000',
        'Camping': '#000000',
        'Nitro': '#000000',
        'Iodine': '#000000',
        'Puma': '#000000',
        'Unicorn': '#000000',
        'Thin': '#000000',
        'Passenger': '#000000',
        'Mongrel': '#000000',
        'WEBrick': '#000000',
        'EventMachine': '#000000',
        'Celluloid': '#000000',
        'Sidekiq': '#000000',
        'Resque': '#000000',
        'Delayed Job': '#000000',
        'Background Jobs': '#000000',
        'Whenever': '#000000',
        'Rufus Scheduler': '#000000',
        'Clockwork': '#000000',
        'Cron': '#000000',
        'Systemd': '#000000',
        'Upstart': '#000000',
        'Launchd': '#000000',
        'Task Scheduler': '#000000',
        'Cron Jobs': '#000000',
        'Scheduled Tasks': '#000000',
        'Background Processing': '#000000',
        'Job Queues': '#000000',
        'Message Queues': '#000000',
        'Redis': '#dc382d',
        'Memcached': '#000000',
        'RabbitMQ': '#ff6600',
        'Apache Kafka': '#231f20',
        'Amazon SQS': '#ff9900',
        'Google Cloud Pub/Sub': '#4285f4',
        'Azure Service Bus': '#0078d4',
        'IBM MQ': '#000000',
        'ActiveMQ': '#000000',
        'ZeroMQ': '#000000',
        'Nanomsg': '#000000',
        'Mangos': '#000000',
        'NATS': '#000000',
        'Pulsar': '#000000',
        'Pulsar Functions': '#000000',
        'Pulsar IO': '#000000',
        'Pulsar SQL': '#000000',
        'Pulsar Admin': '#000000',
        'Pulsar Client': '#000000',
        'Pulsar Proxy': '#000000',
        'Pulsar Broker': '#000000',
        'Pulsar BookKeeper': '#000000',
        'Pulsar ZooKeeper': '#000000',
        'Pulsar Schema Registry': '#000000',
        'Pulsar Functions Worker': '#000000',
        'Pulsar IO Worker': '#000000',
        'Pulsar SQL Worker': '#000000',
        'Pulsar Admin Worker': '#000000',
        'Pulsar Client Worker': '#000000',
        'Pulsar Proxy Worker': '#000000',
        'Pulsar Broker Worker': '#000000',
        'Pulsar BookKeeper Worker': '#000000',
        'Pulsar ZooKeeper Worker': '#000000',
        'Pulsar Schema Registry Worker': '#000000',
        'Pulsar Functions Worker Worker': '#000000',
        'Pulsar IO Worker Worker': '#000000',
        'Pulsar SQL Worker Worker': '#000000',
        'Pulsar Admin Worker Worker': '#000000',
        'Pulsar Client Worker Worker': '#000000',
        'Pulsar Proxy Worker Worker': '#000000',
        'Pulsar Broker Worker Worker': '#000000',
        'Pulsar BookKeeper Worker Worker': '#000000',
        'Pulsar ZooKeeper Worker Worker': '#000000',
        'Pulsar Schema Registry Worker Worker': '#000000'
      };
      return colors[language] || '#6b7280';
    }
  }
}
</script>

<style>
/* Dark Theme Variables */
:root {
  --bg-primary: #0d1117;
  --bg-secondary: #161b22;
  --bg-tertiary: #21262d;
  --bg-card: #161b22;
  --bg-hover: #21262d;
  --text-primary: #f0f6fc;
  --text-secondary: #8b949e;
  --text-muted: #6e7681;
  --border-primary: #30363d;
  --border-secondary: #21262d;
  --accent-primary: #238636;
  --accent-secondary: #1f6feb;
  --accent-danger: #f85149;
  --accent-warning: #d29922;
  --shadow-sm: 0 1px 0 rgba(27, 31, 36, 0.15);
  --shadow-md: 0 3px 6px rgba(0, 0, 0, 0.15);
  --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.2);
  --radius-sm: 6px;
  --radius-md: 8px;
  --radius-lg: 12px;
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  padding: 0;
  background: var(--bg-primary);
  color: var(--text-primary);
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Noto Sans', Helvetica, Arial, sans-serif;
  line-height: 1.5;
}

#app {
  min-height: 100vh;
  background: linear-gradient(135deg, var(--bg-primary) 0%, #0a0d12 100%);
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

/* Header */
.header {
  padding: 60px 0 40px;
  text-align: center;
  background: linear-gradient(135deg, rgba(33, 38, 45, 0.8) 0%, rgba(13, 17, 23, 0.9) 100%);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid var(--border-primary);
}

.header-content {
  max-width: 600px;
  margin: 0 auto;
}

.logo {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 16px;
  margin-bottom: 16px;
}

.github-icon {
  width: 48px;
  height: 48px;
  color: var(--text-primary);
}

.logo h1 {
  font-size: 2.5rem;
  font-weight: 700;
  margin: 0;
  background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.subtitle {
  font-size: 1.125rem;
  color: var(--text-secondary);
  margin: 0;
  font-weight: 400;
}

/* Search Section */
.search-section {
  padding: 40px 0;
}

.search-container {
  max-width: 600px;
  margin: 0 auto;
}

.search-box {
  position: relative;
  display: flex;
  background: var(--bg-card);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-lg);
  padding: 8px;
  box-shadow: var(--shadow-md);
  transition: all 0.2s ease;
}

.search-box:focus-within {
  border-color: var(--accent-secondary);
  box-shadow: 0 0 0 3px rgba(31, 111, 235, 0.1);
}

.search-icon {
  width: 20px;
  height: 20px;
  color: var(--text-muted);
  margin: 12px 16px;
  flex-shrink: 0;
}

.search-input {
  flex: 1;
  background: transparent;
  border: none;
  outline: none;
  color: var(--text-primary);
  font-size: 1rem;
  padding: 12px 0;
}

.search-input::placeholder {
  color: var(--text-muted);
}

.search-btn {
  background: var(--accent-primary);
  color: white;
  border: none;
  border-radius: var(--radius-md);
  padding: 12px 24px;
  font-size: 0.875rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 8px;
  min-width: 100px;
  justify-content: center;
}

.search-btn:hover:not(:disabled) {
  background: #2ea043;
  transform: translateY(-1px);
}

.search-btn:disabled {
  background: var(--bg-tertiary);
  color: var(--text-muted);
  cursor: not-allowed;
  transform: none;
}

.spinner {
  width: 16px;
  height: 16px;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Error Card */
.error-card {
  background: rgba(248, 81, 73, 0.1);
  border: 1px solid rgba(248, 81, 73, 0.2);
  border-radius: var(--radius-md);
  padding: 16px;
  margin: 20px 0;
  display: flex;
  align-items: center;
  gap: 12px;
  color: var(--accent-danger);
  animation: slideIn 0.3s ease;
}

.error-icon {
  width: 20px;
  height: 20px;
  flex-shrink: 0;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Profile Card */
.profile-card {
  background: var(--bg-card);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-lg);
  padding: 32px;
  margin: 40px 0;
  box-shadow: var(--shadow-lg);
  animation: slideIn 0.5s ease;
}

.profile-header {
  display: flex;
  gap: 24px;
  margin-bottom: 32px;
}

.avatar-container {
  position: relative;
  flex-shrink: 0;
}

.avatar {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  border: 3px solid var(--border-primary);
  transition: transform 0.2s ease;
}

.avatar:hover {
  transform: scale(1.05);
}

.avatar-ring {
  position: absolute;
  top: -6px;
  left: -6px;
  right: -6px;
  bottom: -6px;
  border-radius: 50%;
  background: linear-gradient(45deg, var(--accent-secondary), var(--accent-primary));
  opacity: 0;
  transition: opacity 0.2s ease;
}

.avatar-container:hover .avatar-ring {
  opacity: 0.3;
}

.profile-info {
  flex: 1;
  min-width: 0;
}

.profile-name {
  font-size: 2rem;
  font-weight: 700;
  margin: 0 0 8px 0;
  color: var(--text-primary);
}

.profile-username {
  font-size: 1.25rem;
  color: var(--text-secondary);
  margin: 0 0 16px 0;
  font-weight: 500;
}

.profile-bio {
  font-size: 1rem;
  color: var(--text-primary);
  margin: 0 0 20px 0;
  line-height: 1.6;
}

.profile-links {
  display: flex;
  gap: 16px;
  flex-wrap: wrap;
}

.profile-link {
  display: flex;
  align-items: center;
  gap: 8px;
  color: var(--accent-secondary);
  text-decoration: none;
  font-size: 0.875rem;
  font-weight: 500;
  padding: 8px 12px;
  border-radius: var(--radius-sm);
  transition: all 0.2s ease;
}

.profile-link:hover {
  background: rgba(31, 111, 235, 0.1);
  color: var(--text-primary);
}

.profile-link svg {
  width: 16px;
  height: 16px;
}

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 24px;
  margin-bottom: 32px;
}

.stat-item {
  text-align: center;
  padding: 20px;
  background: var(--bg-tertiary);
  border-radius: var(--radius-md);
  border: 1px solid var(--border-secondary);
  transition: all 0.2s ease;
}

.stat-item:hover {
  background: var(--bg-hover);
  transform: translateY(-2px);
}

.stat-number {
  font-size: 2rem;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 4px;
}

.stat-label {
  font-size: 0.875rem;
  color: var(--text-secondary);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Profile Footer */
.profile-footer {
  text-align: center;
}

.github-btn {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  background: var(--bg-tertiary);
  color: var(--text-primary);
  text-decoration: none;
  padding: 12px 24px;
  border-radius: var(--radius-md);
  border: 1px solid var(--border-primary);
  font-weight: 600;
  font-size: 0.875rem;
  transition: all 0.2s ease;
}

.github-btn:hover {
  background: var(--bg-hover);
  border-color: var(--accent-secondary);
  transform: translateY(-1px);
}

.github-btn svg {
  width: 20px;
  height: 20px;
}

/* Repositories Section */
.repos-section {
  margin: 40px 0;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}

.section-header h3 {
  font-size: 1.5rem;
  font-weight: 700;
  margin: 0;
  color: var(--text-primary);
}

.repo-count {
  font-size: 0.875rem;
  color: var(--text-secondary);
  background: var(--bg-tertiary);
  padding: 6px 12px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border-secondary);
}

.repo-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 20px;
}

.repo-card {
  background: var(--bg-card);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-md);
  padding: 24px;
  transition: all 0.2s ease;
  animation: slideIn 0.3s ease;
}

.repo-card:hover {
  border-color: var(--accent-secondary);
  transform: translateY(-2px);
  box-shadow: var(--shadow-lg);
}

.repo-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 12px;
}

.repo-name {
  margin: 0;
  font-size: 1.125rem;
  font-weight: 600;
}

.repo-name a {
  color: var(--accent-secondary);
  text-decoration: none;
  transition: color 0.2s ease;
}

.repo-name a:hover {
  color: var(--text-primary);
}

.repo-visibility {
  font-size: 0.75rem;
  font-weight: 600;
  padding: 4px 8px;
  border-radius: var(--radius-sm);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.repo-visibility.public {
  background: rgba(35, 134, 54, 0.1);
  color: var(--accent-primary);
  border: 1px solid rgba(35, 134, 54, 0.2);
}

.repo-visibility.private {
  background: rgba(248, 81, 73, 0.1);
  color: var(--accent-danger);
  border: 1px solid rgba(248, 81, 73, 0.2);
}

.repo-description {
  color: var(--text-secondary);
  margin: 0 0 16px 0;
  line-height: 1.5;
  font-size: 0.875rem;
}

.repo-stats {
  display: flex;
  gap: 16px;
  margin-bottom: 16px;
  flex-wrap: wrap;
}

.repo-stat {
  display: flex;
  align-items: center;
  gap: 6px;
  color: var(--text-secondary);
  font-size: 0.875rem;
}

.repo-stat svg {
  width: 16px;
  height: 16px;
}

.repo-language {
  display: flex;
  align-items: center;
  gap: 6px;
  color: var(--text-secondary);
  font-size: 0.875rem;
}

.language-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  flex-shrink: 0;
}

.repo-footer {
  border-top: 1px solid var(--border-secondary);
  padding-top: 12px;
}

.repo-updated {
  font-size: 0.75rem;
  color: var(--text-muted);
}

/* Responsive Design */
@media (max-width: 768px) {
  .container {
    padding: 0 16px;
  }
  
  .header {
    padding: 40px 0 30px;
  }
  
  .logo h1 {
    font-size: 2rem;
  }
  
  .profile-header {
    flex-direction: column;
    text-align: center;
  }
  
  .avatar {
    width: 100px;
    height: 100px;
  }
  
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
  
  .repo-grid {
    grid-template-columns: 1fr;
  }
  
  .search-box {
    flex-direction: column;
    gap: 12px;
  }
  
  .search-btn {
    width: 100%;
  }
}

@media (max-width: 480px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }
  
  .profile-card {
    padding: 20px;
  }
  
  .repo-card {
    padding: 16px;
  }
}

/* Scrollbar Styling */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: var(--bg-secondary);
}

::-webkit-scrollbar-thumb {
  background: var(--border-primary);
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: var(--text-muted);
}

/* Selection Styling */
::selection {
  background: rgba(31, 111, 235, 0.2);
  color: var(--text-primary);
}
</style>