<template>
    <div>
        <v-select
            :options="farmers"
            label="nameAndNik"
            @search="fetchFarmer"
            @search:focus="setOptionsOnFocus"
            v-model="selected"
            placeholder="Silahkan ketik nama"
            :reduce="farmer => farmer.id"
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
    name: 'SelectFarmerComponent',

    data() {
        return {
            farmers: [],
            selected: null
        }
    },

    methods: {
        fetchFarmer (search, loading) {
            if (search.length >= 1) {
                loading(true);

                axios.get(`/farmers/select?filter[name]=${search}`)
                    .then((response) => {
                        this.farmers = response.data.data.map((farmer) => {
                            farmer.nameAndNik = farmer.name + ' | NIK: ' + farmer.nik;
                            return farmer;
                        });

                        loading(false);
                    })
                    .catch((error) => {
                        loading(false);
                    });
            }
        },

        setDefaultFarmer () {
            if (this.old.length !== 0) {
                axios.get(`/farmers/select?filter[id]=${this.old}`)
                    .then((response) => {
                        this.farmers = response.data.data.map((farmer) => {
                            farmer.nameAndNik = farmer.name + ' | NIK: ' + farmer.nik;
                            return farmer;
                        });

                        this.selected = this.farmers[0].id;
                    })
                    .catch((error) => {

                    });
            }
        },

        setOptionsOnFocus () {
            axios.get('/farmers/select?limit=5')
                .then((response) => {
                    this.farmers = response.data.data.map((farmer) => {
                        farmer.nameAndNik = farmer.name + ' | NIK: ' + farmer.nik;
                        return farmer;
                    });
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
