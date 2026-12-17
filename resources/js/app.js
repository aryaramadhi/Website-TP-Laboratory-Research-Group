import { initNavbar } from './components/navbar';
import { initModal, initAuthSession } from './components/modal';
import { initDropdown } from './components/dropdown';
import { initAccordion } from './components/accordion';
import { initSlider } from './components/slider';
import { initSiteSettings } from './components/site-settings';
import './components/admin-preview';
import { initResearchPage } from './pages/research';
import { initPublicationPage } from './pages/publication';
import { initNewsPage } from './pages/news';
import { initAchievementPage } from './pages/achievement';
import { initHomePage } from './pages/home';

initNavbar();
initModal();
initDropdown();
initAccordion();
initSlider();
initSiteSettings();
initAuthSession();
initResearchPage();
initPublicationPage();
initNewsPage();
initAchievementPage();
initHomePage();

