import {test, HYVA_THEME} from './lib/empty-page';
import {defineEmptyPageTests} from './lib/empty-page-tests';

test.describe('Empty page (Hyva)', function () {
    defineEmptyPageTests(HYVA_THEME);
});
