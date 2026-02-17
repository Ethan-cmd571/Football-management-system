const pitch = document.getElementById("pitch");
const formationSelect = document.getElementById("formation");
const playerSearch = document.getElementById("playerSearch");
const playerList = document.getElementById("playerList");

const slotState = {}; // { slotCode: playerId }

function layoutFormation(formation) {
  // basic absolute positions for 4-3-3 on desktop
  // (You can expand this per formation)
  const positions = {
    "4-3-3": {
      GK:  { left: 45, top: 85 },
      LB:  { left: 20, top: 65 },
      CB1: { left: 38, top: 70 },
      CB2: { left: 52, top: 70 },
      RB:  { left: 70, top: 65 },
      DM:  { left: 45, top: 52 },
      CM1: { left: 35, top: 40 },
      CM2: { left: 55, top: 40 },
      LW:  { left: 25, top: 22 },
      ST:  { left: 45, top: 18 },
      RW:  { left: 65, top: 22 },
    },
    "4-2-3-1": {
      GK:  { left: 45, top: 85 },
      LB:  { left: 20, top: 65 },
      CB1: { left: 38, top: 70 },
      CB2: { left: 52, top: 70 },
      RB:  { left: 70, top: 65 },
      DM:  { left: 40, top: 50 },
      CM1: { left: 50, top: 50 }, // second pivot
      CM2: { left: 45, top: 35 }, // CAM slot reused (kept slot names simple)
      LW:  { left: 25, top: 28 },
      ST:  { left: 45, top: 15 },
      RW:  { left: 65, top: 28 },
    },
    "4-4-2": {
      GK:  { left: 45, top: 85 },
      LB:  { left: 20, top: 65 },
      CB1: { left: 38, top: 70 },
      CB2: { left: 52, top: 70 },
      RB:  { left: 70, top: 65 },
      DM:  { left: 35, top: 45 },
      CM1: { left: 55, top: 45 },
      CM2: { left: 25, top: 28 }, // LM
      LW:  { left: 65, top: 28 }, // RM
      ST:  { left: 40, top: 15 },
      RW:  { left: 52, top: 15 }, // second striker
    },
    "3-5-2": {
      GK:  { left: 45, top: 85 },
      LB:  { left: 30, top: 70 }, // used as LCB
      CB1: { left: 45, top: 72 },
      CB2: { left: 60, top: 70 }, // used as RCB
      RB:  { left: 20, top: 45 }, // LWB
      DM:  { left: 70, top: 45 }, // RWB
      CM1: { left: 45, top: 52 },
      CM2: { left: 35, top: 38 },
      LW:  { left: 55, top: 38 },
      ST:  { left: 40, top: 18 },
      RW:  { left: 52, top: 18 },
    },
  };

  const map = positions[formation] || positions["4-3-3"];
  document.querySelectorAll(".slot").forEach(slot => {
    const code = slot.dataset.slot;
    const pos = map[code] || { left: 45, top: 50 };
    slot.style.left = pos.left + "%";
    slot.style.top = pos.top + "%";
  });
}

function showToast(msg, type="success") {
  const area = document.getElementById("toastArea");
  if (!area) return;
  const el = document.createElement("div");
  el.className = `alert alert-${type} py-2 my-2`;
  el.textContent = msg;
  area.prepend(el);
  setTimeout(() => el.remove(), 2500);
}

// Drag start from player list
document.querySelectorAll(".player-item").forEach(item => {
  item.addEventListener("dragstart", (e) => {
    e.dataTransfer.setData("text/playerId", item.dataset.playerId);
    e.dataTransfer.setData("text/playerName", item.dataset.playerName);
  });
});

// Allow drop on slots
document.querySelectorAll(".slot").forEach(slot => {
  slot.addEventListener("dragover", (e) => e.preventDefault());
  slot.addEventListener("drop", (e) => {
    e.preventDefault();
    const playerId = e.dataTransfer.getData("text/playerId");
    const playerName = e.dataTransfer.getData("text/playerName");
    if (!playerId) return;

    const code = slot.dataset.slot;
    slotState[code] = Number(playerId);

    slot.querySelector(".slot-player").textContent = playerName;
    slot.classList.add("filled");
  });

  // allow dragging out from a filled slot
  slot.setAttribute("draggable", "true");
  slot.addEventListener("dragstart", (e) => {
    const code = slot.dataset.slot;
    const current = slotState[code];
    if (!current) { e.preventDefault(); return; }
    e.dataTransfer.setData("text/slotCode", code);
    e.dataTransfer.setData("text/fromSlot", "1");
  });
});

// Drop back onto list to clear slot
playerList.addEventListener("dragover", (e) => e.preventDefault());
playerList.addEventListener("drop", (e) => {
  e.preventDefault();
  const fromSlot = e.dataTransfer.getData("text/fromSlot");
  if (!fromSlot) return;
  const slotCode = e.dataTransfer.getData("text/slotCode");
  if (!slotCode) return;

  slotState[slotCode] = null;
  const slotEl = document.querySelector(`.slot[data-slot="${slotCode}"]`);
  if (slotEl) {
    slotEl.querySelector(".slot-player").textContent = "Drop player";
    slotEl.classList.remove("filled");
  }
});

// Formation change
formationSelect.addEventListener("change", () => layoutFormation(formationSelect.value));
layoutFormation(formationSelect.value);

// Search filter
playerSearch.addEventListener("input", () => {
  const q = playerSearch.value.trim().toLowerCase();
  document.querySelectorAll(".player-item").forEach(item => {
    const name = item.dataset.playerName.toLowerCase();
    item.style.display = name.includes(q) ? "" : "none";
  });
});

// Save lineup
document.getElementById("saveLineupBtn").addEventListener("click", async () => {
  try {
    const payload = {
      action: "saveLineup",
      team: window.APP.team,
      name: document.getElementById("lineupName").value || "Lineup",
      formation: formationSelect.value,
      slots: slotState,
    };

    const res = await fetch(`${window.APP.baseUrl}/pages/api.php`, {
      method: "POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!data.ok) throw new Error(data.error || "Save failed");

    showToast(`Saved lineup #${data.lineupId}`);
  } catch (err) {
    showToast(err.message, "danger");
  }
});
