<template>
  <div>
    <v-select
      :options="grantAids"
      label="name"
      @search="fetchGrantAid"
      @search:focus="setOptionsOnFocus"
      v-model="selected"
      placeholder="Silahkan ketik nama"
      :reduce="(grantAid) => grantAid.id"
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
  name: "SelectGrantAidComponent",

  data() {
    return {
      grantAids: [],
      selected: null,
    };
  },

  methods: {
    fetchGrantAid(search, loading) {
      if (search.length >= 1) {
        loading(true);

        axios
          .get(`/grant-aids?filter[name]=${search}`)
          .then((response) => {
            this.grantAids = response.data.data
            loading(false);
          })
          .catch((error) => {
            loading(false);
          });
      }
    },

    setDefaultGrantAid() {
      if (this.old.length !== 0) {
        axios
          .get(`/grant-aids?filter[id]=${this.old}`)
          .then((response) => {
            this.grantAids = response.data.data
            this.selected = this.grantAids[0].id;
          })
          .catch((error) => {});
      }
    },

    setOptionsOnFocus() {
      axios
        .get("/grant-aids?limit=5")
        .then((response) => {
          this.grantAids = response.data.data
        })
        .catch((error) => {});
    },
  },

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
    this.setDefaultGrantAid();
  },
};
</script>

<style>
@import "vue-select/dist/vue-select.css";
</style>
