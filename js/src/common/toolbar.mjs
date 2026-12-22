/** Only this function controls button visibility. The formatter has its own lifecycle. */
export function shouldShowButton(code, value, editorType) {
  const enabled = value === undefined || value === null ? code.default : value === true || value === 1 || value === '1';

  if (!enabled) return false;
  if (editorType === 'markdown' && code.nativeMarkdown) return false;
  if (editorType === 'rich' && code.nativeRich) return false;

  return true;
}

/** Localize the prefilled title of custom-color alerts when inserting a new tag. */
export function localizeAlertTitle(code, translate) {
  const match = code.tag.match(/^[cd](notice|warning|success|error)$/);
  if (!match) return code;

  const kind = match[1];
  const original = kind[0].toUpperCase() + kind.slice(1);
  const title = translate(`b${kind}`).replace(/[",\r\n]/g, ' ');
  return { ...code, prefix: code.prefix.replace(original, () => title) };
}

/** Use the public editor driver API, which FoF Rich Text implements as well. */
export function insertBBCode(editor, code) {
  if (!editor) return;

  const [start, end] = editor.getSelectionRange();
  if (start === end) {
    editor.insertBetween(start, end, code.prefix + code.suffix, true);
    editor.moveCursorTo(start + code.prefix.length);
    return;
  }

  // Insert the closing tag first to preserve the selected range and its rich-text formatting.
  if (code.suffix) editor.insertBetween(end, end, code.suffix, true);
  editor.insertBetween(start, start, code.prefix, true);
  editor.moveCursorTo(code.suffix ? end + code.prefix.length : start + code.prefix.length);
}
