import ApexCharts from 'apexcharts';

/**
 * Reusable ApexCharts wrappers for the Nakala Supply admin analytics module.
 *
 * Every helper reads the dashboard design tokens (CSS custom properties) so
 * charts follow the existing light/dark theme, and every formatter uses the
 * active locale. The module only builds and mounts charts — it never
 * fabricates data; callers always pass aggregates computed by the backend.
 *
 * Public surface: window.NSAnalytics
 */
const FONT = '"DM Sans",-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';

/** Colourblind-distinguishable palette, brand-adjacent. */
const PALETTE = ['#E8870E', '#3E7CA8', '#2E8B4A', '#B87000', '#8E5AA8', '#C23B2E', '#0E9AA7', '#6B655C'];

const STR = { noData: 'No data', total: 'Total' };

/** @type {Map<HTMLElement, ApexCharts>} */
const registry = new Map();

function css(name, fallback) {
  const value = getComputedStyle(document.documentElement).getPropertyValue(name);
  return (value || '').trim() || fallback;
}

/** Resolve the current design tokens for light/dark mode. */
function theme() {
  const dark = document.documentElement.dataset.theme === 'dark';
  return {
    dark,
    mode: dark ? 'dark' : 'light',
    ink: css('--ink', dark ? '#F3EFE8' : '#1B1B1B'),
    muted: css('--muted', dark ? '#A69F93' : '#6B655C'),
    line: css('--line', dark ? '#34302A' : '#E3DCCF'),
    surface: css('--surface', dark ? '#1F1D1A' : '#FFFFFF'),
    brand: css('--brand', '#E8870E'),
    accent: css('--accent', '#F6D43A'),
    ok: css('--ok', '#2E8B4A'),
    info: css('--info', '#3E7CA8'),
    warn: css('--warn', '#B87000'),
    bad: css('--bad', '#C23B2E'),
  };
}

const locale = () => (document.documentElement.lang === 'sw' ? 'sw-TZ' : 'en-TZ');
const number = (value) => new Intl.NumberFormat(locale()).format(Math.round(Number(value) || 0));
const currency = (value) => {
  const n = Number(value) || 0;
  return 'TZS ' + (Math.abs(n) >= 1e6 ? (n / 1e6).toFixed(1) + 'M' : number(n));
};
const percent = (value) => `${(Number(value) || 0).toFixed(1)}%`;

function i18n(patch) {
  Object.assign(STR, patch || {});
}

/** Shared chart scaffolding so every chart looks native to the dashboard. */
function base(height) {
  const t = theme();
  return {
    chart: {
      height,
      background: 'transparent',
      fontFamily: FONT,
      foreColor: t.muted,
      parentHeightOffset: 0,
      toolbar: { show: false },
      zoom: { enabled: false },
      animations: {
        enabled: true,
        speed: 380,
        animateGradually: { enabled: true, delay: 60 },
        dynamicAnimation: { enabled: true, speed: 320 },
      },
    },
    theme: { mode: t.mode },
    colors: PALETTE.slice(),
    dataLabels: { enabled: false },
    grid: { borderColor: t.line, strokeDashArray: 4, padding: { left: 4, right: 8, top: 0, bottom: 0 } },
    tooltip: { theme: t.mode, shared: true, intersect: false, style: { fontSize: '12px', fontFamily: FONT } },
    legend: {
      position: 'bottom',
      horizontalAlign: 'center',
      fontFamily: FONT,
      fontSize: '13px',
      labels: { colors: t.ink },
      markers: { width: 10, height: 10, radius: 10 },
      itemMargin: { horizontal: 8, vertical: 2 },
    },
    states: {
      hover: { filter: { type: 'lighten', value: 0.06 } },
      active: { filter: { type: 'none' } },
    },
    noData: { text: STR.noData, align: 'center', verticalAlign: 'middle', style: { color: t.muted, fontSize: '14px', fontFamily: FONT } },
  };
}

/**
 * Axis-based charts (line / area / bar / grouped / stacked / mixed).
 *
 * @param {object} cfg
 * @param {string} cfg.type
 * @param {string[]} cfg.categories
 * @param {Array<{name:string,data:number[],type?:string,yaxis?:number,money?:boolean}>} cfg.series
 */
function axisChart(cfg) {
  const {
    type = 'line',
    categories = [],
    series = [],
    height = 320,
    smooth = true,
    stacked = false,
    horizontal = false,
    area = false,
    zoom = false,
    markers = true,
  } = cfg;

  const t = theme();
  const o = base(height);
  const dual = series.some((s) => s.yaxis === 1);
  const isBar = type === 'bar';

  o.chart.type = type;
  o.chart.stacked = stacked;
  o.chart.zoom = zoom ? { enabled: true, type: 'x', autoScaleYaxis: true } : { enabled: false };
  if (zoom) {
    o.chart.toolbar = {
      show: true,
      tools: { download: false, selection: true, zoom: true, zoomin: true, zoomout: true, pan: true, reset: true },
    };
  }

  o.stroke = { width: isBar ? 0 : 2.4, curve: smooth ? 'smooth' : 'straight', lineCap: 'round' };
  o.fill = area
    ? { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.34, opacityTo: 0.04, stops: [0, 95] } }
    : { type: 'solid', opacity: 1 };

  if (isBar) {
    o.plotOptions = {
      bar: { horizontal, borderRadius: 4, borderRadiusApplication: 'end', columnWidth: '58%', barHeight: '62%' },
    };
  }

  o.markers = isBar || !markers || categories.length > 70
    ? { size: 0 }
    : { size: 3, strokeWidth: 0, hover: { size: 5 } };

  o.xaxis = {
    categories,
    labels: {
      style: { colors: t.muted, fontSize: '11px', fontFamily: FONT },
      rotate: -35,
      rotateAlways: false,
      hideOverlappingLabels: true,
      trim: true,
    },
    axisBorder: { color: t.line },
    axisTicks: { color: t.line },
    tooltip: { enabled: false },
  };

  const axisLabels = {
    style: { colors: t.muted, fontSize: '11px', fontFamily: FONT },
    minWidth: 34,
  };
  o.yaxis = dual
    ? [
        { labels: { ...axisLabels, formatter: number } },
        { opposite: true, labels: { ...axisLabels, formatter: currency, minWidth: 44 } },
      ]
    : { labels: { ...axisLabels, formatter: series[0]?.money ? currency : number } };

  o.tooltip = {
    ...o.tooltip,
    shared: true,
    y: { formatter: (value, opts) => (series[opts?.seriesIndex]?.money ? currency(value) : number(value)) },
  };
  o.legend = { ...o.legend, show: series.length > 1 };
  o.series = series;

  return o;
}

const line = (cfg) => axisChart({ ...cfg, type: 'line' });
const area = (cfg) => axisChart({ ...cfg, type: 'area', area: true });
const bar = (cfg) => axisChart({ ...cfg, type: 'bar' });
const hbar = (cfg) => axisChart({ ...cfg, type: 'bar', horizontal: true });
const grouped = (cfg) => axisChart({ ...cfg, type: 'bar', stacked: false });
const stacked = (cfg) => axisChart({ ...cfg, type: 'bar', stacked: true });

/**
 * Donut / pie distribution.
 *
 * @param {object} cfg
 * @param {string[]} cfg.labels
 * @param {number[]} cfg.values
 * @param {string[]} [cfg.colors]
 */
function donut(cfg) {
  const { labels = [], values = [], height = 280, colors = PALETTE, total = 0, valueFormatter } = cfg;
  const t = theme();
  const o = base(height);

  o.chart.type = 'donut';
  o.labels = labels;
  o.series = values;
  o.colors = colors.slice(0, Math.max(labels.length, 1));
  o.stroke = { width: 2, colors: [t.surface] };
  o.legend = { ...o.legend, position: 'bottom' };
  o.tooltip = { ...o.tooltip, y: { formatter: (v) => (valueFormatter ? valueFormatter(v) : number(v)) } };
  o.plotOptions = {
    pie: {
      expandOnClick: true,
      donut: {
        size: '66%',
        labels: {
          show: true,
          name: { show: false },
          value: {
            show: true,
            fontFamily: FONT,
            fontSize: '22px',
            fontWeight: 800,
            color: t.ink,
            formatter: (v) => number(v),
          },
          total: {
            show: true,
            showAlways: true,
            label: STR.total,
            fontFamily: FONT,
            fontSize: '12px',
            color: t.muted,
            formatter: () => number(total || values.reduce((a, b) => a + (Number(b) || 0), 0)),
          },
        },
      },
    },
  };

  return o;
}

const pie = (cfg) => {
  const o = donut({ ...cfg, total: cfg.total });
  o.plotOptions.pie.donut.size = '0%';
  return o;
};

/**
 * Day × hour activity heatmap.
 *
 * @param {object} cfg
 * @param {string[]} cfg.days
 * @param {number[]} cfg.hours
 * @param {number[][]} cfg.matrix
 */
function heatmap(cfg) {
  const { days = [], hours = [], matrix = [], height = 320 } = cfg;
  const t = theme();
  const o = base(height);

  o.chart.type = 'heatmap';
  o.chart.toolbar = { show: false };
  o.series = days.map((day, i) => ({
    name: day,
    data: hours.map((hour, j) => ({ x: `${String(hour).padStart(2, '0')}:00`, y: (matrix[i] || [])[j] || 0 })),
  }));
  o.colors = [t.brand];
  o.stroke = { width: 1, colors: [t.surface] };
  o.plotOptions = {
    heatmap: {
      radius: 3,
      enableShades: true,
      shadeIntensity: 0.85,
      useFillColorAsStroke: false,
    },
  };
  o.dataLabels = { enabled: false };
  o.legend = { show: false };
  o.xaxis = {
    type: 'category',
    labels: {
      style: { colors: t.muted, fontSize: '10px', fontFamily: FONT },
      formatter: (value) => (parseInt(value, 10) % 3 === 0 ? value : ''),
    },
    axisBorder: { color: t.line },
    axisTicks: { color: t.line },
  };
  o.yaxis = { labels: { style: { colors: t.muted, fontSize: '11px', fontFamily: FONT } } };
  o.tooltip = { ...o.tooltip, shared: false, y: { formatter: (v) => number(v) } };

  return o;
}

/**
 * Process funnel (order lifecycle stages).
 *
 * @param {object} cfg
 * @param {string[]} cfg.stages
 * @param {number[]} cfg.values
 */
function funnel(cfg) {
  const { stages = [], values = [], height = 300, colors = PALETTE } = cfg;
  const t = theme();
  const o = base(height);

  o.chart.type = 'funnel';
  o.series = [{ name: STR.total, data: values }];
  o.colors = colors;
  o.xaxis = {
    categories: stages,
    labels: { style: { colors: t.muted, fontSize: '11px', fontFamily: FONT } },
    axisBorder: { color: t.line },
    axisTicks: { color: t.line },
    tooltip: { enabled: false },
  };
  o.yaxis = { labels: { style: { colors: t.muted, fontSize: '11px', fontFamily: FONT }, formatter: number } };
  o.plotOptions = {
    funnel: { shape: 'trapezoid', lastShape: 'flat' },
    bar: { horizontal: false },
  };
  o.dataLabels = {
    enabled: true,
    formatter: (value) => number(value),
    style: { fontSize: '12px', fontFamily: FONT, fontWeight: 700, colors: ['#1B1B1B'] },
  };
  o.legend = { show: false };
  o.tooltip = { ...o.tooltip, shared: false, y: { formatter: (v) => number(v) } };

  return o;
}

/** Mount a chart, replacing any chart already bound to the same node. */
function mount(selector, options) {
  const el = typeof selector === 'string' ? document.querySelector(selector) : selector;
  if (!el) {
    return null;
  }
  destroy(el);
  try {
    const chart = new ApexCharts(el, options);
    chart.render();
    registry.set(el, chart);
    return chart;
  } catch (error) {
    console.error('[NSAnalytics] failed to render chart', error);
    return null;
  }
}

function destroy(target) {
  const el = typeof target === 'string' ? document.querySelector(target) : target;
  const chart = el ? registry.get(el) : null;
  if (chart) {
    try {
      chart.destroy();
    } catch (error) {
      /* chart already disposed */
    }
    registry.delete(el);
  }
}

function destroyAll() {
  registry.forEach((chart, el) => {
    try {
      chart.destroy();
    } catch (error) {
      /* chart already disposed */
    }
    registry.delete(el);
  });
  registry.clear();
}

/** Trigger a chart's client-side DOM event (used for click-to-filter/drill-down). */
function on(chart, eventName, handler) {
  if (chart && typeof chart.addEventListener === 'function') {
    chart.addEventListener(eventName, handler);
  }
  return chart;
}

/** Download rows as a UTF-8 CSV (BOM for Excel), honouring the caller's column map. */
function exportCsv(filename, columns, rows) {
  const escape = (value) => {
    const s = value === null || value === undefined ? '' : String(value);
    return /[",\n;]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s;
  };
  const head = columns.map((c) => escape(typeof c === 'string' ? c : c.label)).join(',');
  const body = (rows || []).map((row) =>
    columns
      .map((c, i) => {
        const raw = Array.isArray(row) ? row[i] : row[typeof c === 'string' ? c : c.key];
        return escape(typeof c === 'string' ? raw : (c.value ? c.value(raw) : raw));
      })
      .join(',')
  );
  const csv = '\uFEFF' + [head, ...body].join('\r\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = filename || 'export.csv';
  document.body.appendChild(link);
  link.click();
  link.remove();
  setTimeout(() => URL.revokeObjectURL(url), 1500);
}

const NS = {
  ready: true,
  palette: PALETTE,
  theme,
  fmt: { number, currency, percent },
  i18n,
  mount,
  destroy,
  destroyAll,
  on,
  line,
  area,
  bar,
  hbar,
  grouped,
  stacked,
  donut,
  pie,
  heatmap,
  funnel,
  exportCsv,
};

window.NSAnalytics = NS;
window.dispatchEvent(new CustomEvent('ns:analytics-ready'));
