<template>
  <PublicLayout>
    <!-- ═══════════════ HERO ═══════════════ -->
    <section class="relative py-16 md:py-24 overflow-hidden">
      <div class="absolute inset-0 z-0">
        <img :src="s.hero_bg_image || heroLaptopDark" alt="" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black/50"></div>
      </div>
      <div class="relative z-10 container mx-auto px-6">
        <div class="max-w-xl">
          <p class="text-primary text-xs font-semibold tracking-widest uppercase mb-3">Our Work</p>
          <h1 class="text-3xl md:text-4xl font-bold text-white leading-tight mb-4">Case Studies</h1>
          <p class="text-white/80 text-sm leading-relaxed mb-6">See how we've helped organizations across Africa and beyond achieve measurable results through innovative technology solutions.</p>
          <router-link to="/contact" class="inline-flex items-center gap-2 px-7 py-3 bg-primary text-white text-sm font-semibold rounded-full hover:bg-primary/90 transition-all shadow-lg shadow-primary/20">
            Start Your Project
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
          </router-link>
        </div>
      </div>
      <PageHeroAside :image="pageImg.tech7" :title="'Have a project in mind?'" :label="'Start Now'" />
    </section>

    <!-- ═══════════════ FILTERS ═══════════════ -->
    <section class="py-3 bg-background border-y border-border sticky top-16 z-30">
      <div class="container mx-auto px-6">
        <div class="flex flex-wrap gap-2">
          <button @click="activeIndustry = ''" :class="['px-4 py-1.5 rounded-full text-xs font-medium transition-all', !activeIndustry ? 'bg-primary text-white' : 'bg-card border border-border text-muted-foreground hover:text-foreground']">All</button>
          <button v-for="ind in industries" :key="ind" @click="activeIndustry = ind" :class="['px-4 py-1.5 rounded-full text-xs font-medium transition-all', activeIndustry === ind ? 'bg-primary text-white' : 'bg-card border border-border text-muted-foreground hover:text-foreground']">{{ ind }}</button>
        </div>
      </div>
    </section>

    <!-- ═══════════════ CASE STUDIES GRID ═══════════════ -->
    <section class="py-14 md:py-20 bg-muted/30">
      <div class="container mx-auto px-6">
        <!-- Loading -->
        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="i in 6" :key="i" class="bg-card border border-border rounded-xl overflow-hidden animate-pulse">
            <div class="aspect-[16/10] bg-muted"></div>
            <div class="p-5 space-y-3">
              <div class="h-3 bg-muted rounded w-1/3"></div>
              <div class="h-4 bg-muted rounded w-3/4"></div>
              <div class="h-3 bg-muted rounded w-full"></div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="!filteredCaseStudies.length" class="py-16 text-center">
          <svg class="w-16 h-16 mx-auto text-muted-foreground/30 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          <h3 class="text-lg font-semibold text-foreground mb-2">No case studies found</h3>
          <p class="text-sm text-muted-foreground">{{ activeIndustry ? 'Try selecting a different industry filter.' : 'Case studies will appear here as they are published.' }}</p>
        </div>

        <!-- Grid -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <router-link v-for="cs in filteredCaseStudies" :key="cs.id" :to="`/case-studies/${cs.slug}`" class="group bg-card border border-border rounded-xl overflow-hidden hover:shadow-lg hover:border-primary/20 transition-all">
            <div class="aspect-[16/10] overflow-hidden relative">
              <img :src="cs.image_url || cs.featured_image || heroTech7" :alt="cs.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <div v-if="cs.is_featured" class="absolute top-3 right-3 px-2 py-0.5 bg-amber-500 text-white text-[10px] font-semibold rounded-full">Featured</div>
            </div>
            <div class="p-5">
              <div class="flex items-center gap-2 mb-2">
                <span v-if="cs.industry" class="text-[10px] font-medium bg-primary/10 text-primary px-2 py-0.5 rounded-full">{{ cs.industry }}</span>
                <span v-if="cs.client_name" class="text-[10px] text-muted-foreground">{{ cs.client_name }}</span>
              </div>
              <h3 class="text-base font-semibold text-foreground mb-2 group-hover:text-primary transition-colors line-clamp-2">{{ cs.title }}</h3>
              <p class="text-xs text-muted-foreground line-clamp-3 mb-4">{{ cs.excerpt }}</p>
              <div v-if="cs.technologies?.length" class="flex flex-wrap gap-1 mb-3">
                <span v-for="tech in cs.technologies.slice(0, 4)" :key="tech" class="px-1.5 py-0.5 text-[10px] bg-accent/10 text-accent-foreground rounded">{{ tech }}</span>
              </div>
              <span class="text-xs font-semibold text-primary inline-flex items-center gap-1">
                Read Case Study
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
              </span>
            </div>
          </router-link>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.lastPage > 1" class="flex items-center justify-center gap-2 mt-10">
          <button
            v-for="page in pagination.lastPage"
            :key="page"
            @click="fetchCaseStudies(page)"
            :class="['w-9 h-9 rounded-lg text-sm font-medium transition', page === pagination.currentPage ? 'bg-primary text-white' : 'bg-card border border-border text-muted-foreground hover:border-primary']"
          >{{ page }}</button>
        </div>
      </div>
    </section>

    <PageBento v-bind="bentoBlock" />

    <PageProcess />

    <!-- ═══════════════ CTA ═══════════════ -->
    <!-- SEO / depth content -->
    <section class="py-14 md:py-20 bg-background">
      <div class="container mx-auto px-6">
        <div class="max-w-3xl mx-auto text-center mb-10">
          <p class="text-primary text-xs font-semibold tracking-widest uppercase mb-3">How We Work</p>
          <h2 class="text-3xl md:text-4xl font-bold tracking-tight text-foreground leading-tight mb-4">Real projects. Measurable business results.</h2>
          <p class="text-muted-foreground text-sm leading-relaxed">Our case studies show how OmniviaTech helps Kenyan and African businesses solve real problems with practical technology. We build websites, web apps, mobile apps, online stores, business systems, and integrations that are designed around clear goals like more leads, faster operations, better customer experience, and reliable reporting.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 max-w-5xl mx-auto">
          <div class="bg-card border border-border rounded-xl p-6">
            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-sm font-bold mb-4">1</div>
            <h3 class="text-base font-semibold text-foreground mb-2">Understand the problem</h3>
            <p class="text-sm text-muted-foreground leading-relaxed">We start with your business goals, users, and current challenges. That helps us define the right scope, success metrics, and technical approach before development begins.</p>
          </div>
          <div class="bg-card border border-border rounded-xl p-6">
            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-sm font-bold mb-4">2</div>
            <h3 class="text-base font-semibold text-foreground mb-2">Build the right solution</h3>
            <p class="text-sm text-muted-foreground leading-relaxed">From custom websites and CRM/ERP systems to M-Pesa integrations, dashboards, and automation, we build solutions that fit how your team works and what your customers need.</p>
          </div>
          <div class="bg-card border border-border rounded-xl p-6">
            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-sm font-bold mb-4">3</div>
            <h3 class="text-base font-semibold text-foreground mb-2">Launch and improve</h3>
            <p class="text-sm text-muted-foreground leading-relaxed">After launch, we measure performance, fix gaps, and improve the product. The result is not just a delivered project, but a system that keeps supporting business growth.</p>
          </div>
        </div>
        <div class="max-w-5xl mx-auto mt-10 grid md:grid-cols-2 gap-8 items-start">
          <div>
            <h3 class="text-xl font-bold text-foreground mb-3">What our case studies cover</h3>
            <p class="text-sm text-muted-foreground leading-relaxed mb-4">Each case study explains the client challenge, the solution we implemented, the technologies used, and the outcome. You will find projects across web development, e-commerce, business systems, integrations, and digital growth.</p>
            <ul class="space-y-2 text-sm text-muted-foreground">
              <li class="flex items-start gap-2"><span class="text-primary mt-0.5">&#8226;</span><span>Custom websites and web apps built for speed, SEO, and conversions.</span></li>
              <li class="flex items-start gap-2"><span class="text-primary mt-0.5">&#8226;</span><span>Business systems that automate manual work and improve visibility.</span></li>
              <li class="flex items-start gap-2"><span class="text-primary mt-0.5">&#8226;</span><span>Integrations with M-Pesa, eTIMS, CRMs, and third-party APIs.</span></li>
              <li class="flex items-start gap-2"><span class="text-primary mt-0.5">&#8226;</span><span>Ongoing support, performance improvements, and security updates.</span></li>
            </ul>
          </div>
          <div class="bg-muted/40 border border-border rounded-xl p-6">
            <h3 class="text-xl font-bold text-foreground mb-3">Industries we work with</h3>
            <p class="text-sm text-muted-foreground leading-relaxed mb-4">We work with startups, SMEs, and growing organizations across Kenya and beyond. Our team adapts the solution to the industry, workflow, and customer journey.</p>
            <div class="flex flex-wrap gap-2">
              <span v-for="ind in (industries.length ? industries : ['Finance', 'Healthcare', 'Education', 'Retail', 'Logistics', 'Professional Services'])" :key="'ind-'+ind" class="px-3 py-1.5 text-xs font-medium bg-card border border-border rounded-full text-muted-foreground">{{ ind }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>
    <PageSplit v-bind="splitBlock" />

    <PageImageCards v-bind="cardsBlock" />

    <section class="relative py-16 md:py-20 bg-black text-white overflow-hidden">
      <div class="absolute inset-0 opacity-30 bg-cover bg-center" :style="{ backgroundImage: 'url(' + heroTechGlow + ')' }"></div>
      <div class="relative container mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Have a Project in Mind?</h2>
        <p class="text-white/70 text-sm max-w-lg mx-auto mb-8">Let's discuss how our expertise can help your organization achieve its goals. Reach out for a free consultation.</p>
        <router-link to="/contact" class="inline-flex items-center gap-2 px-7 py-3 bg-white text-foreground text-sm font-semibold rounded-full hover:bg-white/90 transition-all shadow-lg">
          Get in Touch
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
        </router-link>
      </div>
    </section>
  </PublicLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import heroLaptopDark from '@/../img/tech-background.webp';
import heroTech7 from '@/../img/tech7.webp';
import PageBento from '@/components/PageBento.vue';
import PageHeroAside from '@/components/PageHeroAside.vue';
import PageImageCards from '@/components/PageImageCards.vue';
import PageProcess from '@/components/PageProcess.vue';
import PageSplit from '@/components/PageSplit.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { pageImg } from '@/lib/pageImages';
import api from '@/services/api';
import { useCmsStore } from '@/stores/cms';

const cmsStore = useCmsStore();
const s = computed(() => cmsStore.homeData?.settings || {} as any);
const loading = ref(true);
const caseStudies = ref<any[]>([]);
const industries = ref<string[]>([]);
const activeIndustry = ref('');
const pagination = ref({
  currentPage: 1,
  lastPage: 1,
  total: 0,
});

const filteredCaseStudies = computed(() => {
  if (!activeIndustry.value) return caseStudies.value;
  return caseStudies.value.filter((cs: any) => cs.industry === activeIndustry.value);
});

async function fetchCaseStudies(page = 1) {
  loading.value = true;
  try {
    const { data } = await api.get('/api/v1/case-studies', {
      params: { page },
    });
    caseStudies.value = data.case_studies?.data || data.case_studies || [];
    industries.value = data.industries || [];
    if (data.case_studies?.current_page) {
      pagination.value = {
        currentPage: data.case_studies.current_page,
        lastPage: data.case_studies.last_page,
        total: data.case_studies.total,
      };
    }
  } catch (e) {
    console.error('Failed to load case studies', e);
  } finally {
    loading.value = false;
  }
}

onMounted(() => fetchCaseStudies());

// Inner-page design blocks (bento row, split panel, image cards)
const bentoBlock = {
  "eyebrow": "Our Impact",
  "title": "Results That Speak for Themselves",
  "image": pageImg.tech7,
  "imageTitle": "Real Projects, Measurable Results",
  "statLabel": "Projects delivered",
  "statValue": "120",
  "statUnit": "+",
  "cards": [
    {
      "icon": "📈",
      "title": "Business Growth",
      "text": "Our clients see more sales, more leads and faster operations after launch, and we track the numbers to prove it."
    },
    {
      "icon": "🤝",
      "title": "Long-Term Partnerships",
      "text": "Most clients keep working with us after their first project, adding features and new products as they grow."
    }
  ]
};
const splitBlock = {
  "eyebrow": "Your Success Story",
  "title": "Your Project Could Be Our Next Case Study",
  "text": "Tell us about your challenge. We will show you how we have solved similar problems and what results you can expect.",
  "points": [
    "Proven approach across industries",
    "Clear goals and success metrics from day one"
  ],
  "image": pageImg.tech8,
  "statLabel": "Client satisfaction",
  "statValue": "95",
  "statUnit": "%",
  "note": "Trusted by 80+ businesses",
  "statIcon": "🏆",
  "noteIcon": "👥"
};
const cardsBlock = {
  "eyebrow": "Explore",
  "title": "Build Something Worth Showcasing",
  "items": [
    {
      "icon": "💻",
      "title": "Our Services",
      "text": "Web, mobile, cloud and automation built around your goals.",
      "to": "/services",
      "image": pageImg.svcCustomWeb
    },
    {
      "icon": "🏢",
      "title": "Industries",
      "text": "Solutions shaped for the sector you work in.",
      "to": "/industries",
      "image": pageImg.population
    },
    {
      "icon": "📦",
      "title": "Website Packages",
      "text": "Fixed-scope packages with clear pricing and timelines.",
      "to": "/packages",
      "image": pageImg.laptop
    }
  ]
};

</script>
