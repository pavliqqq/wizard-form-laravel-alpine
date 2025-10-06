import "./bootstrap.js";
import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';

window.Alpine = Alpine;

Alpine.plugin(persist);
Alpine.start();

import './stores/adminStore.js'
import './stores/errorStore.js'
import './components/Map/map.js'
import './components/Admin/adminLogin.js'
import './components/Admin/logoutButton.js'
import './components/UI/Form/countryPhoneInput.js'
import './components/UI/Form/baseError.js'
import './components/UI/Form/baseInput.js';
import './components/UI/Form/baseTextArea.js';
import './components/UI/Form/baseFileInput.js';
import './components/Form/memberForm.js';
import './components/Form/Pages/firstStep.js';
import './components/Form/Pages/secondStep.js';
import './components/Form/Pages/thirdStep.js';
import './components/AllMembers/membersTable.js';
import './components/UI/Form/baseTableRowEdit.js';
