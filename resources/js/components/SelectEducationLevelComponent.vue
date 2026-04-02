<template>
  <div>
    <v-select
      :options="educationLevel"
      label="label"
      v-model="selected"
      placeholder="Pilih tingkatan pendidikan"
      :reduce="(educationLevel) => educationLevel.value"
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
  name: "SelectEducationLevelComponent",

  data() {
    return {
      educationLevel: [
        {
          label: "SD dan sederajat",
          value: "SD dan sederajat",
        },
        {
          label: "SMP dan sederajat",
          value: "SMP dan sederajat",
        },
        {
          label: "SMA dan sederajat",
          value: "SMA dan sederajat",
        },
        {
          label: "S1 dan sederajat",
          value: "S1 dan sederajat",
        },
        {
          label: "S2 keatas",
          value: "S2 keatas",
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
