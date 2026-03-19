<?php
$this->title = 'CRM Translators';
?>
<div id="app" class="container">
    <div class="jumbotron text-center bg-transparent">
        <h1 class="display-4">Переводчики</h1>
        <p class="lead" v-if="loading">Загрузка данных...</p>
        <div v-else class="alert" :class="translators.length > 0 ? 'alert-success' : 'alert-warning'">
            {{ message }}
        </div>
    </div>

    <div class="body-content" v-if="!loading">
        <table class="table table-striped" v-if="translators.length > 0">
            <thead>
                <tr>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Тип графика</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="t in translators" :key="t.id">
                    <td>{{ t.fio }}</td>
                    <td>{{ t.email }}</td>
                    <td>
                        <span v-if="t.schedule_type == 1" class="badge bg-primary">Будни</span>
                        <span v-else class="badge bg-warning text-dark">Выходные</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
new Vue({
    el: '#app',
    data: {
        message: '',
        translators: [],
        loading: true
    },
    mounted() {
        axios.get('/index.php?r=api/status')
            .then(response => {
                this.message = response.data.message;
                this.translators = response.data.translators;
                this.loading = false;
            })
            .catch(error => {
                this.message = 'Ошибка API';
                this.loading = false;
            });
    }
});
</script>
