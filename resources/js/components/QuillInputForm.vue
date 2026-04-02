<template>
    <div>
        <quill-editor
            ref="editor"
            theme="snow"
            @textChange="textChange($event)"
            :readOnly="readOnly"
            :options="options"
        />
        <textarea :name="name" hidden v-model="content"></textarea>
    </div>
</template>

<script>
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css'

export default {
    name: 'QuillInputForm',

    data() {
        return {
            content: '',
            options: {
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        ['link'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'list': 'check' }],

                        [{ 'size': ['small', false, 'large', 'huge'] }],
                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                        [{ 'font': [] }],
                        [{ 'align': [] }],

                        ['clean']
                    ]
                }
            }
        }
    },

    methods: {
        textChange ({delta, oldContents, source}) {
            this.content = this.$refs.editor.getHTML();
        }
    },

    props: {
        name: {
            type: String,
            default: 'text'
        },

        oldInput: {
            type: String
        },

        readOnly: {
            type: Boolean,
            Default: false
        }
    },

    mounted() {
        if (this.oldInput.length > 0) {
            this.$refs.editor.setHTML(this.oldInput);
        }
    },

    components: {
        QuillEditor,
    }
}
</script>
