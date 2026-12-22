import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';
import codes, { extensionId, labelKey, settingKey } from '../common/catalog';

const admin = new Extend.Admin();

for (const [group, icon, priority] of [
  ['formatting', 'fas fa-align-left', 40],
  ['alerts', 'fas fa-exclamation-circle', 30],
  ['legacy', 'fas fa-sliders-h', 20],
  ['native', 'fas fa-font', 10],
]) {
  admin.section(() => ({
    id: group,
    icon,
    label: app.translator.trans(`${extensionId}.admin.sections.${group}.label`),
    description: app.translator.trans(`${extensionId}.admin.sections.${group}.description`),
  }), priority);
}

for (const code of codes) {
  admin.setting(() => ({
    setting: settingKey(code.tag),
    section: code.group,
    type: 'boolean',
    label: `${app.translator.trans(labelKey(code.tag))} [${code.tag}]`,
  }));
}

export default [admin];
