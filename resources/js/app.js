/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import "./bootstrap";
import { createApp } from "vue";

/**
 * Next, we will create a fresh Vue application instance. You may then begin
 * registering components with the application instance so they are ready
 * to use in your application's views. An example is included for you.
 */

const app = createApp({});

import ExampleComponent from "./components/ExampleComponent.vue";
app.component("example-component", ExampleComponent);

import SelectFarmerComponent from "./components/SelectFarmerComponent.vue";
app.component("select-farmer-component", SelectFarmerComponent);

import SelectGrantAidComponent from "./components/SelectGrantAidComponent.vue";
app.component("select-grant-aid-component", SelectGrantAidComponent);

import SelectFarmerGroupComponent from "./components/SelectFarmerGroupComponent.vue";
app.component("select-farmer-group-component", SelectFarmerGroupComponent);

import SelectEducationLevelComponent from "./components/SelectEducationLevelComponent.vue";
app.component(
    "select-education-level-component",
    SelectEducationLevelComponent
);

import SelectAgeLevelComponent from "./components/SelectAgeLevelComponent.vue";
app.component("select-age-level-component", SelectAgeLevelComponent);

import SelectLivelihoodComponent from "./components/SelectLivelihoodFarmerComponent.vue";
app.component("select-livelihood-component", SelectLivelihoodComponent);

import QuillInputForm from "./components/QuillInputForm.vue";
app.component("quill-input-form", QuillInputForm);

import SelectMultipleUserComponent from "./components/SelectMultipleUserComponent.vue";
app.component("select-multiple-user-component", SelectMultipleUserComponent);

import ExpenseFormModal from "./components/ExpenseFormModal.vue";
app.component("expense-form-modal", ExpenseFormModal);

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// Object.entries(import.meta.glob('./**/*.vue', { eager: true })).forEach(([path, definition]) => {
//     app.component(path.split('/').pop().replace(/\.\w+$/, ''), definition.default);
// });

/**
 * Finally, we will attach the application instance to a HTML element with
 * an "id" attribute of "app". This element is included with the "auth"
 * scaffolding. Otherwise, you will need to add an element yourself.
 */

app.mount("#app");
