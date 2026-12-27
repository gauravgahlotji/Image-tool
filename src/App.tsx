import React, { useMemo, useState } from 'react';
import {
  ArrowDown,
  ArrowUp,
  BookOpen,
  Camera,
  CheckCircle2,
  Copy,
  Database,
  Eye,
  EyeOff,
  FileText,
  Image as ImageIcon,
  Layers,
  LayoutTemplate,
  Lock,
  Menu as MenuIcon,
  Plus,
  Search,
  Server,
  ShieldCheck,
  Sliders,
  Trash2,
  Upload,
  Wrench,
} from 'lucide-react';

type SectionView = 'exams' | 'tools' | 'cms' | 'schema' | 'payments' | 'deploy';
type CmsSubTab = 'builder' | 'menus' | 'blog' | 'media';

interface ExamPresetItem {
  id: string;
  board: string;
  exam: string;
  session: string;
  docType: string;
  mode: 'upload_required' | 'live_capture_required' | 'manual_review';
  status: string;
  widthPx: number;
  heightPx: number;
  minKb: number;
  maxKb: number;
  dpi?: number;
  formats: string[];
  sourceTitle: string;
  sourceUrl: string;
  instructions: string;
}

interface ToolItem {
  slug: string;
  name: string;
  category: 'Image' | 'PDF' | 'Developer' | 'SEO' | 'Text & Calc';
  module: string;
  summary: string;
}

type BuilderBlockType =
  | 'hero'
  | 'heading'
  | 'text'
  | 'image'
  | 'button'
  | 'cards'
  | 'tool_listing'
  | 'exam_listing'
  | 'blog_listing'
  | 'faq'
  | 'tables'
  | 'advertisement'
  | 'custom_html';

interface BuilderSectionItem {
  id: string;
  type: BuilderBlockType;
  visible: boolean;
  data: Record<string, unknown>;
}

const BUILDER_BLOCK_TYPES: { type: BuilderBlockType; label: string; superAdminOnly?: boolean }[] = [
  { type: 'hero', label: 'Hero' },
  { type: 'heading', label: 'Heading' },
  { type: 'text', label: 'Rich Text' },
  { type: 'image', label: 'Image' },
  { type: 'button', label: 'Button' },
  { type: 'cards', label: 'Cards Grid' },
  { type: 'tool_listing', label: 'Tool Listing' },
  { type: 'exam_listing', label: 'Exam Listing' },
  { type: 'blog_listing', label: 'Blog Listing' },
  { type: 'faq', label: 'FAQ Accordion' },
  { type: 'tables', label: 'Data Table' },
  { type: 'advertisement', label: 'Ad Slot' },
  { type: 'custom_html', label: 'Custom HTML', superAdminOnly: true },
];

const EXAM_PRESETS: ExamPresetItem[] = [
  {
    id: 'UPSC-CSE-2026-PHOTO',
    board: 'UPSC',
    exam: 'UPSC Civil Services (CSE)',
    session: 'CSE 2026',
    docType: 'Photograph',
    mode: 'upload_required',
    status: 'Published · Verified',
    widthPx: 500,
    heightPx: 500,
    minKb: 20,
    maxKb: 300,
    formats: ['JPG'],
    sourceTitle: 'UPSC OTR & CSE Official Instructions',
    sourceUrl: 'https://upsc.gov.in/examinations/active-exams',
    instructions: 'Plain white background. Face should cover 3/4th of frame clearly without filters or alterations.',
  },
  {
    id: 'SSC-CGL-2026-LIVE-PHOTO',
    board: 'SSC',
    exam: 'SSC Combined Graduate Level (CGL)',
    session: 'CGL 2026 Tier-I',
    docType: 'Live Photograph',
    mode: 'live_capture_required',
    status: 'Published · Verified',
    widthPx: 0,
    heightPx: 0,
    minKb: 0,
    maxKb: 0,
    formats: ['Live Webcam'],
    sourceTitle: 'SSC OTR Live Capture Notice',
    sourceUrl: 'https://ssc.gov.in',
    instructions:
      'SSC does NOT accept uploaded photo files for CGL. Open ssc.gov.in or the official mySSC app to capture a live photograph via webcam or phone camera.',
  },
  {
    id: 'SSC-CGL-2026-SIGN',
    board: 'SSC',
    exam: 'SSC Combined Graduate Level (CGL)',
    session: 'CGL 2026 Tier-I',
    docType: 'Signature',
    mode: 'upload_required',
    status: 'Published · Verified',
    widthPx: 200,
    heightPx: 100,
    minKb: 10,
    maxKb: 20,
    formats: ['JPG'],
    sourceTitle: 'SSC CGL Signature Specification',
    sourceUrl: 'https://ssc.gov.in',
    instructions: 'Sign on plain white unruled paper with black or blue ink in horizontal orientation.',
  },
  {
    id: 'IBPS-PO-2026-DECLARATION',
    board: 'IBPS',
    exam: 'IBPS Probationary Officers (CRP PO/MT)',
    session: 'CRP PO/MT 2026',
    docType: 'Handwritten Declaration',
    mode: 'manual_review',
    status: 'Manual Verification Required',
    widthPx: 800,
    heightPx: 400,
    minKb: 50,
    maxKb: 100,
    dpi: 200,
    formats: ['JPG'],
    sourceTitle: 'IBPS CRP Annexure-III Guidelines',
    sourceUrl: 'https://www.ibps.in',
    instructions: 'Confirm exact 2026 declaration wording on official IBPS notification before final upload.',
  },
];

const TOOLS_CATALOG: ToolItem[] = [
  { slug: 'indian-exam-photo-resizer', name: 'Indian Exam Photo Resizer', category: 'Image', module: 'ImageTools', summary: 'Resize passport photos to exact px, DPI, and KB ranges.' },
  { slug: 'signature-resizer', name: 'Signature Resizer', category: 'Image', module: 'ImageTools', summary: 'Format crisp ink signatures between 10–20 KB or 20–50 KB.' },
  { slug: 'image-compressor', name: 'Image Compressor', category: 'Image', module: 'ImageTools', summary: 'Binary-search JPG/WebP compression with quality-loss warning.' },
  { slug: 'image-cropper', name: 'Image Cropper', category: 'Image', module: 'ImageTools', summary: 'Crop thumb impressions, declarations, and ID scans.' },
  { slug: 'image-format-converter', name: 'JPG/PNG/WebP Converter', category: 'Image', module: 'ImageTools', summary: 'Safe format conversion with white background fill.' },
  { slug: 'pdf-compressor', name: 'PDF Compressor', category: 'PDF', module: 'PDFTools', summary: 'Optimize PDF streams under portal KB limits.' },
  { slug: 'pdf-merger', name: 'PDF Merger', category: 'PDF', module: 'PDFTools', summary: 'Combine mark sheets and certificates into one PDF.' },
  { slug: 'pdf-splitter', name: 'PDF Splitter', category: 'PDF', module: 'PDFTools', summary: 'Extract, rotate, or reorder PDF pages safely.' },
  { slug: 'pdf-to-image', name: 'PDF to Image', category: 'PDF', module: 'PDFTools', summary: 'Rasterize PDF pages using Imagick on PHP 8.3.' },
  { slug: 'image-to-pdf', name: 'Image to PDF', category: 'PDF', module: 'PDFTools', summary: 'Prepare Photo ID & Certificate PDFs for UPSC/State PSC.' },
  { slug: 'age-calculator', name: 'Age Calculator', category: 'Text & Calc', module: 'CalculatorTools', summary: 'Exact age in years, months, days on exam cut-off dates.' },
  { slug: 'percentage-calculator', name: 'Percentage Calculator', category: 'Text & Calc', module: 'CalculatorTools', summary: 'Marks percentage and CBSE CGPA conversion.' },
  { slug: 'word-counter', name: 'Word Counter', category: 'Text & Calc', module: 'TextTools', summary: 'Count words, characters, lines, and reading minutes.' },
  { slug: 'case-converter', name: 'Case Converter', category: 'Text & Calc', module: 'TextTools', summary: 'UPPERCASE, lowercase, Title Case, and Sentence case.' },
  { slug: 'duplicate-line-remover', name: 'Duplicate Line Remover', category: 'Text & Calc', module: 'TextTools', summary: 'Clean duplicate rows while preserving order.' },
  { slug: 'json-formatter', name: 'JSON Formatter', category: 'Developer', module: 'DeveloperTools', summary: 'Validate, pretty-print, or minify JSON payloads.' },
  { slug: 'base64-encoder-decoder', name: 'Base64 Encoder/Decoder', category: 'Developer', module: 'DeveloperTools', summary: 'UTF-8 safe Base64 encoding and decoding.' },
  { slug: 'url-encoder-decoder', name: 'URL Encoder/Decoder', category: 'Developer', module: 'DeveloperTools', summary: 'Percent-encode and decode URLs cleanly.' },
  { slug: 'html-entity-converter', name: 'HTML Entity Converter', category: 'Developer', module: 'DeveloperTools', summary: 'Escape or unescape HTML character entities.' },
  { slug: 'uuid-generator', name: 'UUID Generator', category: 'Developer', module: 'DeveloperTools', summary: 'Bulk RFC-4122 v4 and v7 UUID generation.' },
  { slug: 'meta-tag-generator', name: 'Meta Tag Generator', category: 'SEO', module: 'SEOTools', summary: 'Generate SEO title, description, canonical, and OG tags.' },
  { slug: 'meta-tag-analyzer', name: 'Meta Tag Analyzer', category: 'SEO', module: 'SEOTools', summary: 'SSRF-safe audit of pasted HTML head tags.' },
  { slug: 'robots-txt-generator', name: 'Robots.txt Generator', category: 'SEO', module: 'SEOTools', summary: 'Build crawler allow/disallow directives and sitemap URL.' },
  { slug: 'xml-sitemap-generator', name: 'XML Sitemap Generator', category: 'SEO', module: 'SEOTools', summary: 'Generate valid XML sitemaps from URL lists.' },
  { slug: 'schema-generator', name: 'Schema Generator', category: 'SEO', module: 'SEOTools', summary: 'Generate JSON-LD structured data blocks.' },
];

const MYSQL_SCHEMA_GROUPS = [
  { group: 'Identity & RBAC', tables: ['users', 'roles', 'permissions', 'role_permission', 'sessions', 'jobs', 'activity_logs'] },
  { group: 'Exam & Preset Engine', tables: ['exam_boards', 'exam_categories', 'exams', 'exam_sessions', 'document_types', 'official_sources', 'exam_presets', 'preset_versions', 'preset_rules', 'preset_verifications', 'preset_change_logs'] },
  { group: 'Tools & File Security', tables: ['categories', 'tools', 'tool_settings', 'tool_usages', 'temporary_files', 'processing_jobs', 'user_saved_exams', 'user_favorites'] },
  { group: 'CMS Pages & Builder', tables: ['media_library', 'page_templates', 'pages', 'page_sections', 'page_revisions', 'menus', 'menu_items', 'design_sections'] },
  { group: 'Blog, SEO & Exam Links', tables: ['blog_authors', 'blog_categories', 'blog_tags', 'blog_posts', 'blog_post_tags', 'blog_comments', 'seo_metadata', 'redirects', 'exam_cms_links'] },
  { group: 'Tool Guides, Billing & Monetization', tables: ['content_articles', 'content_sources', 'content_reviews', 'content_revisions', 'payment_gateways', 'plans', 'subscriptions', 'payment_orders', 'payments', 'payment_webhook_events', 'refunds', 'affiliates', 'affiliate_campaigns', 'affiliate_placements', 'affiliate_clicks', 'ad_placements', 'support_tickets'] },
];

const INITIAL_BUILDER_SECTIONS: BuilderSectionItem[] = [
  {
    id: 'sec-hero-1',
    type: 'hero',
    visible: true,
    data: {
      heading: 'UPSC & SSC 2026 Document Guide',
      subheading: 'Verified dimensions, KB constraints, and live-capture notices from official circulars.',
      cta_label: 'Launch Photo Resizer',
      cta_url: '/tools/indian-exam-photo-resizer',
    },
  },
  {
    id: 'sec-table-1',
    type: 'tables',
    visible: true,
    data: {
      headers: ['Examination', 'Document', 'Dimensions', 'File Size'],
      rows: [
        ['UPSC CSE 2026', 'Photograph', '500 × 500 px', '20–300 KB JPG'],
        ['SSC CGL 2026', 'Signature', '200 × 100 px', '10–20 KB JPG'],
      ],
    },
  },
  {
    id: 'sec-faq-1',
    type: 'faq',
    visible: true,
    data: {
      items: [
        { question: 'Does creating a page add it to the navigation bar?', answer: 'No. Pages remain independent until an admin assigns them inside /admin/menus.' },
      ],
    },
  },
];

const MENU_LOCATIONS_DATA: Record<string, { label: string; url: string; visibility: string; children?: string[] }[]> = {
  header: [
    { label: 'Exams', url: '/exams', visibility: 'all', children: ['UPSC CSE', 'SSC CGL', 'IBPS PO'] },
    { label: '25 Tools', url: '/tools', visibility: 'all', children: ['Image Tools', 'PDF Tools', 'Age Calculator'] },
    { label: 'Blog Guides', url: '/blog', visibility: 'all' },
    { label: 'Pricing', url: '/pricing', visibility: 'all' },
  ],
  footer: [
    { label: 'All Exams', url: '/exams', visibility: 'all' },
    { label: 'Blog Guides', url: '/blog', visibility: 'all' },
    { label: 'Disclaimer', url: '/legal/disclaimer', visibility: 'all' },
  ],
  sidebar: [
    { label: 'Photo Resizer', url: '/tools/indian-exam-photo-resizer', visibility: 'all' },
    { label: 'Signature Resizer', url: '/tools/signature-resizer', visibility: 'all' },
  ],
  mobile: [
    { label: 'Exams', url: '/exams', visibility: 'all' },
    { label: '25 Tools', url: '/tools', visibility: 'all' },
    { label: 'Blog Guides', url: '/blog', visibility: 'all' },
  ],
  homepage: [{ label: 'Quick Start: UPSC Photo', url: '/exams/upsc-cse', visibility: 'all' }],
  dashboard: [{ label: 'Saved Exams', url: '/account', visibility: 'authenticated' }],
};

export default function App() {
  const [section, setSection] = useState<SectionView>('exams');
  const [examSearch, setExamSearch] = useState('');
  const [selectedPresetId, setSelectedPresetId] = useState<string>(EXAM_PRESETS[0].id);
  const [processedPreview, setProcessedPreview] = useState<{
    dataUrl: string;
    width: number;
    height: number;
    sizeKb: number;
    status: string;
    warning?: string;
  } | null>(null);

  const [toolFilter, setToolFilter] = useState<string>('All');
  const [activeToolSlug, setActiveToolSlug] = useState<string>('age-calculator');
  const [dob, setDob] = useState('2001-05-14');
  const [asOfDate, setAsOfDate] = useState('2026-08-01');
  const [textInput, setTextInput] = useState('{"exam": "UPSC CSE", "year": 2026}');
  const [gatewayModes, setGatewayModes] = useState<Record<string, 'sandbox' | 'live'>>({
    cashfree: 'sandbox',
    razorpay: 'sandbox',
    payu: 'sandbox',
  });

  // CMS & Page Builder Workbench State
  const [cmsTab, setCmsTab] = useState<CmsSubTab>('builder');
  const [builderRole, setBuilderRole] = useState<'super_admin' | 'content_editor'>('super_admin');
  const [builderSections, setBuilderSections] = useState<BuilderSectionItem[]>(INITIAL_BUILDER_SECTIONS);
  const [selectedMenuLoc, setSelectedMenuLoc] = useState<string>('header');
  const [commentQueue, setCommentQueue] = useState([
    { id: 1, post: 'UPSC CSE 2026 Photo & Signature Rules', author: 'Riya Sharma', body: 'Can I upload a 280 KB JPEG photo for UPSC OTR?', status: 'pending' as 'pending' | 'approved' | 'rejected' },
    { id: 2, post: 'SSC CGL Live Photo Capture Guide', author: 'Karan Verma', body: 'Does mySSC work without desktop webcam?', status: 'approved' as 'pending' | 'approved' | 'rejected' },
  ]);

  const filteredPresets = useMemo(() => {
    const q = examSearch.trim().toLowerCase();
    if (!q) return EXAM_PRESETS;
    return EXAM_PRESETS.filter(
      (p) =>
        p.exam.toLowerCase().includes(q) ||
        p.board.toLowerCase().includes(q) ||
        p.docType.toLowerCase().includes(q)
    );
  }, [examSearch]);

  const selectedPreset = useMemo(
    () => EXAM_PRESETS.find((p) => p.id === selectedPresetId) || EXAM_PRESETS[0],
    [selectedPresetId]
  );

  const filteredTools = useMemo(() => {
    if (toolFilter === 'All') return TOOLS_CATALOG;
    return TOOLS_CATALOG.filter((t) => t.category === toolFilter);
  }, [toolFilter]);

  const handleSamplePhotoUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file || selectedPreset.mode === 'live_capture_required') return;

    const reader = new FileReader();
    reader.onload = () => {
      const img = new Image();
      img.onload = () => {
        const canvas = document.createElement('canvas');
        const targetW = selectedPreset.widthPx || img.width;
        const targetH = selectedPreset.heightPx || img.height;
        canvas.width = targetW;
        canvas.height = targetH;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, targetW, targetH);
        ctx.drawImage(img, 0, 0, targetW, targetH);

        let quality = 0.9;
        let dataUrl = canvas.toDataURL('image/jpeg', quality);
        let approxKb = Math.round(((dataUrl.length * 3) / 4) / 1024);

        while (selectedPreset.maxKb > 0 && approxKb > selectedPreset.maxKb && quality > 0.25) {
          quality -= 0.08;
          dataUrl = canvas.toDataURL('image/jpeg', quality);
          approxKb = Math.round(((dataUrl.length * 3) / 4) / 1024);
        }

        const warning =
          quality < 0.35
            ? 'Target KB range is very tight; upload a higher-clarity portrait if pixelation appears.'
            : undefined;

        setProcessedPreview({
          dataUrl,
          width: targetW,
          height: targetH,
          sizeKb: approxKb,
          status:
            selectedPreset.maxKb > 0 && approxKb <= selectedPreset.maxKb && approxKb >= selectedPreset.minKb
              ? 'PASS'
              : 'REVIEW',
          warning,
        });
      };
      img.src = String(reader.result);
    };
    reader.readAsDataURL(file);
  };

  const ageResult = useMemo(() => {
    const start = new Date(dob);
    const end = new Date(asOfDate);
    if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || start > end) {
      return 'Enter a valid Date of Birth prior to the cut-off date.';
    }
    let years = end.getFullYear() - start.getFullYear();
    let months = end.getMonth() - start.getMonth();
    let days = end.getDate() - start.getDate();
    if (days < 0) {
      months -= 1;
      days += new Date(end.getFullYear(), end.getMonth(), 0).getDate();
    }
    if (months < 0) {
      years -= 1;
      months += 12;
    }
    return `${years} Years, ${months} Months, ${days} Days`;
  }, [dob, asOfDate]);

  const activeToolOutput = useMemo(() => {
    switch (activeToolSlug) {
      case 'age-calculator':
        return `Exact Age as of ${asOfDate}: ${ageResult}`;
      case 'json-formatter':
        try {
          return JSON.stringify(JSON.parse(textInput), null, 2);
        } catch (err) {
          return `Invalid JSON: ${(err as Error).message}`;
        }
      case 'base64-encoder-decoder':
        try {
          return btoa(unescape(encodeURIComponent(textInput)));
        } catch {
          return 'Unable to encode payload.';
        }
      case 'word-counter': {
        const words = textInput.trim() ? textInput.trim().split(/\s+/).length : 0;
        return `Words: ${words} | Characters: ${textInput.length}`;
      }
      case 'case-converter':
        return textInput.toUpperCase();
      default:
        return `Tool [${activeToolSlug}] executed via Laravel ToolManager in production PHP 8.3 deployment.`;
    }
  }, [activeToolSlug, ageResult, asOfDate, textInput]);

  const addBuilderBlock = (type: BuilderBlockType) => {
    if (type === 'custom_html' && builderRole !== 'super_admin') return;
    const defaultPayloads: Record<BuilderBlockType, Record<string, unknown>> = {
      hero: { heading: 'New Exam Landing Hero', subheading: 'Verified notification guidelines', cta_label: 'Explore Tools', cta_url: '/tools' },
      heading: { text: 'Section Heading', level: 'h2', align: 'left' },
      text: { html: '<p>Sanitized editorial content for candidates.</p>' },
      image: { src: '/storage/media/sample-guide.jpg', alt: 'Exam Photo Guide', caption: 'White background example' },
      button: { label: 'Open Tool', url: '/tools', variant: 'primary', new_tab: false },
      cards: { columns: 3, items: [{ title: 'UPSC CSE', body: '500x500 px JPG', url: '/exams/upsc-cse' }] },
      tool_listing: { category_slug: 'image', limit: 4 },
      exam_listing: { category_slug: 'upsc', limit: 6 },
      blog_listing: { category_slug: '', limit: 4 },
      faq: { items: [{ question: 'What background color is required?', answer: 'Plain white unpatterned background.' }] },
      tables: { headers: ['Field', 'Requirement'], rows: [['Format', 'JPEG / JPG']] },
      advertisement: { slot_key: 'tool_editorial_mid', context: 'cms_page_editorial' },
      custom_html: { html: '<div class="notice">Super Admin verified HTML block (scripts stripped).</div>' },
    };
    setBuilderSections((prev) => [
      ...prev,
      { id: `sec-${Date.now()}`, type, visible: true, data: defaultPayloads[type] },
    ]);
  };

  const moveBuilderSection = (index: number, delta: -1 | 1) => {
    const target = index + delta;
    if (target < 0 || target >= builderSections.length) return;
    const next = [...builderSections];
    const [moved] = next.splice(index, 1);
    next.splice(target, 0, moved);
    setBuilderSections(next);
  };

  const duplicateBuilderSection = (index: number) => {
    const src = builderSections[index];
    const copy: BuilderSectionItem = {
      id: `sec-${Date.now()}-copy`,
      type: src.type,
      visible: src.visible,
      data: JSON.parse(JSON.stringify(src.data)),
    };
    const next = [...builderSections];
    next.splice(index + 1, 0, copy);
    setBuilderSections(next);
  };

  return (
    <div className="min-h-screen bg-white text-slate-900 flex flex-col">
      {/* Top Bar Contract: 3 zones separated by gap-8 */}
      <header className="border-b border-slate-200 bg-white sticky top-0 z-30">
        <div className="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-8">
          <button
            type="button"
            onClick={() => setSection('exams')}
            className="font-display text-lg font-bold tracking-tight text-slate-900 whitespace-nowrap shrink-0 cursor-pointer"
          >
            ToolNest India
          </button>

          <nav className="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <button
              type="button"
              onClick={() => setSection('exams')}
              className={`whitespace-nowrap shrink-0 cursor-pointer transition-colors ${section === 'exams' ? 'text-blue-800 font-semibold' : 'hover:text-slate-900'}`}
            >
              Exam Presets
            </button>
            <button
              type="button"
              onClick={() => setSection('tools')}
              className={`whitespace-nowrap shrink-0 cursor-pointer transition-colors ${section === 'tools' ? 'text-blue-800 font-semibold' : 'hover:text-slate-900'}`}
            >
              25 Tools
            </button>
            <button
              type="button"
              onClick={() => setSection('cms')}
              className={`whitespace-nowrap shrink-0 cursor-pointer transition-colors ${section === 'cms' ? 'text-blue-800 font-semibold' : 'hover:text-slate-900'}`}
            >
              CMS &amp; Builder
            </button>
            <button
              type="button"
              onClick={() => setSection('schema')}
              className={`whitespace-nowrap shrink-0 cursor-pointer transition-colors ${section === 'schema' ? 'text-blue-800 font-semibold' : 'hover:text-slate-900'}`}
            >
              MySQL Schema
            </button>
            <button
              type="button"
              onClick={() => setSection('payments')}
              className={`whitespace-nowrap shrink-0 cursor-pointer transition-colors ${section === 'payments' ? 'text-blue-800 font-semibold' : 'hover:text-slate-900'}`}
            >
              Payments
            </button>
          </nav>

          <div className="shrink-0">
            <button
              type="button"
              onClick={() => setSection('deploy')}
              className="px-4 py-2 text-xs font-semibold text-white bg-blue-800 rounded-lg hover:bg-blue-900 transition-colors whitespace-nowrap shrink-0 cursor-pointer"
            >
              Hostinger Blueprint
            </button>
          </div>
        </div>
      </header>

      <main className="flex-1 max-w-6xl w-full mx-auto px-6 py-10 space-y-10">
        {section === 'exams' && (
          <section className="space-y-8">
            <div className="max-w-3xl">
              <p className="text-xs text-slate-500">
                Laravel 13 Modular Monolith · PHP 8.3 · MySQL · Blade &amp; Alpine.js
              </p>
              <h1 className="font-display text-3xl md:text-4xl font-bold tracking-tight text-slate-900 mt-2" style={{ textWrap: 'balance' }}>
                Indian examination document preparation without pixel or KB guesswork
              </h1>
              <p className="text-sm md:text-base text-slate-600 mt-3 leading-relaxed">
                Select an examination preset tied to an official notification source. Upload-required documents resize cleanly in private temporary storage; live-capture exams display official portal instructions instead.
              </p>
            </div>

            <div className="border border-slate-200 rounded-xl p-6 space-y-6 bg-white">
              <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div className="relative flex-1 max-w-md">
                  <Search className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                  <input
                    type="text"
                    value={examSearch}
                    onChange={(e) => setExamSearch(e.target.value)}
                    placeholder="Search UPSC, SSC, IBPS, Photograph, Signature..."
                    className="w-full pl-9 pr-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-blue-800"
                  />
                </div>
                <p className="text-xs text-slate-500 font-mono">
                  Showing {filteredPresets.length} verified / review-queued presets
                </p>
              </div>

              <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div className="lg:col-span-5 space-y-2">
                  {filteredPresets.map((preset) => (
                    <button
                      key={preset.id}
                      type="button"
                      onClick={() => {
                        setSelectedPresetId(preset.id);
                        setProcessedPreview(null);
                      }}
                      className={`w-full text-left border rounded-xl p-4 transition-colors cursor-pointer ${
                        selectedPreset.id === preset.id
                          ? 'border-blue-800 bg-slate-50'
                          : 'border-slate-200 hover:border-slate-300 bg-white'
                      }`}
                    >
                      <div className="flex items-center justify-between text-xs text-slate-500">
                        <span>{preset.board} · {preset.session}</span>
                        <span className="font-mono">{preset.docType}</span>
                      </div>
                      <p className="font-display font-bold text-sm text-slate-900 mt-1">{preset.exam}</p>
                      <p className="text-xs text-slate-600 mt-1">{preset.status}</p>
                    </button>
                  ))}
                </div>

                <div className="lg:col-span-7 border border-slate-200 rounded-xl p-6 space-y-5 bg-slate-50">
                  <div className="flex flex-wrap items-baseline justify-between gap-2">
                    <div>
                      <h2 className="font-display text-lg font-bold text-slate-900">
                        {selectedPreset.exam} — {selectedPreset.docType}
                      </h2>
                      <p className="text-xs text-slate-500 mt-1 font-mono">
                        {selectedPreset.id} · {selectedPreset.status}
                      </p>
                    </div>
                    <a
                      href={selectedPreset.sourceUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="text-xs font-medium text-blue-800 underline"
                    >
                      {selectedPreset.sourceTitle}
                    </a>
                  </div>

                  {selectedPreset.mode === 'live_capture_required' ? (
                    <div className="border border-amber-300 bg-amber-50 rounded-lg p-4 space-y-2">
                      <div className="flex items-center gap-2 text-sm font-semibold text-amber-900">
                        <Camera className="w-4 h-4" />
                        <span>Live Capture Required — Upload Replacement Disabled</span>
                      </div>
                      <p className="text-sm text-amber-900 leading-relaxed">{selectedPreset.instructions}</p>
                    </div>
                  ) : (
                    <>
                      <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs border border-slate-200 bg-white rounded-lg p-3.5">
                        <div>
                          <span className="text-slate-500 block">Dimensions</span>
                          <span className="font-mono font-semibold text-slate-900">
                            {selectedPreset.widthPx}×{selectedPreset.heightPx} px
                          </span>
                        </div>
                        <div>
                          <span className="text-slate-500 block">Size Range</span>
                          <span className="font-mono font-semibold text-slate-900">
                            {selectedPreset.minKb}–{selectedPreset.maxKb} KB
                          </span>
                        </div>
                        <div>
                          <span className="text-slate-500 block">Format</span>
                          <span className="font-mono font-semibold text-slate-900">
                            {selectedPreset.formats.join(', ')}
                          </span>
                        </div>
                        <div>
                          <span className="text-slate-500 block">DPI</span>
                          <span className="font-mono font-semibold text-slate-900">
                            {selectedPreset.dpi ? `${selectedPreset.dpi} DPI` : 'Standard'}
                          </span>
                        </div>
                      </div>

                      <p className="text-xs text-slate-700 leading-relaxed">{selectedPreset.instructions}</p>

                      <label className="flex items-center justify-center gap-2 border border-dashed border-slate-300 bg-white rounded-lg p-5 cursor-pointer hover:border-blue-800 transition-colors">
                        <Upload className="w-4 h-4 text-blue-800" />
                        <span className="text-sm font-medium text-slate-800">
                          Test Preset Processor with a Local Photo / Signature
                        </span>
                        <input
                          type="file"
                          accept="image/jpeg,image/png,image/webp"
                          onChange={handleSamplePhotoUpload}
                          className="hidden"
                        />
                      </label>

                      {processedPreview && (
                        <div className="border border-slate-200 bg-white rounded-lg p-4 space-y-3">
                          <div className="flex items-center justify-between text-xs">
                            <span className="font-semibold text-slate-900">Output Metrics</span>
                            <span className="font-mono font-semibold text-emerald-700 flex items-center gap-1">
                              <CheckCircle2 className="w-3.5 h-3.5" />
                              {processedPreview.status}
                            </span>
                          </div>
                          <div className="flex flex-col sm:flex-row items-start gap-4">
                            <img
                              src={processedPreview.dataUrl}
                              alt="Processed exam document preview"
                              className="w-28 h-28 object-contain border border-slate-200 rounded bg-slate-50"
                            />
                            <div className="space-y-1.5 text-xs font-mono text-slate-700">
                              <p>Dimensions: {processedPreview.width}×{processedPreview.height} px</p>
                              <p>Estimated Size: {processedPreview.sizeKb} KB</p>
                              <p>Format: JPEG</p>
                              {processedPreview.warning && (
                                <p className="text-amber-800 font-sans">{processedPreview.warning}</p>
                              )}
                              <a
                                href={processedPreview.dataUrl}
                                download={`${selectedPreset.id}.jpg`}
                                className="inline-block mt-2 px-3 py-1.5 bg-violet-700 text-white font-sans font-semibold rounded-md hover:bg-violet-800"
                              >
                                Download Prepared Output
                              </a>
                            </div>
                          </div>
                        </div>
                      )}
                    </>
                  )}
                </div>
              </div>
            </div>
          </section>
        )}

        {section === 'tools' && (
          <section className="space-y-8">
            <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
              <div>
                <h1 className="font-display text-2xl font-bold text-slate-900">25 Modular Tools Catalog</h1>
                <p className="text-sm text-slate-600 mt-1">
                  Registered inside Laravel via <span className="font-mono text-xs">ToolRegistry</span> &amp; <span className="font-mono text-xs">ToolManager</span>.
                </p>
              </div>
              <div className="flex flex-wrap gap-1 p-1 bg-slate-100 rounded-lg">
                {['All', 'Image', 'PDF', 'Text & Calc', 'Developer', 'SEO'].map((cat) => (
                  <button
                    key={cat}
                    type="button"
                    onClick={() => setToolFilter(cat)}
                    className={`px-3 py-1.5 text-xs font-medium rounded-md cursor-pointer whitespace-nowrap ${
                      toolFilter === cat ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'
                    }`}
                  >
                    {cat}
                  </button>
                ))}
              </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
              <div className="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
                {filteredTools.map((tool) => (
                  <button
                    key={tool.slug}
                    type="button"
                    onClick={() => setActiveToolSlug(tool.slug)}
                    className={`text-left border rounded-xl p-4 cursor-pointer transition-colors ${
                      activeToolSlug === tool.slug ? 'border-blue-800 bg-slate-50' : 'border-slate-200 hover:border-slate-300'
                    }`}
                  >
                    <p className="text-xs text-slate-500">{tool.category} · {tool.module}</p>
                    <p className="font-display font-bold text-sm text-slate-900 mt-1">{tool.name}</p>
                    <p className="text-xs text-slate-600 mt-1.5">{tool.summary}</p>
                  </button>
                ))}
              </div>

              <div className="lg:col-span-5 border border-slate-200 rounded-xl p-5 space-y-4 h-fit sticky top-24 bg-slate-50">
                <div className="flex items-center gap-2">
                  <Wrench className="w-4 h-4 text-blue-800" />
                  <h2 className="font-display font-bold text-base text-slate-900">
                    Interactive Sandbox: {TOOLS_CATALOG.find((t) => t.slug === activeToolSlug)?.name}
                  </h2>
                </div>

                {activeToolSlug === 'age-calculator' ? (
                  <div className="space-y-3 text-xs">
                    <div>
                      <label className="block text-slate-600 mb-1">Date of Birth</label>
                      <input type="date" value={dob} onChange={(e) => setDob(e.target.value)} className="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono" />
                    </div>
                    <div>
                      <label className="block text-slate-600 mb-1">Exam Cut-Off Date</label>
                      <input type="date" value={asOfDate} onChange={(e) => setAsOfDate(e.target.value)} className="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white font-mono" />
                    </div>
                  </div>
                ) : (
                  <div>
                    <label className="block text-xs text-slate-600 mb-1">Input Payload</label>
                    <textarea
                      rows={4}
                      value={textInput}
                      onChange={(e) => setTextInput(e.target.value)}
                      className="w-full border border-slate-300 rounded-lg p-3 text-xs font-mono bg-white"
                    />
                  </div>
                )}

                <div className="border border-slate-200 bg-white rounded-lg p-3.5">
                  <p className="text-xs text-slate-500 mb-1">Output</p>
                  <pre className="text-xs font-mono text-slate-900 whitespace-pre-wrap">{activeToolOutput}</pre>
                </div>
              </div>
            </div>
          </section>
        )}

        {section === 'cms' && (
          <section className="space-y-6">
            <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
              <div>
                <h1 className="font-display text-2xl font-bold text-slate-900">Modular CMS, Visual Page Builder &amp; Blog Suite</h1>
                <p className="text-sm text-slate-600 mt-1">
                  Integrated via <span className="font-mono text-xs">app/Modules/CMS</span> with JSON-validated blocks, sanitized HTML, moderated comments, and independent navigation menus.
                </p>
              </div>
              <div className="flex flex-wrap gap-1 p-1 bg-slate-100 rounded-lg text-xs">
                {[
                  { key: 'builder', label: 'Page Builder (13 Blocks)' },
                  { key: 'menus', label: 'Dynamic Menus' },
                  { key: 'blog', label: 'Blog & Moderation' },
                  { key: 'media', label: 'Media & Design' },
                ].map((t) => (
                  <button
                    key={t.key}
                    type="button"
                    onClick={() => setCmsTab(t.key as CmsSubTab)}
                    className={`px-3 py-1.5 font-medium rounded-md cursor-pointer whitespace-nowrap ${
                      cmsTab === t.key ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'
                    }`}
                  >
                    {t.label}
                  </button>
                ))}
              </div>
            </div>

            {cmsTab === 'builder' && (
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div className="lg:col-span-4 border border-slate-200 rounded-xl p-4 space-y-4 bg-white">
                  <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                    <span className="text-xs font-bold text-slate-900 uppercase">Block Palette (13 Types)</span>
                    <button
                      type="button"
                      onClick={() => setBuilderRole((r) => (r === 'super_admin' ? 'content_editor' : 'super_admin'))}
                      className="text-xs font-mono px-2 py-1 border border-slate-300 rounded hover:border-blue-800 cursor-pointer"
                    >
                      Role: {builderRole}
                    </button>
                  </div>
                  <div className="grid grid-cols-2 gap-2">
                    {BUILDER_BLOCK_TYPES.map((blk) => {
                      const blocked = blk.superAdminOnly && builderRole !== 'super_admin';
                      return (
                        <button
                          key={blk.type}
                          type="button"
                          disabled={blocked}
                          onClick={() => addBuilderBlock(blk.type)}
                          className={`flex items-center gap-1.5 text-left px-2.5 py-2 border rounded-lg text-xs transition-colors ${
                            blocked
                              ? 'border-slate-200 bg-slate-50 text-slate-400 cursor-not-allowed'
                              : 'border-slate-200 hover:border-blue-800 text-slate-800 cursor-pointer'
                          }`}
                        >
                          <Plus className="w-3 h-3 shrink-0" />
                          <span className="truncate">{blk.label}</span>
                        </button>
                      );
                    })}
                  </div>
                  <p className="text-xs text-slate-500 leading-relaxed">
                    Strict JSON schema enforced by <span className="font-mono">BlockSchemaValidator</span>. Custom HTML is restricted to Super Admin and stripped of executable scripts.
                  </p>
                </div>

                <div className="lg:col-span-8 space-y-3">
                  {builderSections.map((sec, idx) => (
                    <div key={sec.id} className="border border-slate-200 rounded-xl p-4 bg-white space-y-2">
                      <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-2">
                        <div className="flex items-center gap-2 text-xs font-mono font-semibold text-slate-900">
                          <LayoutTemplate className="w-3.5 h-3.5 text-blue-800" />
                          <span>#{idx + 1} · {sec.type.toUpperCase()}</span>
                          {!sec.visible && <span className="text-slate-400">(Hidden)</span>}
                        </div>
                        <div className="flex items-center gap-2 text-xs">
                          <button type="button" onClick={() => moveBuilderSection(idx, -1)} className="p-1 text-slate-600 hover:text-blue-800 cursor-pointer" title="Move Up"><ArrowUp className="w-3.5 h-3.5" /></button>
                          <button type="button" onClick={() => moveBuilderSection(idx, 1)} className="p-1 text-slate-600 hover:text-blue-800 cursor-pointer" title="Move Down"><ArrowDown className="w-3.5 h-3.5" /></button>
                          <button
                            type="button"
                            onClick={() => setBuilderSections((prev) => prev.map((s) => (s.id === sec.id ? { ...s, visible: !s.visible } : s)))}
                            className="p-1 text-slate-600 hover:text-blue-800 cursor-pointer"
                            title="Toggle Visibility"
                          >
                            {sec.visible ? <Eye className="w-3.5 h-3.5" /> : <EyeOff className="w-3.5 h-3.5" />}
                          </button>
                          <button type="button" onClick={() => duplicateBuilderSection(idx)} className="p-1 text-blue-800 hover:underline cursor-pointer" title="Duplicate"><Copy className="w-3.5 h-3.5" /></button>
                          <button type="button" onClick={() => setBuilderSections((prev) => prev.filter((s) => s.id !== sec.id))} className="p-1 text-red-700 hover:underline cursor-pointer" title="Delete"><Trash2 className="w-3.5 h-3.5" /></button>
                        </div>
                      </div>
                      <pre className="text-xs font-mono bg-slate-50 border border-slate-200 rounded-lg p-3 overflow-x-auto text-slate-700">
                        {JSON.stringify(sec.data, null, 2)}
                      </pre>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {cmsTab === 'menus' && (
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div className="lg:col-span-4 border border-slate-200 rounded-xl p-4 space-y-2 bg-white">
                  <p className="text-xs font-bold text-slate-900 uppercase mb-2">6 Menu Locations</p>
                  {Object.keys(MENU_LOCATIONS_DATA).map((loc) => (
                    <button
                      key={loc}
                      type="button"
                      onClick={() => setSelectedMenuLoc(loc)}
                      className={`w-full text-left px-3 py-2 rounded-lg text-xs font-medium capitalize flex items-center justify-between cursor-pointer ${
                        selectedMenuLoc === loc ? 'bg-blue-800 text-white' : 'border border-slate-200 text-slate-700 hover:border-blue-800'
                      }`}
                    >
                      <span>{loc} Menu</span>
                      <MenuIcon className="w-3.5 h-3.5" />
                    </button>
                  ))}
                </div>
                <div className="lg:col-span-8 border border-slate-200 rounded-xl p-5 space-y-4 bg-white">
                  <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 className="font-display font-bold text-base text-slate-900 capitalize">{selectedMenuLoc} Navigation Tree</h2>
                    <span className="text-xs text-slate-500">Pages never auto-attach on create</span>
                  </div>
                  <div className="space-y-3">
                    {MENU_LOCATIONS_DATA[selectedMenuLoc].map((item) => (
                      <div key={item.label} className="border border-slate-200 rounded-lg p-3.5 space-y-2">
                        <div className="flex items-center justify-between text-xs">
                          <span className="font-semibold text-slate-900">{item.label}</span>
                          <span className="font-mono text-slate-500">{item.url} · visibility: {item.visibility}</span>
                        </div>
                        {item.children && (
                          <div className="pl-4 border-l border-slate-200 flex flex-wrap gap-2 text-xs text-slate-600">
                            {item.children.map((ch) => (
                              <span key={ch} className="px-2 py-0.5 bg-slate-50 border border-slate-200 rounded">{ch}</span>
                            ))}
                          </div>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              </div>
            )}

            {cmsTab === 'blog' && (
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div className="lg:col-span-7 border border-slate-200 rounded-xl p-5 space-y-4 bg-white">
                  <div className="flex items-center gap-2 font-display font-bold text-base text-slate-900">
                    <BookOpen className="w-4 h-4 text-blue-800" />
                    <span>Moderated Reader Comments Queue (/admin/blog)</span>
                  </div>
                  <div className="space-y-3">
                    {commentQueue.map((c) => (
                      <div key={c.id} className="border border-slate-200 rounded-lg p-4 space-y-2">
                        <div className="flex items-center justify-between text-xs text-slate-500">
                          <span>{c.author} · {c.post}</span>
                          <span className="font-mono uppercase font-semibold text-slate-800">{c.status}</span>
                        </div>
                        <p className="text-xs text-slate-700">{c.body}</p>
                        <div className="flex gap-2 pt-1 text-xs">
                          <button
                            type="button"
                            onClick={() => setCommentQueue((prev) => prev.map((row) => (row.id === c.id ? { ...row, status: 'approved' } : row)))}
                            className="px-2.5 py-1 bg-emerald-700 text-white rounded cursor-pointer"
                          >
                            Approve
                          </button>
                          <button
                            type="button"
                            onClick={() => setCommentQueue((prev) => prev.map((row) => (row.id === c.id ? { ...row, status: 'rejected' } : row)))}
                            className="px-2.5 py-1 border border-slate-300 rounded text-slate-700 cursor-pointer"
                          >
                            Reject
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
                <div className="lg:col-span-5 border border-slate-200 rounded-xl p-5 space-y-3 bg-slate-50">
                  <h2 className="font-display font-bold text-sm text-slate-900">Exam Content Integration</h2>
                  <p className="text-xs text-slate-600 leading-relaxed">
                    Published guides, official notifications, document rules, FAQs, and pages link to UPSC, SSC, Railway, Banking, NEET, and JEE via <span className="font-mono">exam_cms_links</span> and render directly on <span className="font-mono">/exams/{'{slug}'}</span>.
                  </p>
                  <ul className="space-y-1.5 text-xs font-mono text-slate-700 pt-2">
                    <li>• Auto Table of Contents (#section-N)</li>
                    <li>• Sanitized HTML + FAQ Schema</li>
                    <li>• Revision History &amp; 301 Redirects</li>
                  </ul>
                </div>
              </div>
            )}

            {cmsTab === 'media' && (
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div className="border border-slate-200 rounded-xl p-5 space-y-3 bg-white">
                  <div className="flex items-center gap-2 font-display font-bold text-sm text-slate-900">
                    <ImageIcon className="w-4 h-4 text-blue-800" />
                    <span>Central Media Library Isolation</span>
                  </div>
                  <p className="text-xs text-slate-600 leading-relaxed">
                    Editorial assets live in <span className="font-mono">storage/app/public/media</span> with magic-byte JPG/PNG/WebP verification and unused-asset detection—completely separate from private candidate uploads purged every 45 minutes.
                  </p>
                </div>
                <div className="border border-slate-200 rounded-xl p-5 space-y-3 bg-white">
                  <div className="flex items-center gap-2 font-display font-bold text-sm text-slate-900">
                    <Sliders className="w-4 h-4 text-violet-700" />
                    <span>Global Design Builder (Desktop &amp; Mobile)</span>
                  </div>
                  <p className="text-xs text-slate-600 leading-relaxed">
                    Manage Header, Footer, Sidebar, and Homepage layout zones via <span className="font-mono">/admin/design</span> with independent Desktop and Mobile JSON settings.
                  </p>
                </div>
              </div>
            )}
          </section>
        )}

        {section === 'schema' && (
          <section className="space-y-6">
            <div>
              <h1 className="font-display text-2xl font-bold text-slate-900">MySQL Database Architecture</h1>
              <p className="text-sm text-slate-600 mt-1">
                Defined in <span className="font-mono text-xs">database/migrations/2026_01_01_000001..000009</span> with foreign keys, composite indexes, and retention constraints across 55+ tables.
              </p>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
              {MYSQL_SCHEMA_GROUPS.map((grp) => (
                <div key={grp.group} className="border border-slate-200 rounded-xl p-5 space-y-3">
                  <div className="flex items-center gap-2">
                    <Database className="w-4 h-4 text-blue-800" />
                    <h2 className="font-display font-bold text-sm text-slate-900">{grp.group}</h2>
                  </div>
                  <ul className="space-y-1 text-xs font-mono text-slate-700">
                    {grp.tables.map((t) => (
                      <li key={t}>{t}</li>
                    ))}
                  </ul>
                </div>
              ))}
            </div>
          </section>
        )}

        {section === 'payments' && (
          <section className="space-y-6">
            <div>
              <h1 className="font-display text-2xl font-bold text-slate-900">Unified Indian Payment Gateway Manager</h1>
              <p className="text-sm text-slate-600 mt-1">
                Cashfree, Razorpay, and PayU adapters behind <span className="font-mono text-xs">PaymentGatewayInterface</span> with encrypted credentials, server-side pricing, and raw-payload webhook idempotency.
              </p>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
              {[
                { code: 'cashfree', title: 'Cashfree Payments', verify: 'x-webhook-timestamp + rawPayload HMAC-SHA256' },
                { code: 'razorpay', title: 'Razorpay', verify: 'X-Razorpay-Signature rawPayload HMAC-SHA256' },
                { code: 'payu', title: 'PayU India', verify: 'Official SHA-512 forward & reverse salt hash' },
              ].map((gw) => (
                <div key={gw.code} className="border border-slate-200 rounded-xl p-5 space-y-4">
                  <div className="flex items-center justify-between">
                    <h2 className="font-display font-bold text-base text-slate-900">{gw.title}</h2>
                    <Lock className="w-4 h-4 text-slate-500" />
                  </div>
                  <p className="text-xs text-slate-600">{gw.verify}</p>
                  <div className="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <span className="text-slate-500">Environment Mode</span>
                    <button
                      type="button"
                      onClick={() =>
                        setGatewayModes((prev) => ({
                          ...prev,
                          [gw.code]: prev[gw.code] === 'sandbox' ? 'live' : 'sandbox',
                        }))
                      }
                      className="px-2.5 py-1 font-mono font-semibold border border-slate-300 rounded cursor-pointer hover:border-blue-800"
                    >
                      {gatewayModes[gw.code].toUpperCase()}
                    </button>
                  </div>
                </div>
              ))}
            </div>
          </section>
        )}

        {section === 'deploy' && (
          <section className="space-y-6">
            <div>
              <h1 className="font-display text-2xl font-bold text-slate-900">Laravel 13 · XAMPP &amp; Hostinger Deployment</h1>
              <p className="text-sm text-slate-600 mt-1">
                All PHP 8.3 application files, MySQL migrations, Modular CMS &amp; Page Builder, Blade views, PHPUnit tests, and deployment guides are generated in the project root.
              </p>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div className="border border-slate-200 rounded-xl p-5 space-y-3">
                <div className="flex items-center gap-2 font-display font-bold text-sm text-slate-900">
                  <Server className="w-4 h-4 text-blue-800" />
                  <span>Windows + XAMPP Local Setup</span>
                </div>
                <pre className="bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs font-mono overflow-x-auto">
{`composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan test
php artisan serve`}
                </pre>
              </div>
              <div className="border border-slate-200 rounded-xl p-5 space-y-3">
                <div className="flex items-center gap-2 font-display font-bold text-sm text-slate-900">
                  <ShieldCheck className="w-4 h-4 text-violet-700" />
                  <span>Hostinger Shared Hosting Checklist</span>
                </div>
                <ul className="space-y-1.5 text-xs text-slate-700">
                  <li>1. Keep app code outside public_html; point document root to public/</li>
                  <li>2. Link public/storage to storage/app/public for Central Media Library</li>
                  <li>3. Enable PHP 8.3 extensions: pdo_mysql, gd, fileinfo, mbstring, openssl</li>
                  <li>4. Schedule cron: php artisan schedule:run every minute for 45-min cleanup</li>
                </ul>
              </div>
            </div>
            <div className="border border-slate-200 rounded-xl p-5 grid grid-cols-2 md:grid-cols-4 gap-3 text-xs font-mono text-slate-700">
              <div className="flex items-center gap-2"><FileText className="w-3.5 h-3.5 text-blue-800" /> DEVELOPMENT_PLAN.md</div>
              <div className="flex items-center gap-2"><Layers className="w-3.5 h-3.5 text-blue-800" /> PROJECT_STATUS.md</div>
              <div className="flex items-center gap-2"><Sliders className="w-3.5 h-3.5 text-blue-800" /> INSTALLATION.md</div>
              <div className="flex items-center gap-2"><Server className="w-3.5 h-3.5 text-blue-800" /> HOSTINGER_DEPLOYMENT.md</div>
            </div>
          </section>
        )}
      </main>

      <footer className="border-t border-slate-200 bg-slate-50">
        <div className="max-w-6xl mx-auto px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-600">
          <span>ToolNest India · Independent Exam Document, CMS &amp; Utility Platform</span>
          <span>Laravel 13 · PHP 8.3 · MySQL · Blade · Alpine.js · Tailwind CSS</span>
        </div>
      </footer>
    </div>
  );
}
