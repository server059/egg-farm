<template>
  <div>
    <production-input-inner />
  </div>
</template>

<script>
import axios from 'axios'
export default {
  name: 'ProductionInput',
  components: {
    'production-input-inner': {
      data(){ return { date: new Date().toISOString().slice(0,10), barns:[], barnId:'', lines:[], lineId:'', eggs:0, message:'' } },
      mounted(){ axios.get('/api/barns').then(r=> this.barns = r.data).catch(()=>{}); },
      methods:{
        fetchLines(){ if(!this.barnId){ this.lines = []; return; } axios.get('/api/lines?barn_id='+this.barnId).then(r=> this.lines = r.data); },
        submit(){ axios.post('/api/productions', { date: this.date, line_id: this.lineId, eggs_collected: this.eggs })
          .then(()=> this.message = 'Berhasil disimpan').catch(e=> this.message = 'Gagal: '+(e.response?.data?.message||e.message)); }
      },
      template: `\n                <div>\n                  <h3>Input Produksi (SPA)</h3>\n                  <div>\n                    <input type="date" v-model="date" />\n                    <select v-model="barnId" @change="fetchLines">\n                      <option value="">-- pilih baris --</option>\n                      <option v-for="b in barns" :key="b.id" :value="b.id">{{'{{'}} b.name {{'}}'}}</option>\n                    </select>\n                    <select v-model="lineId">\n                      <option value="">-- pilih line --</option>\n                      <option v-for="l in lines" :key="l.id" :value="l.id">{{'{{'}} l.name {{'}}'}}</option>\n                    </select>\n                    <input type="number" v-model.number="eggs" min="0" />\n                    <button @click="submit">Simpan</button>\n                  </div>\n                  <div v-if="message">{{'{{'}} message {{'}}'}}</div>\n                </div>\n              `
    }
  }
}
</script>
