import codes from '../../../resources/bbcodes.json';

export const extensionId = 'seppitm-extended-bbcode';
export const settingKey = (tag) => `${extensionId}.button.${tag}`;
export const labelKey = (tag) => `${extensionId}.lib.codes.${tag}`;
export default codes;
