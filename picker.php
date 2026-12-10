<?php
function render_picker_js($map, $shelterId = "shelter_id", $itemId = "item_id") {
    echo '<script>
const INV = ' . json_encode($map) . ';
function fillItems() {
    const sh = document.getElementById("' . $shelterId . '"), it = document.getElementById("' . $itemId . '");
    const keep = it.dataset.selected || "";
    it.innerHTML = "<option value=\"\">Select an item</option>";
    (INV[sh.value] || []).forEach(function (i) {
        const o = document.createElement("option");
        o.value = i.id; o.textContent = i.name + " (" + i.count + " in stock)";
        if (String(i.id) === keep) o.selected = true;
        it.appendChild(o);
    });
}
document.getElementById("' . $shelterId . '").addEventListener("change", function () { document.getElementById("' . $itemId . '").dataset.selected = ""; fillItems(); });
fillItems();
</script>';
}
?>
