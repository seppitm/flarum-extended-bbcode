import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import TextEditor from 'flarum/common/components/TextEditor';
import TextEditorButton from 'flarum/common/components/TextEditorButton';
import codes, { extensionId, labelKey, settingKey } from '../common/catalog';
import { insertBBCode, localizeAlertTitle, shouldShowButton } from '../common/toolbar.mjs';

app.initializers.add(extensionId, () => {
  const translate = (key) => app.translator.trans(key, {}, true);
  const formatter = globalThis.s9e?.TextFormatter;
  if (formatter?.setParameter) {
    for (const tag of ['bnotice', 'bwarning', 'bsuccess', 'berror']) {
      formatter.setParameter(`extendedBBCode_${tag}`, translate(labelKey(tag)));
    }
    formatter.setParameter('extendedBBCode_spoilerClosed', translate('flarumite.spoilers-and-accordions.forum.post.spoiler.closed'));
    formatter.setParameter('extendedBBCode_spoilerOpen', translate('flarumite.spoilers-and-accordions.forum.post.spoiler.open'));
  }

  extend(TextEditor.prototype, 'toolbarItems', function (items) {
    const editorType = this.tiptapEditor || items.has('richText') ? 'rich' : items.has('markdown') ? 'markdown' : 'basic';

    for (const code of codes) {
      const key = `${extensionId}-${code.tag}`;
      const value = app.forum.attribute(settingKey(code.tag));

      if (items.has(key) || !shouldShowButton(code, value, editorType)) continue;

      const label = `${app.translator.trans(labelKey(code.tag))} [${code.tag}]`;

      items.add(
        key,
        TextEditorButton.component({
          icon: code.icon,
          title: label,
          'aria-label': label,
          className: 'Button Button--icon Button--link ExtendedBBCode-button',
          type: 'button',
          onmousedown: (event) => event.preventDefault(),
          onclick: () => insertBBCode(this.attrs.composer.editor, localizeAlertTitle(code, (tag) => translate(labelKey(tag)))),
        }),
        -20
      );
    }
  });
});
