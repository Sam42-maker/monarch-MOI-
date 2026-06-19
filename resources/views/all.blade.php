@extends('layouts.app')

@section('content')
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    /* ... (Style custom-card Anda tetap sama) ... */
    .custom-card {
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none !important;
        display: block;
        border: none;
        border-radius: 0px;
        min-height: 160px;
        background-color: #ffffff;
        padding: 20px;
    }
    .custom-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        background-color: #fdf7e3;
        border: 2px solid #d4af37;
    }

    /* CSS UNTUK ANIMASI VERTICAL LOOP (PENGGANTI SCROLLBAR) */
    .other-publications-wrapper {
        position: relative;
        height: 500px; /* Tinggi tetap area sidebar */
        overflow: hidden; /* Menghapus scrollbar */
        background: rgba(0,0,0,0.1);
        border-radius: 4px;
    }

    .scroll-content {
        display: flex;
        flex-direction: column;
        animation: verticalLoop 20s linear infinite; /* Jalur lambat ke atas */
    }

    /* Berhenti jalan saat mouse diarahkan ke sidebar */
    .other-publications-wrapper:hover .scroll-content {
        animation-play-state: paused;
    }

    @keyframes verticalLoop {
        0% { transform: translateY(0); }
        100% { transform: translateY(-50%); } /* Narik ke atas setengah dari total konten */
    }

    .sidebar-card-switch {
        background: white;
        padding: 15px;
        border-left: 5px solid #d4af37;
        cursor: pointer;
        transition: 0.3s;
        margin-bottom: 15px;
        flex-shrink: 0;
    }
    .sidebar-card-switch:hover {
        background: #fdf7e3;
    }
</style>

<div x-data="{ 
    viewMode: 'list', 
    activeJournal: {}, 
    otherJournals: [],
    activeCategoryName: '',
    allData: {
        fintech: [
            {title: 'Blockchain Impact on Digital Banking', meta: 'Fintech Series • Vol. 12 • 2026', desc: 'Analisis mendalam mengenai implementasi blockchain pada sistem perbankan modern dan masa depan transaksi digital.'},
            {title: 'Cryptocurrency Volatility & Market Trends', meta: 'Fintech Series • Vol. 12 • 2026', desc: 'Studi komprehensif tentang fluktuasi harga aset kripto dan dampaknya terhadap stabilitas pasar keuangan global.'},
            {title: 'AI-Driven Credit Scoring Systems', meta: 'Fintech Series • Vol. 12 • 2026', desc: 'Bagaimana kecerdasan buatan mengubah paradigma penilaian kelayakan kredit bagi institusi keuangan modern.'},
            {title: 'Cybersecurity in Peer-to-Peer Lending', meta: 'Fintech Series • Vol. 12 • 2026', desc: 'Menjelajahi tantangan keamanan data dan privasi pada platform pinjaman online yang berkembang pesat.'},
            {title: 'The Future of Decentralized Finance (DeFi)', meta: 'Fintech Series • Vol. 12 • 2026', desc: 'Eksplorasi ekosistem keuangan terbuka yang beroperasi tanpa perantara tradisional melalui smart contracts.'},
            {title: 'E-Wallet Adoption in Emerging Economies', meta: 'Fintech Series • Vol. 12 • 2026', desc: 'Faktor-faktor sosiologis dan teknis yang mendorong adopsi dompet digital di negara-negara berkembang.'}
        ],
        enterprise: [
            {title: 'ERP Implementation Success Factors', meta: 'Enterprise Series • Vol. 08 • 2026', desc: 'Kunci sukses migrasi sistem operasional ke dalam kerangka Enterprise Resource Planning untuk perusahaan besar.'},
            {title: 'Cloud Computing for Scalable Enterprises', meta: 'Enterprise Series • Vol. 08 • 2026', desc: 'Infrastruktur cloud sebagai tulang punggung skalabilitas bisnis di era transformasi digital.'},
            {title: 'Big Data Analytics in Supply Chain', meta: 'Enterprise Series • Vol. 08 • 2026', desc: 'Pemanfaatan data besar untuk mengoptimalkan rantai pasok dan efisiensi logistik internasional.'},
            {title: 'Business Intelligence for Decision Making', meta: 'Enterprise Series • Vol. 08 • 2026', desc: 'Transformasi data mentah menjadi wawasan strategis untuk pengambilan keputusan tingkat eksekutif.'},
            {title: 'Legacy System Migration Strategies', meta: 'Enterprise Series • Vol. 08 • 2026', desc: 'Metodologi aman dalam memindahkan sistem lama ke arsitektur modern tanpa mengganggu operasional bisnis.'},
            {title: 'Enterprise Architecture and Digital Transformation', meta: 'Enterprise Series • Vol. 08 • 2026', desc: 'Kerangka kerja desain organisasi dalam menyongsong revolusi industri digital.'}
        ],
        it_gov: [
            {title: 'COBIT 2019 Framework Application', meta: 'IT Governance Series • Vol. 05 • 2026', desc: 'Implementasi standar tata kelola TI global untuk efisiensi dan transparansi organisasi.'},
            {title: 'IT Risk Management in Public Sector', meta: 'IT Governance Series • Vol. 05 • 2026', desc: 'Manajemen risiko teknologi informasi khusus untuk instansi pemerintahan dan pelayanan publik.'},
            {title: 'Data Privacy Regulations & Compliance', meta: 'IT Governance Series • Vol. 05 • 2026', desc: 'Kepatuhan terhadap regulasi perlindungan data pribadi dalam skala global dan lokal.'},
            {title: 'Audit Information System Standards', meta: 'IT Governance Series • Vol. 05 • 2026', desc: 'Prosedur dan standar audit untuk memastikan integritas sistem informasi perusahaan.'},
            {title: 'IT Service Management Optimization', meta: 'IT Governance Series • Vol. 05 • 2026', desc: 'Optimalisasi layanan teknologi informasi berbasis ITIL untuk meningkatkan kepuasan pengguna.'},
            {title: 'Ethical AI Governance Policy', meta: 'IT Governance Series • Vol. 05 • 2026', desc: 'Perumusan kebijakan etika dalam penggunaan kecerdasan buatan untuk mencegah bias dan penyalahgunaan.'}
        ]
    },
    openDetail(journal, categoryKey, categoryName) {
        this.activeJournal = journal;
        this.activeCategoryName = categoryName;
        this.otherJournals = this.allData[categoryKey].filter(item => item.title !== journal.title);
        this.viewMode = 'detail';
        window.scrollTo(0, 300);
    },
    switchActive(newJournal, index) {
        let oldActive = this.activeJournal;
        this.activeJournal = newJournal;
        this.otherJournals[index] = oldActive;
    }
}">

    <div style="height: 100px; background-color: #fff;"></div>

    <div class="wrapper" style="background-color: #800000; padding: 30px 0;">
        <div class="container text-center">
            <h2 style="color: #ffffff; font-weight: bold; font-size: 2.2rem; margin: 0; font-family: 'serif';">
                Research <span style="border-bottom: 3px solid #d4af37; padding-bottom: 3px;">Areas</span> & Groups
            </h2>
        </div>
    </div>

    <div class="wrapper" style="background-color: #ffffff; padding: 40px 0 80px 0;">
        <div class="container">

            <div class="text-right mb-4">
                <template x-if="viewMode === 'list'">
                    <a href="{{ url('/research') }}" style="color: #d4af37; font-weight: bold; font-size: 0.9rem; text-decoration: none; text-transform: uppercase; border: 1px solid #d4af37; padding: 5px 15px; transition: 0.3s;" onmouseover="this.style.backgroundColor='#d4af37'; this.style.color='#610000'" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#d4af37'">
                        &laquo; BACK TO RESEARCH
                    </a>
                </template>
                <template x-if="viewMode === 'detail'">
                    <button @click="viewMode = 'list'" style="background:none; border: 1px solid #d4af37; color: #d4af37; font-weight: bold; font-size: 0.9rem; padding: 5px 15px; cursor: pointer; text-transform: uppercase;">
                        &laquo; BACK TO LIST
                    </button>
                </template>
            </div>

            <template x-if="viewMode === 'list'">
                <div x-transition>
                    <div class="mb-5" style="background-color: #610000; padding: 30px; border-radius: 8px;">
                        <h3 style="color: #d4af37; font-weight: bold; font-size: 1.6rem; margin-bottom: 25px;">Fintech Research Groups</h3>
                        <div class="row">
                            <template x-for="(j, index) in allData.fintech" :key="index">
                                <div class="col-md-4 mb-4">
                                    <div @click="openDetail(j, 'fintech', 'Fintech Research Groups')" class="custom-card shadow-sm">
                                        <h6 x-text="j.title"></h6>
                                        <p class="journal-meta" x-text="j.meta"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="text-center mt-2"><button class="btn" style="background-color: #d4af37; color: #610000; font-weight: bold; font-size: 0.75rem; padding: 6px 25px;">LOAD MORE</button></div>
                    </div>

                    <div class="mb-5" style="background-color: #610000; padding: 30px; border-radius: 8px;">
                        <h3 style="color: #d4af37; font-weight: bold; font-size: 1.6rem; margin-bottom: 25px;">Enterprise System Group</h3>
                        <div class="row">
                            <template x-for="(j, index) in allData.enterprise" :key="index">
                                <div class="col-md-4 mb-4">
                                    <div @click="openDetail(j, 'enterprise', 'Enterprise System Group')" class="custom-card shadow-sm">
                                        <h6 x-text="j.title"></h6>
                                        <p class="journal-meta" x-text="j.meta"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="text-center mt-2"><button class="btn" style="background-color: #d4af37; color: #610000; font-weight: bold; font-size: 0.75rem; padding: 6px 25px;">LOAD MORE</button></div>
                    </div>

                    <div class="mb-5" style="background-color: #610000; padding: 30px; border-radius: 8px;">
                        <h3 style="color: #d4af37; font-weight: bold; font-size: 1.6rem; margin-bottom: 25px;">IT Governance Lab</h3>
                        <div class="row">
                            <template x-for="(j, index) in allData.it_gov" :key="index">
                                <div class="col-md-4 mb-4">
                                    <div @click="openDetail(j, 'it_gov', 'IT Governance Lab')" class="custom-card shadow-sm">
                                        <h6 x-text="j.title"></h6>
                                        <p class="journal-meta" x-text="j.meta"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="text-center mt-2"><button class="btn" style="background-color: #d4af37; color: #610000; font-weight: bold; font-size: 0.75rem; padding: 6px 25px;">LOAD MORE</button></div>
                    </div>
                </div>
            </template>

            <template x-if="viewMode === 'detail'">
                <div style="background-color: #610000; padding: 40px; border-radius: 8px;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95">
                    <h3 style="color: #d4af37; font-weight: bold; margin-bottom: 30px;" x-text="activeCategoryName"></h3>
                    
                    <div class="row">
                        <div class="col-lg-8 mb-4">
                            <div style="background: white; padding: 30px; border-radius: 4px; min-height: 550px;">
                                <h4 class="text-center" style="color: #800000; font-weight: bold; margin-bottom: 25px;" x-text="activeJournal.title"></h4>
                                
                                <div class="text-center mb-4">
                                    <div style="background: #f8f9fa; border: 1px solid #eee; height: 300px; display: flex; align-items: center; justify-content: center; color: #adb5bd;">
                                        <i class="fa fa-image fa-3x"></i>
                                        <span class="ml-2">[ Journal Publication Image ]</span>
                                    </div>
                                </div>

                                <p style="color: #333; line-height: 1.8; text-align: justify;" x-text="activeJournal.desc"></p>

                                <div class="text-center mt-5">
                                    <button class="btn" style="background-color: #d4af37; color: #610000; font-weight: bold; padding: 12px 35px; border-radius: 4px;">
                                        ACCESS TO PDF
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <h5 style="color: #d4af37; font-weight: bold; margin-bottom: 20px;">Other Publications</h5>
                            <div style="max-height: 600px; overflow-y: auto;">
                                <template x-for="(j, index) in otherJournals" :key="index">
                                    <div @click="switchActive(j, index)" class="sidebar-card-switch shadow-sm">
                                        <h6 x-text="j.title"></h6>
                                        <p x-text="j.meta" style="font-size: 0.7rem; color: #666; margin: 0;"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

        </div>
    </div>
</div>
@endsection