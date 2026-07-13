// Tweaks — Robert Stepa (Accueil)
// Petit panneau de réglages : accent marine, liseré drapeaux, style des citations.

const TWEAK_DEFAULTS = /*EDITMODE-BEGIN*/{
  "accent": "#14305C",
  "ribbon": true,
  "quoteStyle": "serif"
}/*EDITMODE-END*/;

const ACCENT_MAP = {
  "#14305C": { deep: "#0C2247", soft: "#EAF0F8" },
  "#1B3E7A": { deep: "#122C5A", soft: "#EBF1FA" },
  "#0F3D5C": { deep: "#0A2C44", soft: "#E9F1F6" }
};

function TweaksApp() {
  const [t, setTweak] = useTweaks(TWEAK_DEFAULTS);

  React.useEffect(() => {
    const root = document.documentElement;
    const m = ACCENT_MAP[t.accent] || ACCENT_MAP["#14305C"];
    root.style.setProperty("--navy", t.accent);
    root.style.setProperty("--navy-deep", m.deep);
    root.style.setProperty("--navy-soft", m.soft);
    document.body.classList.toggle("no-ribbon", !t.ribbon);
    document.body.classList.toggle("quote-sans", t.quoteStyle === "sans");
  }, [t]);

  return (
    <TweaksPanel>
      <TweakSection label="Couleurs" />
      <TweakColor
        label="Bleu marine"
        value={t.accent}
        options={["#14305C", "#1B3E7A", "#0F3D5C"]}
        onChange={(v) => setTweak("accent", v)}
      />
      <TweakToggle
        label="Liseré drapeaux FR/PL"
        value={t.ribbon}
        onChange={(v) => setTweak("ribbon", v)}
      />
      <TweakSection label="Typographie" />
      <TweakRadio
        label="Citations"
        value={t.quoteStyle}
        options={["serif", "sans"]}
        onChange={(v) => setTweak("quoteStyle", v)}
      />
    </TweaksPanel>
  );
}

ReactDOM.createRoot(document.getElementById("tweaks-root")).render(<TweaksApp />);
