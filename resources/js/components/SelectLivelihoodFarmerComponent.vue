<template>
  <div>
    <v-select
      :options="livelihood"
      label="label"
      v-model="selected"
      placeholder="Pilih mata pencarian"
      :reduce="(livelihood) => livelihood.value"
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
  name: "SelectLivelihoodComponent",

  data() {
    return {
      livelihood: [
        {
          label: "Petani",
          value: "petani",
        },
        {
          label: "PNS",
          value: "pns",
        },
        {
          label: "Pedagang",
          value: "pedagang",
        },
        {
          label: "Serabutan",
          value: "serabutan",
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
