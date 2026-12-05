/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

// Picking an own color selects "Own color"
document.addEventListener('input', (event) => {
  if (event.target.id === 'briefing-color') {
    const radio = document.getElementById('briefing-color-custom')
    if (radio)
      radio.checked = true
  }
})
