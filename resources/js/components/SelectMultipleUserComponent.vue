<template>
    <div>
        <v-select
            :options="users"
            multiple
            label="nameAndNip"
            @search="fetchUsers"
            @search:focus="setOptionsOnFocus"
            v-model="selected"
            placeholder="Silahkan ketik nama"
            :reduce="user => user.id"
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
    name: 'SelectMultipleUserComponent',

    data() {
        return {
            users: [],
            selected: null
        }
    },

    methods: {
        fetchUsers (search, loading) {
            if (search.length >= 1) {
                loading(true);

                axios.get(`/users?filter[name]=${search}`)
                    .then((response) => {

                        var newUsers = response.data.data.map((user) => {
                            user.nameAndNip = user.name + ' | NIP: ' + user.nip;
                            return user;
                        });

                        // Check newUsers array of object throught the this.users array of object
                        // if the object in the newUsers array exists in the this.users array
                        // do not include the object inside newUsers array.
                        this.users = this.users.concat(newUsers.filter((newUser) => !this.users.some(user => user.id == newUser.id)));

                        loading(false);
                    })
                    .catch((error) => {
                        loading(false);
                    });
            }
        },

        setSelectedUser () {
            if (this.old.length !== 0) {
                axios.get(`/users?filter[id]=${this.old}`)
                    .then((response) => {
                        this.users = response.data.data.map((user) => {
                            user.nameAndNip = user.name + ' | NIP: ' + user.nip;
                            return user;
                        });

                        this.selected = this.users.map((user) => user.id)
                    })
                    .catch((error) => {

                    });
            }
        },

        setOptionsOnFocus () {
            axios.get('/users?limit=5')
                .then((response) => {
                    this.users = response.data.data.map((user) => {
                        user.nameAndNip = user.name + ' | NIP: ' + user.nip;
                        return user;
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
        this.setSelectedUser();
    }
}
</script>

<style>
@import "vue-select/dist/vue-select.css";
</style>
