<template>
  <div>
    <v-select
      :options="ageLevel"
      label="label"
      v-model="selected"
      placeholder="Pilih tingkatan usia"
      :reduce="(agelevel) => agelevel.value"
      :value="selected"
      class="form-control"
    ></v-select>

    <input type="hidden" :name="name" v-model="selected" />
  </div>
</template>

<script>
import vSelect from "vue-select";
import axios from "../lib/axios.js";

export default {
  name: "SelectAgeLevelComponent",

  data() {
    return {
      ageLevel: [
        {
          label: "Usia muda / belum produktif",
          value: "Usia muda / belum produktif",
        },
        {
          label: "Usia dewasa / usia produktif / usia kerja",
          value: "Usia dewasa / usia produktif / usia kerja",
        },
        {
          label: "Usia tua / tidak produktif",
          value: "Usia tua / tidak produktif",
        },
      ],
      selected: null,
    };
  },

  methods: {},

  props: {
    name: {
      type: String,
      required: true,
      default: "name",
    },

    old: {
      type: String,
      default: "",
    },
  },

  components: {
    vSelect,
  },

  mounted() {
    if (this.old.length !== 0) {
      this.selected = this.old;
    }
  },
};
</script>

<style>
@import "vue-select/dist/vue-select.css";
</style>
