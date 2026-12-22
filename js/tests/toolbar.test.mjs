import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import { insertBBCode, localizeAlertTitle, shouldShowButton } from '../src/common/toolbar.mjs';

const codes = JSON.parse(readFileSync(new URL('../../resources/bbcodes.json', import.meta.url), 'utf8'));
const byTag = (tag) => codes.find((code) => code.tag === tag);

function editorWith(value, start, end) {
  return {
    value,
    selection: [start, end],
    getSelectionRange() { return this.selection; },
    insertBetween(from, to, text, escape) {
      assert.equal(escape, true);
      this.value = this.value.slice(0, from) + text + this.value.slice(to);
    },
    moveCursorTo(position) { this.selection = [position, position]; },
  };
}

test('all catalog tags are unique and have independent defaults', () => {
  assert.equal(new Set(codes.map((code) => code.tag)).size, codes.length);
  for (const code of codes) assert.equal(typeof code.default, 'boolean');
});

test('overlapping editor actions are disabled by default and cannot duplicate native buttons', () => {
  for (const code of codes) {
    if (code.nativeMarkdown) {
      assert.equal(code.default, false);
      assert.equal(shouldShowButton(code, true, 'markdown'), false);
    }
    if (code.nativeRich) {
      assert.equal(code.default, false);
      assert.equal(shouldShowButton(code, true, 'rich'), false);
    }
  }
  assert.equal(shouldShowButton(byTag('b'), true, 'basic'), true);
  assert.equal(shouldShowButton(byTag('right'), undefined, 'rich'), true);
  assert.equal(shouldShowButton(byTag('right'), false, 'rich'), false);
  assert.equal(shouldShowButton(byTag('right'), '0', 'markdown'), false);
  assert.equal(shouldShowButton(byTag('dnotice'), '1', 'rich'), true);
});

test('only one default button exists for each semantic alert style', () => {
  assert.deepEqual(codes.filter((code) => code.group === 'alerts' && code.default).map((code) => code.tag), [
    'abasic', 'bnotice', 'bwarning', 'bsuccess', 'berror',
  ]);
  assert.equal(codes.filter((code) => code.group === 'legacy' && code.default).length, 0);
});

test('selection is wrapped without replacing its content', () => {
  const editor = editorWith('before word after', 7, 11);
  insertBBCode(editor, byTag('right'));
  assert.equal(editor.value, 'before [right]word[/right] after');
  assert.deepEqual(editor.selection, [18, 18]);
});

test('empty selection places the cursor between the tags', () => {
  const editor = editorWith('abc', 1, 1);
  insertBBCode(editor, byTag('spoiler'));
  assert.equal(editor.value, 'a[spoiler][/spoiler]bc');
  assert.deepEqual(editor.selection, [10, 10]);
});

test('single tags do not remove a selected passage', () => {
  const editor = editorWith('keep this', 0, 9);
  insertBBCode(editor, byTag('hr'));
  assert.equal(editor.value, '[hr]keep this');
});

test('new custom alert titles use the current language without changing the catalog', () => {
  const translate = (tag) => ({ bwarning: 'Warnung', bnotice: 'Hinweis' })[tag];
  assert.equal(localizeAlertTitle(byTag('dwarning'), translate).prefix, byTag('dwarning').prefix.replace('Warning', 'Warnung'));
  assert.equal(localizeAlertTitle(byTag('cnotice'), translate).prefix, byTag('cnotice').prefix.replace('Notice', 'Hinweis'));
  assert.equal(localizeAlertTitle(byTag('bwarning'), translate), byTag('bwarning'));
  assert.ok(byTag('dwarning').prefix.includes('Warning'));
});
