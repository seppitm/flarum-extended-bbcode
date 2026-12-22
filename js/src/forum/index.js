import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import TextEditor from 'flarum/common/components/TextEditor';
import TextEditorButton from 'flarum/common/components/TextEditorButton';
import codes, { extensionId, labelKey, settingKey } from '../common/catalog';
import { insertBBCode, shouldShowButton } from '../common/toolbar.mjs';

app.initializers.add(extensionId, () => {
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
          onclick: () => insertBBCode(this.attrs.composer.editor, code),
        }),
        -20
      );
    }
  });
});
