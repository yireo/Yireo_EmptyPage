import {test, LUMA_THEME} from './lib/empty-page';
import {defineEmptyPageTests} from './lib/empty-page-tests';

test.describe('Empty page (Luma)', function () {
    defineEmptyPageTests(LUMA_THEME);
});
