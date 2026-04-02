<template>
    <div>
        <v-select
            :options="farmersgroup"
            label="name"
            @search="fetchFarmerGroup"
            @search:focus="setOptionsOnFocus"
            v-model="selected"
            placeholder="Pilih berdasarkan kelompok tani"
            :reduce="farmer_group => farmer_group.id"
            :value="selected"
            class="form-control"
        ></v-select>

        <input type="hidden" :name="name" v-model="selected">
    </div>
</template>

<script>
import vSelect from 'vue-select'
import axios from '../lib/axios.js'

export default {
    name: 'SelectFarmerGroupComponent',

    data() {
        return {
            farmersgroup: [],
            selected: null
        }
    },

    methods: {
        fetchFarmerGroup (search, loading) {
            if (search.length >= 1) {
                loading(true);

                axios.get(`/farmer-groups?filter[name]=${search}`)
                    .then((response) => {
                        this.farmersgroup = response.data.data

                        loading(false);
                    })
                    .catch((error) => {
                        loading(false);
                    });
            }
        },

        setDefaultFarmer () {
            if (this.old.length !== 0) {
                axios.get(`/farmer-groups?filter[id]=${this.old}`)
                    .then((response) => {
                        this.farmersgroup = response.data.data

                        this.selected = this.farmersgroup[0].id;
                    })
                    .catch((error) => {

                    });
            }
        },

        setOptionsOnFocus () {
            axios.get('/farmer-groups?limit=5')
                .then((response) => {
                    this.farmersgroup = response.data.data
                })
                .catch((error) => {
                });
        }
    },

    props: {
        name: {
            type: String,
            required: true,
            default: 'name'
        },

        old: {
            type: String,
            default: ''
        }
    },

    components: {
        vSelect,
    },

    mounted() {
        this.setDefaultFarmer();
    }
}
</script>

<style>
@import "vue-select/dist/vue-select.css";
</style>
