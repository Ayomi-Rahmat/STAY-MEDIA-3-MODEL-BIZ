import { StrictMode } from "react";
import { createRoot } from "react-dom/client";
import "./index.css";
import App from "./App.jsx";
import { SITE } from "./data/site";
import { contentApi, IS_MOCK } from "./services/api";

// Business details (name, phone, hours, deposit %...) are edited by the admin under "Site info".
// Test mode: apply them before the first screen is drawn. Real mode: ask the server first, but never block the site for long.
async function applySiteInfo() {
  try {
    const items = IS_MOCK ? contentApi.readNow("siteInfo") : (await Promise.race([contentApi.get("siteInfo"), new Promise((_, no) => setTimeout(no, 2500))])).items;
    const { id: _id, ...info } = items?.[0] ?? {};
    Object.assign(SITE, info);
  } catch {
    // keep the built-in defaults from data/site.js
  }
}

applySiteInfo().finally(() => {
  createRoot(document.getElementById("root")).render(
    <StrictMode>
      <App />
    </StrictMode>,
  );
});
