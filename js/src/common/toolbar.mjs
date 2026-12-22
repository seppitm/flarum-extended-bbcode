/** Only this function controls button visibility. The formatter has its own lifecycle. */
export function shouldShowButton(code, value, editorType) {
  const enabled = value === undefined || value === null ? code.default : value === true || value === 1 || value === '1';

  if (!enabled) return false;
  if (editorType === 'markdown' && code.nativeMarkdown) return false;
  if (editorType === 'rich' && code.nativeRich) return false;

  return true;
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
