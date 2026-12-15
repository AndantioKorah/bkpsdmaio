<?php
class M_Kepegawaian extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
		$this->load->model('general/M_General', 'general');
		$this->load->model('kinerja/M_Kinerja', 'kinerja');
        $this->load->model('simata/M_Simata', 'simata');
        $this->load->model('kepegawaian/M_Layanan', 'layanan');
        $this->load->model('general/M_General', 'general');
        // $this->db = $this->load->database('main', true);
    }

    public function insert($tablename, $data)
    {
        $this->db->insert($tablename, $data);
    }

    public function getDataSinkronWsSiasn($tableName, $id_m_user){
        return $this->db->select('*')
                    ->from($tableName)
                    ->where('id_m_user', $id_m_user)
                    ->get()->row_array();
    }

    public function get_datatables_lihat_dokumen_pns($cariBy,$cariName,$unor)
        {
            
            // $idunor  = $this->arsip->getIdPerangkatDaerah();
            $idunor  = $this->general_library->getUnitKerjaPegawai();
       
            $this->db->select('dokumen_upload.*,pegawai.nama, dokumen.nama_dokumen, m_user.nama,dokumen_status.nama_status ');
            // $this->db->from('dokumen_upload');
            $this->db->join('db_pegawai.pegawai ', 'REPLACE(TRIM(pegawai.nipbaru)," ","") = dokumen_upload.nip', 'left');
            $this->db->join('db_siladen.dokumen', 'dokumen.id_dokumen = dokumen_upload.id_dokumen', 'left');
            // $this->db->join('db_siladen.users', 'users.id = dokumen_upload.upload_by', 'left');
            $this->db->join('m_user', 'm_user.id = dokumen_upload.upload_by', 'left');
            $this->db->join('db_siladen.dokumen_status', 'dokumen_status.id_status = dokumen_upload.status_dokumen', 'left');	
            $this->db->or_where('dokumen_upload.nip',$cariName);
            if ($idunor <> NULL)
            {
            $this->db->where('pegawai.skpd',$idunor);
            }
            if ($idunor =='4018000')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "0000000" AND "9900000"');
            }
            else if ($idunor =='3010000')
            {
            $this->db->where('pegawai.skpd',"3010000");
            $this->db->or_where('pegawai.skpd BETWEEN "7000000" AND "8400000"');
    
            }
            else if ($idunor =='3012000')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "6000000" AND "7900000"');
            }
            else if ($idunor =='1030525')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "1000000" AND "2900000"');
            }
            else if ($idunor =='5001001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5001000" AND "5001100"');
            }	
            else if ($idunor =='5002001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5002000" AND "5002100"');
            }
            else if ($idunor =='5003001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5003000" AND "5003100"');
            }
            else if ($idunor =='5004001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5004000" AND "5004100"');
            }
            else if ($idunor =='5005001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5005009" AND "5005013"');
            }
            else if ($idunor =='5006001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5006000" AND "5006100"');
            }
            else if ($idunor =='5007001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5007000" AND "5007100"');
            }
            else if ($idunor =='5008001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5008000" AND "5008100"');
            }
            else if ($idunor =='5009001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5009000" AND "5009100"');
            }
            else if ($idunor =='5010001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5005002" AND "5005008"');
            }	
            else if ($idunor =='5011001')
            {
            $this->db->or_where('pegawai.skpd BETWEEN "5011001" AND "5011101"');
            }
    
            $i = 0;		
        
            
            if($cariBy == 1)
            {
                $this->db->where('dokumen_upload.nip',$cariName);	
            }
            
            if(!empty($unor))
            {
                $this->db->where('dokumen_upload.last_unor',$unor);
            }
            $query = $this->db->get('db_siladen.dokumen_upload');
            return $query->result();
            
        }

        public function openDetailDokumen($id, $jd){
            if($jd == 'pangkat'){
                return $this->db->select('*, a.tmtpangkat as tmt_pangkat, a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegpangkat a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.pangkat c', 'a.pangkat = c.id_pangkat')
                                ->join('db_pegawai.jenispengangkatan d', 'a.jenispengangkatan = d.id_jenispengangkatan')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'gajiberkala'){
                return $this->db->select('*, a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.peggajiberkala a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.pangkat c', 'a.pangkat = c.id_pangkat')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'jabatan'){
                return $this->db->select('*, a.skpd as unit_kerja, a.id as id_dokumen, a.tmtjabatan as tmt_jabatan, a.status as status_dokumen')
                                ->from('db_pegawai.pegjabatan a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.jabatan c','a.id_jabatan = c.id_jabatanpeg', 'left')
                                ->join('db_pegawai.eselon d','a.eselon = d.id_eselon')
                                ->join('db_pegawai.jenisjab e','a.jenisjabatan = e.id_jenisjab')
                                ->join('db_pegawai.statusjabatan f','a.statusjabatan = f.id_statusjabatan')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'diklat'){
                return $this->db->select('*, a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegdiklat a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.diklat c','a.jenisdiklat = c.id_diklat')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'organisasi'){
                return $this->db->select('a.*,b.*,c.*, d.nm_jabatan_organisasi, a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegorganisasi a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.organisasi c','a.jenis_organisasi = c.id_organisasi')
                                ->join('db_pegawai.jabatan_organisasi d','a.id_jabatan_organisasi = d.id')

                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'penghargaan'){
                return $this->db->select('a.*,b.* , a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegpenghargaan a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                // ->join('db_pegawai.pemberipenghargaan c', 'a.pemberi = c.id')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'sumpahjanji'){
                return $this->db->select('*, a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegsumpah a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.sumpah c', 'a.sumpahpeg = c.id_sumpah')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'keluarga'){
                return $this->db->select('*,a.pendidikan as pendidikan_kel, a.tptlahir as tempat_lahir, a.tgllahir as tanggal_lahir, a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegkeluarga a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.keluarga c', 'a.hubkel = c.id_keluarga')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'penugasan'){
                return $this->db->select('*,a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegdatalain a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.jenistugas c', 'a.jenispenugasan = c.id_jenistugas')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'cuti'){
                return $this->db->select('*,a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegcuti a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.cuti c', 'a.jeniscuti = c.id_cuti')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'skp'){
                return $this->db->select('*,a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegskp a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'assesment'){
                return $this->db->select('*,a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegassesment a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'arsip'){
                return $this->db->select('*,a.id as id_dokumen, a.status as status_dokumen,
                                        CONCAT(c.nama_dokumen, '.' , " / ", c.keterangan) AS name')
                                ->from('db_pegawai.pegarsip a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('m_dokumen c', 'a.id_dokumen = c.id_dokumen')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'berkaspns'){
                return $this->db->select('*,a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegberkaspns a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'pendidikan'){
                return $this->db->select('*,a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.pegpendidikan a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.tktpendidikanb c', 'a.tktpendidikan = c.id_tktpendidikanb')

                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'timkerja'){
                return $this->db->select('a.*,b.*,c.nm_lingkup_timkerja,a.id as id_dokumen, a.status as status_dokumen, a.jabatan as jabatan_tim')
                                ->from('db_pegawai.pegtimkerja a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.lingkup_timkerja c', 'a.lingkup_timkerja = c.id')

                                ->where('a.id', $id)
                                ->get()->row_array();
            } else if($jd == 'inovasi'){
                return $this->db->select('a.*,b.*,c.kriteria_inovasi,a.id as id_dokumen, a.status as status_dokumen')
                                ->from('db_pegawai.peginovasi a')
                                ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                ->join('db_pegawai.inovasi c', 'a.kriteria_inovasi = c.id')

                                ->where('a.id', $id)
                                ->get()->row_array();
            }
            

            
            
            
        }

        public function searchDokumenUsul($data){
           
            // $tanggal = explodeRangeDate($data['tanggal']);
            // $tanggal_awal = explode("-", $tanggal[0]);
            // $taw = $tanggal_awal[0].'-'.$tanggal_awal[2].'-'.$tanggal_awal[1];

            // $tanggal_akhir = explode("-", $tanggal[1]);
            // $tak = $tanggal_akhir[0].'-'.$tanggal_akhir[2].'-'.$tanggal_akhir[1];

            $query = $this->db->select('a.*, b.*, c.nm_unitkerja, a.id as id_dokumen, a.created_date as tgl_usul')
                        ->from('db_pegawai.'.$data['jenisdokumen'].' a')
                        ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                        ->join('db_pegawai.unitkerja c', 'b.skpd = c.id_unitkerja')
                        ->join('db_pegawai.jabatan d', 'b.jabatan = d.id_jabatanpeg','left')
                        ->where('a.flag_active', 1)
                        ->where('b.id_m_status_pegawai', 1)
                        // ->where('a.created_date >=', $taw.' 00:00:00')
                        // ->where('a.created_date <=', $tak.' 23:59:59')
                        ->order_by('a.created_date', 'desc');

            if($data['status'] != '0'){
                $this->db->where('a.status', $data['status']);
            }

            if($data['unitkerja'] != '0'){
                if($data['unitkerja'] == '3010000xx'){
                $this->db->where_in('c.id_unitkerjamaster', ['8000000','8010000','8020000']);
                } else if($data['unitkerja'] == 991){
                    $this->db->where('c.id_unitkerjamaster', '8010000');
                } else if($data['unitkerja'] == 992){
                    $this->db->where('c.id_unitkerjamaster', '8020000');
                } else if($data['unitkerja'] == 990){
                    $this->db->where('c.id_unitkerjamaster', '8000000');
                } else if($data['unitkerja'] == 993){
                    $this->db->where_in('c.id_unitkerjamaster', ['6000000','7005000']);
                } else if($data['unitkerja'] == 994){
                    $this->db->where_not_in('c.id_unitkerjamaster', ['6000000','7005000','8010000','8020000','8000000']);
                } else if($data['unitkerja'] == '5001001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5001000']);
                } else if($data['unitkerja'] == '5002001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5002000']);
                } else if($data['unitkerja'] == '5003001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5003000']);
                } else if($data['unitkerja'] == '5004001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5004000']);
                } else if($data['unitkerja'] == '5005001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5005000']);
                } else if($data['unitkerja'] == '5006001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5006000']);
                } else if($data['unitkerja'] == '5007001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5007000']);
                }else if($data['unitkerja'] == '5008001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5008000']);
                } else if($data['unitkerja'] == '5009001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5009000']);
                } else if($data['unitkerja'] == '5010001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5010001']);
                } else if($data['unitkerja'] == '5011001'){
                    $this->db->where_in('c.id_unitkerjamaster', ['5011001']);
                }  else {
                $this->db->where('b.skpd', $data['unitkerja']);
                }
            }
            

            if($data['eselon'] != '0'){
                $this->db->where('d.eselon', $data['eselon']);
            }

            // if($data['status'] != '0'){
            //     $this->db->where('b.status', $data['status']);
            // }

            if($data['nama']){
                $this->db->like('b.nama', $data['nama']);
            }

            if($data['statuspeg']){
                $this->db->where('b.statuspeg', $data['statuspeg']);
            }

            if($data['nip']){
                $this->db->like('b.nipbaru_ws', $data['nip']);
            }

            // $res = $this->db->get()->result_array();

            $query =  $this->db->get()->result_array();

            $list_data = null;
            $total = 0;
            if($query){
            foreach($query as $res){
                // dd($res['id']);
                   $data_cari[] = $res['id'];
            }
            $list_data = json_encode($data_cari); 
            $total = count($data_cari);
            }
            $params = [
                'list_data' => $list_data,
                'total'  => $total,
                'id_unitkerja'  => $data['unitkerja'],
                'tabel'  => $data['jenisdokumen']
            ];
            $this->saveLogPencarianDiklat($params);

            return $query;


            //  if($data['jenisdokumen'] == "pegdiklat"){

            //  }

        }

        public function saveLogPencarianDiklat($params){
        $data = array('id_m_user' => $this->general_library->getId(), 
                      'total' => $params['total'],
                      'list_data' => $params['list_data'],
                      'id_unitkerja' => $params['id_unitkerja'],
                       'tabel' => $params['tabel']
        );
        $result = $this->db->insert('t_log_pencarian_verif_pdm', $data);
        }


        function getDokumen()
        {
            $this->db->where('aktif',1);
            $this->db->ORDER_BY('nama_dokumen');
            return $this->db->get('db_siladen.dokumen');
        }


        function getProfilPegawaiByAdmin($username){
            $this->db->select('e.kelas_jabatan,e.eselon,a.*, g.nm_statusjabatan, b.nm_agama, c.nm_tktpendidikan, d.nm_pangkat, e.nama_jabatan, f.nm_unitkerja,
            h.nama_kabupaten_kota,i.nama_kecamatan,j.nama_kelurahan, k.id as id_m_user')
                ->from('db_pegawai.pegawai a')
                ->join('db_pegawai.agama b', 'a.agama = b.id_agama','left')
                ->join('db_pegawai.tktpendidikan c', 'a.pendidikan = c.id_tktpendidikan', 'left')
                ->join('db_pegawai.pangkat d', 'a.pangkat = d.id_pangkat','left')
                ->join('db_pegawai.jabatan e', 'a.jabatan = e.id_jabatanpeg','left')
                ->join('db_pegawai.unitkerja f', 'a.skpd = f.id_unitkerja','left')
                ->join('db_pegawai.statusjabatan g', 'a.statusjabatan = g.id_statusjabatan','left')
                ->join('m_kabupaten_kota h', 'a.id_m_kabupaten_kota = h.id','left')
                ->join('m_kecamatan i', 'a.id_m_kecamatan = i.id','left')
                ->join('m_kelurahan j', 'a.id_m_kelurahan = j.id','left')
                ->join('m_user k', 'a.nipbaru_ws = k.username')
                ->where('a.nipbaru_ws', $username)
                ->where('k.flag_active', 1)
                ->limit(1);
            return $this->db->get()->row_array();
        }

        public function changeFlagSertifikasi($status, $nip){
            $data['flag_sertifikasi'] = 0;
            $data['flag_terima_tpp'] = 1;
            if($status == "true"){
                $data['flag_sertifikasi'] = 1;
                $data['flag_terima_tpp'] = 0;
            }

            $this->db->where('nipbaru_ws', $nip)
                    ->update('db_pegawai.pegawai', $data);
        }

        public function changeFlagBerakala($status, $nip){
            $data['flag_terima_berkala'] = 0;
            if($status == "true"){
                $data['flag_terima_berkala'] = 1;
            }

            $this->db->where('nipbaru_ws', $nip)
                    ->update('db_pegawai.pegawai', $data);
        }

        function getProfilPegawai($nip = ''){
            $username = $this->general_library->getUserName();
            if($this->general_library->isProgrammer() 
            || $this->general_library->isAdminAplikasi()
            || $this->general_library->isManajemenTalenta()
            || $this->general_library->isHakAkses('akses_profil_pegawai')
            || $this->general_library->getBidangUser() == ID_BIDANG_PEKIN
            ||  isKasubKepegawaian($this->general_library->getNamaJabatan())){
                $username = $nip;
                if(!$username){
                    $username = $this->general_library->getUserName();
                }
            }
            $this->db->select('s.nm_unitkerjamaster,a.tmtpangkat,e.kelas_jabatan,e.jenis_jabatan,a.flag_terima_tpp,q.nama_status_pegawai,f.id_unitkerjamaster,l.id as id_m_user,l.id_m_sub_bidang,o.nama_bidang,p.nama_sub_bidang,n.nama_kelurahan,m.nama_kecamatan,c.id_tktpendidikan,d.id_pangkat,k.id_statusjabatan,j.id_jenisjab,id_jenispeg,h.id_statuspeg,
            g.id_sk,b.id_agama,e.eselon,j.nm_jenisjab,i.nm_jenispeg,h.nm_statuspeg,g.nm_sk,a.*, b.nm_agama, a.id_m_status_pegawai,
            c.nm_tktpendidikan, d.nm_pangkat, e.nama_jabatan, f.nm_unitkerja, l.id as id_m_user, k.nm_statusjabatan, l.user_id_telegram,
            (SELECT CONCAT(aa.nm_jabatan,"|",aa.tmtjabatan,"|",aa.statusjabatan) from db_pegawai.pegjabatan as aa where a.id_peg = aa.id_pegawai and aa.flag_active in (1,2) and aa.status = 2 and aa.statusjabatan not in (2,3) ORDER BY aa.tmtjabatan desc limit 1) as data_jabatan,
            (SELECT CONCAT(cc.nm_pangkat,"|",bb.tmtpangkat,"|",bb.status,"|",bb.pejabat,"|",bb.nosk,"|",bb.masakerjapangkat) from db_pegawai.pegpangkat as bb
            join db_pegawai.pangkat as cc on bb.pangkat = cc.id_pangkat where a.id_peg = bb.id_pegawai and bb.flag_active = 1 and bb.status = 2  ORDER BY bb.tmtpangkat desc limit 1) as data_pangkat,
             (SELECT jurusan from db_pegawai.pegpendidikan as dd where a.id_peg = dd.id_pegawai and dd.flag_active in (1,2) and dd.status = 2  ORDER BY dd.id desc limit 1) as jurusan,
            r.nama_kabupaten_kota,m.nama_kecamatan,n.nama_kelurahan, a.flag_sertifikasi, a.flag_terima_tpp')
                ->from('db_pegawai.pegawai a')
                ->join('db_pegawai.agama b', 'a.agama = b.id_agama', 'left')
                ->join('db_pegawai.tktpendidikan c', 'a.pendidikan = c.id_tktpendidikan', 'left')
                ->join('db_pegawai.pangkat d', 'a.pangkat = d.id_pangkat', 'left')
                ->join('db_pegawai.jabatan e', 'a.jabatan = e.id_jabatanpeg','left')
                ->join('db_pegawai.unitkerja f', 'a.skpd = f.id_unitkerja', 'left')
                ->join('db_pegawai.statuskawin g', 'a.status = g.id_sk', 'left')
                ->join('db_pegawai.statuspeg h', 'a.statuspeg = h.id_statuspeg', 'left')
                ->join('db_pegawai.jenispeg i', 'a.jenispeg = i.id_jenispeg', 'left')
                ->join('db_pegawai.jenisjab j', 'a.jenisjabpeg = j.id_jenisjab', 'left')
                ->join('db_pegawai.statusjabatan k', 'a.statusjabatan = k.id_statusjabatan','left')
                ->join('m_user l', 'a.nipbaru_ws = l.username', 'left')
                ->join('m_kecamatan m', 'a.id_m_kecamatan = m.id','left')
                ->join('m_kelurahan n', 'a.id_m_kelurahan = n.id','left')
                ->join('m_bidang o', 'l.id_m_bidang = o.id','left')
                ->join('m_sub_bidang p', 'l.id_m_sub_bidang = p.id','left')
                ->join('m_status_pegawai q', 'a.id_m_status_pegawai = q.id','left')
                ->join('m_kabupaten_kota r', 'a.id_m_kabupaten_kota = r.id','left')
                ->join('db_pegawai.unitkerjamaster s', 'f.id_unitkerjamaster = s.id_unitkerjamaster','left')
                ->where('a.nipbaru_ws', $username)
                ->where('l.flag_active', 1)
                ->limit(1);
            return $this->db->get()->row_array();
        }

        function getProfilPegawaiForDrafSK($nip){
           
            $this->db->select('a.statuspeg,a.tmtpangkat,e.kelas_jabatan,e.jenis_jabatan,a.flag_terima_tpp,q.nama_status_pegawai,f.id_unitkerjamaster,l.id as id_m_user,l.id_m_sub_bidang,o.nama_bidang,p.nama_sub_bidang,n.nama_kelurahan,m.nama_kecamatan,c.id_tktpendidikan,d.id_pangkat,k.id_statusjabatan,j.id_jenisjab,id_jenispeg,h.id_statuspeg,
            g.id_sk,b.id_agama,e.eselon,j.nm_jenisjab,i.nm_jenispeg,h.nm_statuspeg,g.nm_sk,a.*, b.nm_agama, a.id_m_status_pegawai,
            c.nm_tktpendidikan, d.nm_pangkat, e.nama_jabatan, f.nm_unitkerja, l.id as id_m_user, k.nm_statusjabatan,
            (SELECT CONCAT(aa.nm_jabatan,"|",aa.tmtjabatan,"|",aa.statusjabatan) from db_pegawai.pegjabatan as aa where a.id_peg = aa.id_pegawai and aa.flag_active in (1,2) and aa.status = 2 and aa.statusjabatan not in (2,3) ORDER BY aa.tmtjabatan desc limit 1) as data_jabatan,
            (SELECT CONCAT(cc.nm_pangkat,"|",bb.tmtpangkat,"|",bb.status,"|",bb.pejabat,"|",bb.nosk,"|",bb.masakerjapangkat,"|",bb.tglsk) from db_pegawai.pegpangkat as bb
            join db_pegawai.pangkat as cc on bb.pangkat = cc.id_pangkat where a.id_peg = bb.id_pegawai and bb.flag_active = 1 and bb.status = 2  ORDER BY bb.tmtpangkat desc limit 1) as data_pangkat,
             (SELECT jurusan from db_pegawai.pegpendidikan as dd where a.id_peg = dd.id_pegawai and dd.flag_active in (1,2) and dd.status = 2  ORDER BY dd.id desc limit 1) as jurusan,
            r.nama_kabupaten_kota,m.nama_kecamatan,n.nama_kelurahan, a.flag_sertifikasi, a.flag_terima_tpp')
                ->from('db_pegawai.pegawai a')
                ->join('db_pegawai.agama b', 'a.agama = b.id_agama', 'left')
                ->join('db_pegawai.tktpendidikan c', 'a.pendidikan = c.id_tktpendidikan', 'left')
                ->join('db_pegawai.pangkat d', 'a.pangkat = d.id_pangkat', 'left')
                ->join('db_pegawai.jabatan e', 'a.jabatan = e.id_jabatanpeg','left')
                ->join('db_pegawai.unitkerja f', 'a.skpd = f.id_unitkerja', 'left')
                ->join('db_pegawai.statuskawin g', 'a.status = g.id_sk', 'left')
                ->join('db_pegawai.statuspeg h', 'a.statuspeg = h.id_statuspeg', 'left')
                ->join('db_pegawai.jenispeg i', 'a.jenispeg = i.id_jenispeg', 'left')
                ->join('db_pegawai.jenisjab j', 'a.jenisjabpeg = j.id_jenisjab', 'left')
                ->join('db_pegawai.statusjabatan k', 'a.statusjabatan = k.id_statusjabatan','left')
                ->join('m_user l', 'a.nipbaru_ws = l.username', 'left')
                ->join('m_kecamatan m', 'a.id_m_kecamatan = m.id','left')
                ->join('m_kelurahan n', 'a.id_m_kelurahan = n.id','left')
                ->join('m_bidang o', 'l.id_m_bidang = o.id','left')
                ->join('m_sub_bidang p', 'l.id_m_sub_bidang = p.id','left')
                ->join('m_status_pegawai q', 'a.id_m_status_pegawai = q.id','left')
                ->join('m_kabupaten_kota r', 'a.id_m_kabupaten_kota = r.id','left')
                ->where('a.nipbaru_ws', $nip)
                ->where('l.flag_active', 1)
                ->limit(1);
            return $this->db->get()->row_array();
        }

        function getProfilPegawaiForKasub($nip){
          
            $this->db->select('e.jenis_jabatan,q.nama_status_pegawai,f.id_unitkerjamaster,l.id as id_m_user,l.id_m_sub_bidang,o.nama_bidang,p.nama_sub_bidang,n.nama_kelurahan,m.nama_kecamatan,c.id_tktpendidikan,d.id_pangkat,k.id_statusjabatan,j.id_jenisjab,id_jenispeg,h.id_statuspeg,
            g.id_sk,b.id_agama,e.eselon,j.nm_jenisjab,i.nm_jenispeg,h.nm_statuspeg,g.nm_sk,a.*, b.nm_agama, a.id_m_status_pegawai,
            c.nm_tktpendidikan, d.nm_pangkat, e.nama_jabatan, f.nm_unitkerja, l.id as id_m_user, k.nm_statusjabatan,
            (SELECT CONCAT(aa.nm_jabatan,"|",aa.tmtjabatan,"|",aa.statusjabatan) from db_pegawai.pegjabatan as aa where a.id_peg = aa.id_pegawai and aa.flag_active in (1,2) and aa.status = 2 and aa.statusjabatan not in (2,3) ORDER BY aa.tmtjabatan desc limit 1) as data_jabatan,
            (SELECT CONCAT(cc.nm_pangkat,"|",bb.tmtpangkat,"|",bb.status) from db_pegawai.pegpangkat as bb
            join db_pegawai.pangkat as cc on bb.pangkat = cc.id_pangkat where a.id_peg = bb.id_pegawai and bb.flag_active = 1 and bb.status = 2  ORDER BY bb.tmtpangkat desc limit 1) as data_pangkat')
                ->from('db_pegawai.pegawai a')
                ->join('db_pegawai.agama b', 'a.agama = b.id_agama', 'left')
                ->join('db_pegawai.tktpendidikan c', 'a.pendidikan = c.id_tktpendidikan', 'left')
                ->join('db_pegawai.pangkat d', 'a.pangkat = d.id_pangkat', 'left')
                ->join('db_pegawai.jabatan e', 'a.jabatan = e.id_jabatanpeg','left')
                ->join('db_pegawai.unitkerja f', 'a.skpd = f.id_unitkerja', 'left')
                ->join('db_pegawai.statuskawin g', 'a.status = g.id_sk', 'left')
                ->join('db_pegawai.statuspeg h', 'a.statuspeg = h.id_statuspeg', 'left')
                ->join('db_pegawai.jenispeg i', 'a.jenispeg = i.id_jenispeg', 'left')
                ->join('db_pegawai.jenisjab j', 'a.jenisjabpeg = j.id_jenisjab', 'left')
                ->join('db_pegawai.statusjabatan k', 'a.statusjabatan = k.id_statusjabatan','left')
                ->join('m_user l', 'a.nipbaru_ws = l.username', 'left')
                ->join('m_kecamatan m', 'a.id_m_kecamatan = m.id','left')
                ->join('m_kelurahan n', 'a.id_m_kelurahan = n.id','left')
                ->join('m_bidang o', 'l.id_m_bidang = o.id','left')
                ->join('m_sub_bidang p', 'l.id_m_sub_bidang = p.id','left')
                ->join('m_status_pegawai q', 'a.id_m_status_pegawai = q.id','left')
                ->where('a.nipbaru_ws', $nip)
                ->where('l.flag_active', 1)
                ->limit(1);
            return $this->db->get()->row_array();
        }

        function getPangkatPegawai($nip,$kode){
             $this->db->select('b.id_peg,c.keterangan,c.created_date,c.gambarsk,c.id,c.status,e.nm_jenispengangkatan, c.masakerjapangkat, d.nm_pangkat, c.tmtpangkat, c.pejabat,
                            c.nosk, c.tglsk, c.gambarsk')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegpangkat c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.pangkat d','c.pangkat = d.id_pangkat')
                            ->join('db_pegawai.jenispengangkatan e','c.jenispengangkatan = e.id_jenispengangkatan')
                            ->where('a.username', $nip)
                            ->where('a.flag_active', 1)
                            ->where('c.flag_active', 1)
                            ->order_by('c.tglsk', 'desc');

                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }

                            $query = $this->db->get()->result_array();
                            return $query;
        }

       

        function getPendidikan($nip,$kode){
             $this->db->select('c.ijazah_s_penyesuaian,c.ijazah_penyesuaian,c.ijazah_cpns,b.id_peg,e.nm_tktpendidikanb as nm_tktpendidikan,c.id,c.status,c.namasekolah,c.fakultas,c.pimpinansekolah,c.tahunlulus,c.noijasah,c.tglijasah,c.gambarsk,c.jurusan,c.keterangan')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b','a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegpendidikan c', 'b.id_peg = c.id_pegawai')
                            // ->join('db_pegawai.tktpendidikan d','c.tktpendidikan = d.id_tktpendidikan')
                            ->join('db_pegawai.tktpendidikanb e','c.tktpendidikan = e.id_tktpendidikanb')
                            ->where('a.username', $nip)
                            ->where('a.flag_active', 1)
                            ->where('c.flag_active', 1)
                            ->order_by('c.tglijasah','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }

                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getJabatan($nip,$kode){
              $this->db->select('f.nm_unitkerja,b.id_peg,c.pejabat,c.statusjabatan,c.id_pegawai,c.created_date,c.id,c.status,c.nm_jabatan as nama_jabatan, c.id_siasn,
              c.tmtjabatan,c.angkakredit, e.nm_eselon,c.skpd,c.nosk,c.tglsk,c.ket,c.gambarsk,c.keterangan, c.flag_from_siasn, c.meta_data_siasn')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b','a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegjabatan c','b.id_peg = c.id_pegawai')
                            // ->join('db_pegawai.jabatan d','c.id_jabatan = d.id_jabatanpeg')
                            ->join('db_pegawai.unitkerja f','c.id_unitkerja = f.id_unitkerja','left')
                            ->join('db_pegawai.eselon e','c.eselon = e.id_eselon','left')
                            ->where('a.username', $nip)
                            ->where('a.flag_active', 1)
                            ->where_in('c.flag_active', [1])
                            ->order_by('c.tmtjabatan','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }

                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getJabatanPlt($nip,$kode){
          
            $this->db->select('b.id_peg,c.pejabat,c.statusjabatan,c.id_pegawai,c.created_date,c.id,c.status,c.nm_jabatan as nama_jabatan,c.tmtjabatan,c.angkakredit, e.nm_eselon,c.skpd,c.nosk,c.tglsk,c.ket,c.gambarsk')
                          ->from('m_user a')
                          ->join('db_pegawai.pegawai b','a.username = b.nipbaru_ws')
                          ->join('db_pegawai.pegjabatan c','b.id_peg = c.id_pegawai')
                          // ->join('db_pegawai.jabatan d','c.id_jabatan = d.id_jabatanpeg')
                          ->join('db_pegawai.eselon e','c.eselon = e.id_eselon','left')
                          ->where('a.username', $nip)
                          ->where('a.flag_active', 1)
                          ->where('c.flag_active', 1)
                          ->group_start() //this will start grouping
                          ->where("FIND_IN_SET(c.ket,'Plt,Plh')!=",0)
                          ->or_where('c.statusjabatan in (2,3,4)')
                          ->group_end() //this will end grouping
                         
                          ->order_by('c.tmtjabatan','desc');
                          if($kode == 1){
                              $this->db->where('c.status', 2);
                          }

                          $query = $this->db->get()->result_array();
                          return $query;
      }


        function getDiklat($nip,$kode){
             $this->db->select('b.id_peg,e.jenjang_diklat,c.created_date,c.keterangan,c.id,c.status,d.nm_jdiklat,c.nm_diklat,
                            c.tptdiklat,c.penyelenggara,c.angkatan,c.jam,c.tglmulai,c.tglselesai,c.tglsttpp,
                            c.nosttpp,c.gambarsk,c.keterangan, c.flag_siasn, c.flag_sync_siasn')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegdiklat c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.diklat d','c.jenisdiklat = d.id_diklat')
                            ->join('db_pegawai.jenjang_diklat e','c.jenjang_diklat = e.id')
                            ->where('a.username', $nip)
                            ->where('a.flag_active', 1)
                            ->order_by('c.tglsttpp','desc')
                            ->where('c.flag_active', 1);
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }

                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getDisiplin($nip,$kode){
            $this->db->select('c.tgl_mulaiberlaku,c.tgl_selesaiberlaku,c.tmt,c.id,d.nama,e.nama_jhd,c.jp,c.status,c.nosurat,c.tglsurat,c.gambarsk')
                           ->from('m_user a')
                           ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                           ->join('db_pegawai.pegdisiplin c', 'b.id_peg = c.id_pegawai')
                           ->join('db_pegawai.hd d','c.hd = d.idk')
                           ->join('db_pegawai.jhd e','c.jhd = e.id_jhd')
                           ->where('a.username', $nip)
                           ->where('a.flag_active', 1)
                           ->order_by('c.created_date','desc')
                           ->where('c.flag_active', 1);
                           if($kode == 1){
                               $this->db->where('c.status', 2);
                           }

                           $query = $this->db->get()->result_array();
                           return $query;
       }

        function getGajiBerkala($nip,$kode){
             $this->db->select('b.id_peg,c.created_date,c.id,c.status,c.masakerja,d.nm_pangkat,c.pejabat,c.nosk,c.tglsk,c.tmtgajiberkala,c.gambarsk,c.keterangan')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.peggajiberkala c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.pangkat d', 'c.pangkat = d.id_pangkat')
                            ->where('a.username', $nip)
                            ->where('a.flag_active', 1)
                            ->where('c.flag_active', 1)
                            ->order_by('c.tmtgajiberkala','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getSkp($nip,$kode){
             $this->db->select('*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegskp c', 'b.id_peg = c.id_pegawai')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.tahun','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

            function getPak($id_peg){
             $this->db->select('*,CONCAT(d.nama_dokumen, '.' , " / ", d.keterangan) AS name')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegarsip c', 'b.id_peg = c.id_pegawai')
                            ->join('m_dokumen d', 'c.id_dokumen = d.id_dokumen', 'left')
                            ->where('c.id_pegawai', $id_peg)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                             ->where('c.id_dokumen', 11)
                            ->order_by('c.created_date','desc');
                            $query = $this->db->get()->result_array();
                            return $query;
        }


        function getBerkasPns($nip,$kode){
            $this->db->select('*')
                           ->from('m_user a')
                           ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                           ->join('db_pegawai.pegberkaspns c', 'b.id_peg = c.id_pegawai')
                           ->where('a.username', $nip)
                           ->where('c.flag_active', 1)
                           ->where('a.flag_active', 1)
                           ->order_by('c.created_date','desc');
                           if($kode == 1){
                               $this->db->where('c.status', 2);
                           }
                           $query = $this->db->get()->result_array();
                           return $query;
       }

        function getPenugasan($nip,$kode){
             $this->db->select('*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegdatalain c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.jenistugas d', 'c.jenispenugasan = d.id_jenistugas')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.created_date','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getAssesment($nip,$kode){
             $this->db->select('*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegassesment c', 'b.id_peg = c.id_pegawai')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.id','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getTimKerja($nip,$kode){
            $this->db->select('*, c.id as id_pegtimkerja')
                           ->from('m_user a')
                           ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                           ->join('db_pegawai.pegtimkerja c', 'b.id_peg = c.id_pegawai')
                           ->join('db_pegawai.lingkup_timkerja d', 'c.lingkup_timkerja = d.id')
                           ->where('a.username', $nip)
                           ->where('c.flag_active', 1)
                           ->where('a.flag_active', 1);
                           // ->order_by('c.tglsk','desc')
                           if($kode == 1){
                               $this->db->where('c.status', 2);
                           }
                           $query = $this->db->get()->result_array();
                           return $query;
       }


       function getInovasi($nip,$kode){
        $this->db->select('*, c.id as id_peginovasi')
                       ->from('m_user a')
                       ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                       ->join('db_pegawai.peginovasi c', 'b.id_peg = c.id_pegawai')
                       ->join('db_pegawai.inovasi d', 'c.kriteria_inovasi = d.id')
                       ->where('a.username', $nip)
                       ->where('c.flag_active', 1)
                       ->where('a.flag_active', 1)
                       ->order_by('c.id','desc');
                       if($kode == 1){
                           $this->db->where('c.status', 2);
                       }
                       $query = $this->db->get()->result_array();
                       return $query;
   }

        function getKeluarga($nip,$kode){
             $this->db->select('*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegkeluarga c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.keluarga d', 'c.hubkel = d.id_keluarga')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('d.id_keluarga','asc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getKeluargaPegawai($nip,$jenis){
             $this->db->select('*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegkeluarga c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.keluarga d', 'c.hubkel = d.id_keluarga')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->where('c.status', 2)
                            ->order_by('d.id_keluarga','asc');
                            if($jenis == 1){
                                $this->db->where('c.hubkel', 30);
                                $this->db->limit(1);
                                $query = $this->db->get()->result_array();
                                  
                            } else {
                                $this->db->where('c.hubkel', 40);
                                $query = $this->db->get()->result_array();
                            }
                           
                            return $query;
        }

        function getOrganisasi($nip,$kode){
            //  $this->db->select('b.*,c.*,b.*,d.*,e.nm_jabatan_organisasi')
             $this->db->select('*, c.id as id_pegorganisasi')

                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegorganisasi c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.organisasi d', 'c.jenis_organisasi = d.id_organisasi')
                            ->join('db_pegawai.jabatan_organisasi e', 'c.id_jabatan_organisasi = e.id')

                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.created_date','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getPenghargaan($nip,$kode){
             $this->db->select('a.*, b.*,c.*,d.nm_pemberipenghargaan,d.id as id_pemberi')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegpenghargaan c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.pemberipenghargaan d', 'c.pemberi = d.id','left')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.created_date','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getCuti($nip,$kode){
             $this->db->select('*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegcuti c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.cuti d', 'c.jeniscuti = d.id_cuti')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.created_date','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getArsip($nip,$kode){
             $this->db->select('*,CONCAT(d.nama_dokumen, '.' , " / ", d.keterangan) AS name')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegarsip c', 'b.id_peg = c.id_pegawai')
                            ->join('m_dokumen d', 'c.id_dokumen = d.id_dokumen', 'left')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.created_date','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function getSumpahJanji($nip,$kode){
             $this->db->select('*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.pegsumpah c', 'b.id_peg = c.id_pegawai')
                            ->join('db_pegawai.sumpah d', 'c.sumpahpeg = d.id_sumpah')
                            ->where('a.username', $nip)
                            ->where('c.flag_active', 1)
                            ->where('a.flag_active', 1)
                            ->order_by('c.created_date','desc');
                            if($kode == 1){
                                $this->db->where('c.status', 2);
                            }
                            $query = $this->db->get()->result_array();
                            return $query;
        }

        function isArsip($data, $id_dok)
	{
	    $r = FALSE;
		$find    = $data;
		
	    $query = $this->db->query("SELECT * FROM (SELECT *,locate(nama_dokumen,'$find') result from db_siladen.dokumen ) a
            WHERE a.result = 1 and a.id_dokumen = $id_dok AND a.aktif IS NOT NULL"); 
            
		if($query->num_rows() > 0){
		    $r 		= TRUE;
		}
        return $r;
    }

    function isFormatOK($file)
    {
        $r = FALSE;
        $raw_file          = str_replace('.pdf', '', $file);
        $format_file     = explode("_", $raw_file);

        $sql = "SELECT panjang FROM (SELECT *,locate(nama_dokumen,'$file') result from db_siladen.dokumen ) a
        WHERE a.result = 1 AND a.aktif IS NOT NULL";
        $row = $this->db->query($sql)->row();
        if (count($format_file) === intval($row->panjang)) {
            $r = TRUE;
        }

        return $r;
    }

    function isMinorOK($file)
    {
        $raw_file          = str_replace('.pdf', '', $file);
        $format_file     = explode("_", $raw_file);
        $arr1            = array('KODE', 'TAHUN');

        $r = TRUE;
        if (count($format_file) == 4) {
            $number  = $this->_extract_numbers($format_file[3]);
            if (count($number) > 0) {
                $r = TRUE;
            } else {
                $r = FALSE;
            }
        }


        return $r;
    }

    function isAllowSize($file, $id_dok)
    {
        $file_name  = $file['name'];
        $file_size  = $file['size'];

        $query = $this->db->query("SELECT * FROM  db_siladen.dokumen  a
        WHERE a.id_dokumen = $id_dok  AND a.aktif IS NOT NULL");
        // dd($query->num_rows());

        if ($query->num_rows() > 0) {

            $row             = $query->row();
            $file_size      = round($file_size / 1024, 2);
            if ($file_size > $row->file_size) {
                $data['pesan']          = " File Dokumen Hanya diizinkan Maksimal " . round($row->file_size / 1024, 2) . " MB";
                $data['response']         = FALSE;
            } else {
                $data['pesan']     = " File diizinkan";
                $data['response']  = TRUE;
            }
        } else {
            $data['pesan']     = " File bukan arsip kepegawaian yang disyaratkan";
            $data['response']  = FALSE;
        }

        return $data;
    }

    function insertUpload($data)
    {
            // $query = $this->db->select('b.id_peg')
            // ->from('m_user a')
            // ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
            // ->where('a.id', $this->general_library->getId())
            // ->get()->row_array();
        $id_peg =  $this->input->post('id_pegawai');
        $id_dok  = $this->input->post('id_dokumen');
       
        // dd($id_dok);
        if($id_dok == 4){
             //PANGKAT   
        $tgl_sk = date("Y-m-d", strtotime($this->input->post('tanggal_sk')));
        $tmt_pangkat = date("Y-m-d", strtotime($this->input->post('tmt_pangkat')));
        $dataInsert['id_pegawai']     = $id_peg;
        $dataInsert['jenispengangkatan']      = $this->input->post('jenis_pengangkatan');
        $dataInsert['pangkat']      = $this->input->post('pangkat');
        $dataInsert['masakerjapangkat']     =$this->input->post('masa_kerja');
        $dataInsert['pejabat']      = $this->input->post('pejabat');
        $dataInsert['nosk']      = $this->input->post('no_sk');
        $dataInsert['tglsk']      = $tgl_sk;
        $dataInsert['gambarsk']      = $data['nama_file'];
        $dataInsert['tmtpangkat']      = $tmt_pangkat;
        $dataInsert['created_by']      = $this->general_library->getId();
        if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
            $dataInsert['status']      = 2;
            $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
        }
        $result = $this->db->insert('db_pegawai.pegpangkat', $dataInsert);
        $this->updatePangkat($id_peg);
          // PANGKAT
        } else if($id_dok == 7){
            $tgl_sk = date("Y-m-d", strtotime($this->input->post('gb_tanggal_sk')));
            $tmt_gaji_berkala = date("Y-m-d", strtotime($this->input->post('tmt_gaji_berkala')));
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['pangkat']      = $this->input->post('gb_pangkat');
            $dataInsert['masakerja']     =$this->input->post('gb_masa_kerja');
            $dataInsert['pejabat']      = $this->input->post('gb_pejabat');
            $dataInsert['nosk']      = $this->input->post('gb_no_sk');
            $dataInsert['tglsk']      = $tgl_sk;
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['tmtgajiberkala']      = $tmt_gaji_berkala;
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            $result = $this->db->insert('db_pegawai.peggajiberkala', $dataInsert);
            $this->updateBerkala($id_peg);
        } else if($id_dok == 6){
            $tgl_ijazah = date("Y-m-d", strtotime($this->input->post('pendidikan_tanggal_ijazah')));
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['tktpendidikan']      = $this->input->post('pendidikan_tingkat');
            $dataInsert['jurusan']      = $this->input->post('pendidikan_jurusan');
            $dataInsert['fakultas']     =$this->input->post('pendidikan_fakultas');
            $dataInsert['namasekolah']      = $this->input->post('pendidikan_nama_sekolah_universitas');
            $dataInsert['pimpinansekolah']      = $this->input->post('pendidikan_nama_pimpinan');
            $dataInsert['tahunlulus']      = $this->input->post('pendidikan_tahun_lulus');
            $dataInsert['noijasah']      = $this->input->post('pendidikan_no_ijazah');
            $dataInsert['tglijasah']      = $tgl_ijazah;
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            $result = $this->db->insert('db_pegawai.pegpendidikan', $dataInsert);
        } else if($id_dok == 8){

            if($this->input->post('myCheck')) {
                $id_jabatan = "";
                $nama_jabatan = $this->input->post('jabatan_lama');
            } else {
                $str = $this->input->post('jabatan_nama');
                $newStr = explode(";", $str);
                $id_jabatan = $newStr[0];
                $nama_jabatan = $newStr[1];
            }

            $skpd = $this->input->post('jabatan_unitkerja');
            $newSkpd = explode("/", $skpd);
            $id_skpd = $newSkpd[0];
            $nama_skpd = $newSkpd[1];

            $tgl_sk = date("Y-m-d", strtotime($this->input->post('jabatan_tanggal_sk')));
            $tmt_jabatan = date("Y-m-d", strtotime($this->input->post('jabatan_tmt')));
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['nm_jabatan']      = $nama_jabatan;
            $dataInsert['id_jabatan']      = $id_jabatan;
            $dataInsert['tmtjabatan']     =$tmt_jabatan;
            $dataInsert['jenisjabatan']      = $this->input->post('jabatan_jenis');
            $dataInsert['statusjabatan']      = $this->input->post('jabatan_status');
            $dataInsert['pejabat']      = $this->input->post('jabatan_pejabat');
            $dataInsert['eselon']      = $this->input->post('jabatan_eselon');
            $dataInsert['nosk']      = $this->input->post('jabatan_no_sk');
            $dataInsert['angkakredit']      = $this->input->post('jabatan_angka_kredit');
            $dataInsert['ket']      = $this->input->post('jabatan_keterangan');
            $dataInsert['id_unor_siasn']      = $this->input->post('id_unor_siasn');
            $dataInsert['tglsk']      = $tgl_sk;
            $dataInsert['skpd']      = $nama_skpd;
            $dataInsert['id_unitkerja']      = $id_skpd;
            $dataInsert['alamatskpd']      = "";
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }

            // if($dataInsert['statusjabatan'] == 1) { 
            // dd(1);
            // } else {
            // dd(2);
            // }
           
            $getJabatan = $this->db->select('*')
            ->from('db_pegawai.pegjabatan a')
            ->where('a.id_pegawai', $id_peg)
            ->where('a.flag_active', 1)
            ->order_by('tmtjabatan', 'desc')
            ->limit(1)
            ->get()->row_array();

            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
           
                if($dataInsert['statusjabatan'] == 1) { 
                if($getJabatan){
                    if(strtotime($tmt_jabatan) > strtotime($getJabatan['tmtjabatan'])){
                    
                        if($dataInsert['statusjabatan'] == '1'){
                            $dataUpdate["skpd"] =  $id_skpd;
                            // $dataUpdate['id_unitkerja']      = $id_skpd;
                            $dataUpdate["tmtjabatan"] =  $tmt_jabatan;
                            $dataUpdate["jabatan"] =   $id_jabatan;
                            $dataUpdate["jenisjabpeg"] =  $this->input->post('jabatan_jenis');
                            $this->db->where('id_peg', $id_peg)
                                    ->update('db_pegawai.pegawai', $dataUpdate);
                        }
                    
                    } 
                } else {
                
                    if($dataInsert['statusjabatan'] == '1'){
                    $dataUpdate["skpd"] =  $id_skpd;
                    // $dataUpdate['id_unitkerja']      = $id_skpd;
                    $dataUpdate["tmtjabatan"] =  $tmt_jabatan;
                    $dataUpdate["jabatan"] =   $id_jabatan;
                    $dataUpdate["jenisjabpeg"] =  $this->input->post('jabatan_jenis');
                    $this->db->where('id_peg', $id_peg)
                            ->update('db_pegawai.pegawai', $dataUpdate);
                    }
                }
                }
            }
            /// insert jabatan di sini
          $result = $this->db->insert('db_pegawai.pegjabatan', $dataInsert);
          $id_pegjabatan = $this->db->insert_id();
          if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
            $inputPost = $this->input->post();
            if(isset($inputPost['flag_upload_siasn'])){
                $this->syncSiasnJabatan($id_pegjabatan);
            }
          }

        } else if($id_dok == 20){            
            $tgl_sttpp = date("Y-m-d", strtotime($this->input->post('diklat_tanggal_sttpp')));
            $tgl_mulai = date("Y-m-d", strtotime($this->input->post('diklat_tangal_mulai')));
            $tgl_selesai = date("Y-m-d", strtotime($this->input->post('diklat_tanggal_selesai')));
            $jenjang_diklat = $this->input->post('diklat_jenjang');
            if($jenjang_diklat == null) {
                $jenjang_diklat = 0;
            }
           
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['jenisdiklat']      = $this->input->post('diklat_jenis');
            $dataInsert['jenjang_diklat']      = $jenjang_diklat;
            $dataInsert['nm_diklat']      = $this->input->post('diklat_nama');
            $dataInsert['tptdiklat']     = $this->input->post('diklat_tempat');
            $dataInsert['penyelenggara']      = $this->input->post('diklat_penyelenggara');
            $dataInsert['angkatan']      = $this->input->post('diklat_angkatan');
            $dataInsert['jam']      = $this->input->post('diklat_jam');
            $dataInsert['tglmulai']      = $tgl_mulai;
            $dataInsert['tglselesai']      = $tgl_selesai;
            $dataInsert['nosttpp']      =$this->input->post('diklat_no_sttpp');
            $dataInsert['tglsttpp']      = $tgl_sttpp;
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            $result = $this->db->insert('db_pegawai.pegdiklat', $dataInsert);
        } else if($id_dok == 5){   
                   
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['tahun']      = $this->input->post('skp_tahun');
            $dataInsert['predikat']      = $this->input->post('skp_predikat');
            $dataInsert['nilai']      = $this->input->post('skp_nilai');
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            $result = $this->db->insert('db_pegawai.pegskp', $dataInsert);
        } else if($id_dok == 17){   
                 
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['jeniscuti']      = $this->input->post('cuti_jenis');
            $dataInsert['lamacuti']      = "0";
            $dataInsert['tglmulai']      = $this->input->post('cuti_tglmulai');
            $dataInsert['tglselesai']      = $this->input->post('cuti_tglselesai');
            $dataInsert['nosttpp']      = $this->input->post('cuti_nosurat');
            $dataInsert['tglsttpp']      = $this->input->post('cuti_tglsurat');
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            // dd($dataInsert);
            $result = $this->db->insert('db_pegawai.pegcuti', $dataInsert);
        } else if($id_dok == 2){   
                 
            $dataInsert['id_pegawai']      = $id_peg;
            $dataInsert['jenissk']         = $this->input->post('jenissk');
            $dataInsert['gambarsk']            = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            // dd($dataInsert);
            $result = $this->db->insert('db_pegawai.pegberkaspns', $dataInsert);
        } else if($id_dok == 41){   
                 
            $dataInsert['id_pegawai']      = $id_peg;
            $dataInsert['sumpahpeg']         = $this->input->post('sumpahpeg');
            $dataInsert['pejabat']         = $this->input->post('pejabat');
            $dataInsert['noba']         = $this->input->post('noba');
            $dataInsert['tglba']         = $this->input->post('tglba');
            $dataInsert['gambarsk']            = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            // dd($dataInsert);
            $result = $this->db->insert('db_pegawai.pegsumpah', $dataInsert);
        } else if($id_dok == 18){

            $getJhd = $this->db->select('*')
            ->from('db_pegawai.jhd a')
            ->where('a.id_jhd',$this->input->post('disiplin_jhd'))
            ->limit(1)
            ->get()->row_array();
            

            $dataInsert['id_pegawai']      = $id_peg;
            $dataInsert['hd']         = $this->input->post('disiplin_hd');
            $dataInsert['jhd']         = $this->input->post('disiplin_jhd');
            $dataInsert['jp']         = $this->input->post('disiplin_jp');
            $dataInsert['tgl_mulaiberlaku']         = $this->input->post('disiplin_tglmulai');
            $dataInsert['tgl_selesaiberlaku']         = $this->input->post('disiplin_tglselesai');
            $dataInsert['nosurat']         = $this->input->post('disiplin_nosurat');
            $dataInsert['tglsurat']         = $this->input->post('disiplin_tglsurat');
            $dataInsert['tmt']         = $this->input->post('disiplin_tmt');
            $dataInsert['gambarsk']            = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['besar_potongan']      =$getJhd['besar_potongan'];
            $dataInsert['lama_potongan']      = $getJhd['lama_potongan'];
            // if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            // }
            // dd($dataInsert);
            $result = $this->db->insert('db_pegawai.pegdisiplin', $dataInsert);
        } else if($this->input->post('jenis_organisasi')){ 
            $dataInsert['id_pegawai']      = $id_peg;
            $dataInsert['id_pegorganisasi']      = $this->input->post('id_pegorganisasi');
            $dataInsert['jenis_organisasi']      = $this->input->post('jenis_organisasi');
            $dataInsert['nama_organisasi']      = $this->input->post('nama_organisasi');
            $dataInsert['id_jabatan_organisasi']      = $this->input->post('id_jabatan_organisasi');
            $dataInsert['tglmulai']      = $this->input->post('tglmulai');
            $dataInsert['tglselesai']      = $this->input->post('tglselesai');
            $dataInsert['pemimpin']      = $this->input->post('pemimpin');
            $dataInsert['tempat']      = $this->input->post('tempat');
            $dataInsert['gambarsk']            = $data['nama_file'];
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
                $result = $this->insert('db_pegawai.pegorganisasi',$dataInsert);
        } else if($this->input->post('pegpenghargaan')){
            $pegpenghargaan = $this->input->post('pegpenghargaan');

            // if($pegpenghargaan == 4) {
            // } else if($pegpenghargaan == 1) {
            // $dataInsert['nm_pegpenghargaan'] = "Satyalencana Karya Satya 10 tahun";
            // }  else if($pegpenghargaan == 2) {
            // $dataInsert['nm_pegpenghargaan'] = "Satyalencana Karya Satya 20 tahun";
            // } else if($pegpenghargaan == 3) {
            // $dataInsert['nm_pegpenghargaan'] = "Satyalencana Karya Satya 30 tahun";
            // }

            $id_m_satyalencana = null;
            if($this->input->post('nm_pegpenghargaan') == "Satyalancana Karya Satya 10 Tahun"){
                $id_m_satyalencana = 1; 
            }
            if($this->input->post('nm_pegpenghargaan') == "Satyalancana Karya Satya 20 Tahun"){
                $id_m_satyalencana = 2; 
            }
            if($this->input->post('nm_pegpenghargaan') == "Satyalancana Karya Satya 30 Tahun"){
                $id_m_satyalencana = 3; 
            }



            $dataInsert['nm_pegpenghargaan'] = $this->input->post('nm_pegpenghargaan');
            $dataInsert['id_pegawai']      = $id_peg;
            $dataInsert['id_m_satyalencana']      = $id_m_satyalencana;
            $dataInsert['lingkup_penghargaan'] =  $this->input->post('pegpenghargaan');
            $dataInsert['nosk']      = $this->input->post('nosk');
            $dataInsert['tglsk']      = $this->input->post('tglsk');
            $dataInsert['tahun_penghargaan']      = $this->input->post('tahun_penghargaan');
            $dataInsert['pemberi']      = $this->input->post('pemberi');
            $dataInsert['gambarsk']            = $data['nama_file'];
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
                $result = $this->insert('db_pegawai.pegpenghargaan',$dataInsert);
        } else if($this->input->post('jenispenugasan')){
            
            $dataInsert['id_pegawai']      = $id_peg;
            $dataInsert['jenispenugasan']      = $this->input->post('jenispenugasan');
            $dataInsert['tujuan']      = $this->input->post('tujuan');
            $dataInsert['pejabat']      = $this->input->post('pejabat');
            $dataInsert['nosk']      = $this->input->post('nosk');
            $dataInsert['tglsk']      = $this->input->post('tglsk');
            $dataInsert['lamanya']            = $this->input->post('lamanya');
            $dataInsert['gambarsk']            = $data['nama_file'];
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
                $result = $this->insert('db_pegawai.pegdatalain',$dataInsert);
        }

      

        return $result;
    }

    function  updateFile($data)
    {
        $this->db->where('raw_name', $data['raw_name']);
        $this->db->set('flag_update', 1);
        $this->db->set('update_by', $this->general_library->getId());
        $this->db->set('update_date', 'NOW()', FALSE);
        return $this->db->update('db_siladen.dokumen_upload');
    }

    function _getIdDokumen($data)
    {
        $r = NULL;
        $find    = $data['raw_name'];


        $query = $this->db->query("SELECT * FROM (SELECT *,locate(nama_dokumen,'$find') result from db_siladen.dokumen) a
         WHERE a.result = 1 AND a.aktif IS NOT NULL ");

        // $query = $this->db->select('*')
        // ->from('db_siladen.dokumen a')
        // ->where('a.aktif is not null')
        // ->like('a.nama_dokumen', $find)
        // ->get()->num_rows();

        if ($query->num_rows() > 0) {
            $row     = $query->row();
            $r         = $row->id_dokumen;
        }

        return $r;
    }

    // function _getIdPeg()
    // {

    //         $username = $this->general_library->getUserName();
    //         $this->db->select('a.id')
    //             ->from('db_siladen.users as a')
    //             ->where('a.username', $username)
    //             ->where('a.active', 1)
    //             ->limit(1);
    //             $query = $this->db->get();
    //             foreach ($query->result() as $row)
    //                 {
    //                         $idPeg = $row->id;

    //                 }
    //             return $idPeg;

    // }


    // function getLastSKPDByIdPegawai()
    // {
    // 	$id_peg  = $this->session->userdata('id_peg');

    // 	$sql="SELECT skpd FROM simpeg_manado.pegawai WHERE id_peg='$id_peg' ";

    // 	$query    = $this->db->query($sql);

    // 	if($query->num_rows() > 0)
    // 	{
    // 		$row    			= $query->row();
    // 		$skpd        		= $row->skpd;			
    // 	}
    // 	else
    // 	{
    // 		$skpd           = NULL;	
    // 	}		

    // 	return $skpd;
    // }

    function _extract_numbers($string)
    {
        preg_match_all('/([\d]+)/', $string, $match);
        return $match[0];
    }

    public function getAllWithOrder($tableName, $orderBy = 'created_date', $whatType = 'desc')
    {
        $this->db->select('*')
        // ->where('id !=', 0)
        // ->where('flag_active', 1)
        ->order_by($orderBy, $whatType)
        ->from($tableName);
        return $this->db->get()->result_array(); 
    }

    public function getDataDok($tableName, $id_peg)
    {
        $this->db->select('count(id) as total')
        ->where('id_pegawai',$id_peg)
        ->where_in('flag_active', [1,2])
        ->where_in('status', [1,2])
        ->from($tableName);
        return $this->db->get()->row_array(); 
    }


    public function getDataPdmBerkas($tableName, $orderBy = 'created_date', $whatType = 'desc', $jberkas)
    {
        $this->db->select('*')
        // ->where('id !=', 0)
        // ->where('flag_active', 1)
        ->where('id_m_user', $this->general_library->getId())
        ->where('jenis_berkas', $jberkas)
        ->order_by($orderBy, $whatType)
        ->limit(1)
        ->from($tableName);
        return $this->db->get()->result_array(); 
    }

    public function getOne($tableName, $fieldName, $fieldValue)
    {
        $this->db->select('*')
        ->from($tableName)
        ->where($fieldName, $fieldValue);
        return $this->db->get()->row_array();
    }

    public function doUpload()
	{

        $this->db->trans_begin();
        if($_FILES){         
        $id_dok = $this->input->post('id_dokumen');
        $create_nama_file =  $this->prosesName($id_dok);
       
		// cek file size apa diperbolehkan		
		// $cekFile	= $this->isAllowSize($_FILES['file'], $id_dok);
		// $response   = $cekFile['response'];
		// if (!$response) {
        //         $res = array('msg' => $cekFile['pesan'], 'success' => false);
        //         return $res;
		// }

        if($this->input->post('id_dokumen') == 20){
        $cekNomorSttp = $this->db->select('*')
                                        ->from('db_pegawai.pegdiklat a')
                                        ->where('a.flag_active', 1)
                                        ->where_in('a.status', [1,2])
                                        ->where('id_pegawai', $this->input->post('id_pegawai'))
                                        ->where('nosttpp', $this->input->post('diklat_no_sttpp'))
                                        ->get()->result_array();
        if($cekNomorSttp){
         $res = array('msg' => 'Nomor Sertifikat sudah pernah diinput', 'success' => false);
         return $res;
        } 
        }
       

        $target_dir = null;
        if($this->input->post('id_dokumen') == 4){
            $target_dir						= './arsipelektronik/';
        } else if($this->input->post('id_dokumen') == 7){
            $target_dir						= './arsipgjberkala/';
        } else if($this->input->post('id_dokumen') == 5){
            $target_dir						= './arsipskp/';
        } else if($this->input->post('id_dokumen') == 20){
            $target_dir						= './arsipdiklat/';
        } else if($this->input->post('id_dokumen') == 8){
            $target_dir						= './arsipjabatan/';
        } else if($this->input->post('id_dokumen') == 17){
            $target_dir						= './arsipcuti/';
        } else if($this->input->post('id_dokumen') == 6){
            $target_dir						= './arsippendidikan/';
        } else if($this->input->post('id_dokumen') == 2){
            $target_dir						= './arsipberkaspns/';
        } else if($this->input->post('id_dokumen') == 41){
            $target_dir						= './arsipsumpah/';
        } else if($this->input->post('id_dokumen') == 18){
            $target_dir						= './arsipdisiplin/';
        } else if($this->input->post('jenis_organisasi')){
            $target_dir						= './arsiporganisasi/';
        } else if($this->input->post('pegpenghargaan')){
            $target_dir						= './arsippenghargaan/';
        } else if($this->input->post('jenispenugasan')){
            $target_dir						= './arsippenugasan/';
        }     

        // dd($this->input->post());

        // else {
        //     $target_dir						= './uploads/';
        // }

		$random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $filename = str_replace(' ', '', $random_number.$create_nama_file);
        $nama_file =  $filename;

		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = '*';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE; 
        $config['file_name']            = "$nama_file.pdf";


		$this->load->library('upload', $config);

		// if (!file_exists($target_dir)) {
		// 	mkdir($target_dir, 0777);
		// }

		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());
			// $data['token']    = $this->security->get_csrf_hash();
            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'eror' => $data['error']);
            return $res;

		} else {
			$dataFile 			= $this->upload->data();
            // dd($dataFile);
            // $base64 = $this->fileToBase64($dataFile['full_path']);

            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);

            // if($this->input->post('id_dokumen') != 18) {
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$dataFile['file_name'],
            //     'docfile'  => $base64
            // ]);
            // }

            

            $dataFile['nama_file'] =  "$nama_file.pdf";
            $dataFile['base64'] =  $base64;
			$result		        = $this->insertUpload($dataFile);
            
            // if($tableName == "db_pegawai.pegpangkat"){
            //     $path = './arsipelektronik/'.$file;
            // } else if($tableName == "db_pegawai.peggajiberkala"){
            //     $path = './arsipgjberkala/'.$file;
            // } else if($tableName == "db_pegawai.pegpendidikan"){
            //     $path = './arsippendidikan/'.$file;
            // } else if($tableName == "db_pegawai.pegjabatan"){
            //     $path = './arsipjabatan/'.$file;
            // } else if($tableName == "db_pegawai.pegdiklat"){
            //     $path = './arsipdiklat/'.$file;
            // } else if($tableName == "db_pegawai.pegorganisasi"){
            //     $path = null;
            // } else if($tableName == "db_pegawai.pegpenghargaan"){
            //     $path = null;
            // } else if($tableName == "db_pegawai.pegsumpah"){
            //     $path = null;
            // } else if($tableName == "db_pegawai.pegkeluarga"){
            //     $path = null;
            // } else if($tableName == "db_pegawai.pegdatalain"){
            //     $path = null;
            // } else if($tableName == "db_pegawai.pegcuti"){
            //     $path = './arsipcuti/'.$file;
            // } else if($tableName == "db_pegawai.pegskp"){
            //     $path = './arsipskp/'.$file;
            // } else if($tableName == "db_pegawai.pegassesment"){
            //     $path = './arsipassesment/'.$file;
            // } else if($tableName == "db_pegawai.pegarsip"){
            //     $path = './arsiplain/'.$file;
            // }

        
            // if($target_dir != null){
            //     unlink($target_dir."$nama_file.pdf");
            // }

            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
   
		}
        
    } else {
        $dataPost = $this->input->post();
        if($this->input->post('jenis_organisasi')){
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
            $dataPost['status']      = 2;
            $dataPost['tanggal_verif']      = date('Y-m-d H:i:s');
            $dataPost['id_m_user_verif']      = $this->general_library->getId();
            }
            $result = $this->insert('db_pegawai.pegorganisasi',$dataPost);
        } else if($this->input->post('nm_pegpenghargaan')){
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataPost['status']      = 2;
                $dataPost['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataPost['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->insert('db_pegawai.pegpenghargaan',$dataPost);
        } else if($this->input->post('hubkel')){
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
            $dataPost['status']      = 2;
            $dataPost['tanggal_verif']      = date('Y-m-d H:i:s');
            $dataPost['id_m_user_verif']      = $this->general_library->getId();
            }
            $result = $this->insert('db_pegawai.pegkeluarga',$dataPost);
            
        } else if($this->input->post('jenispenugasan')){
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataPost['status']      = 2;
                $dataPost['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataPost['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->insert('db_pegawai.pegdatalain',$dataPost);
        } else if($this->input->post('sumpahpeg')){
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataPost['status']      = 2;
                $dataPost['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataPost['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->insert('db_pegawai.pegsumpah',$dataPost);
        } 
        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
      
    }
    
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

    function fileToBase64($pathfile){
        if(file_exists($pathfile)){
            $type = pathinfo($pathfile, PATHINFO_EXTENSION);
            $data = file_get_contents($pathfile);
            // $base64 = 'data:image/jpeg;base64,' . base64_encode($data);
            $base64 = 'data:file/' . $type . ';base64,' . base64_encode($data);
            return $base64;
        } 
        return null;
    }
    

    public function doUploadAssesment()
	{

        $this->db->trans_begin();
            
        // $target_dir						= './arsipassesment/';
        
		
		// $config['upload_path']          = $target_dir;
		// $config['allowed_types']        = 'pdf';
		// $config['encrypt_name']			= FALSE;
		// $config['overwrite']			= TRUE;
		// $config['detect_mime']			= TRUE;

		// $this->load->library('upload', $config);

	
		// // coba upload file		
		// if (!$this->upload->do_upload('file')) {

		// 	$data['error']    = strip_tags($this->upload->display_errors());
		// 	$data['token']    = $this->security->get_csrf_hash();
        //     $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        //     return $res;
		// } else {
		// 	$dataFile 			= $this->upload->data();

        //     $file_tmp = $_FILES['file']['tmp_name'];
        //     $data_file = file_get_contents($file_tmp);
        //     $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
        //     $path = substr($target_dir,2);
        //     $res = $this->dokumenlib->setDokumenWs('POST',[
        //         'username' => $this->general_library->getUsername(),
        //         'password' => $this->general_library->getPassword(),
        //         'filename' => $path.$dataFile['file_name'],
        //         'docfile'  => $base64
        //     ]);

        //     $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
        //     $dataInsert['nm_assesment']      = $this->input->post('nm_assesment');
        //     $dataInsert['gambarsk']         = $dataFile['file_name'];
        //     $dataInsert['created_by']      = $this->general_library->getId();
        //     $dataInsert['updated_by']      = $this->general_library->getId();
        //     if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
        //         $dataInsert['status']      = 2;
        //         $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
        //         $dataInsert['id_m_user_verif']      = $this->general_library->getId();
        //         }
        //     $result = $this->db->insert('db_pegawai.pegassesment', $dataInsert);

        //     if($target_dir != null){
        //         unlink($target_dir.$dataFile['file_name']);
        //     }

        //     $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
   
		// }

            $tahun = explode('-', $this->input->post('assesment_tglmulai'));
            $tahun = $tahun[0];

            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['nilai_assesment']      = $this->input->post('nilai_assesment');
            $dataInsert['tahun']      = $tahun;
            $dataInsert['tgl_mulaiberlaku']      = $this->input->post('assesment_tglmulai');
            $dataInsert['tgl_selesaiberlaku']      = $this->input->post('assesment_tglselesai');
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['updated_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->db->insert('db_pegawai.pegassesment', $dataInsert);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}


    public function doUploadTk()
	{

        $this->db->trans_begin();
            
        $target_dir						= './arsiptimkerja/';
        
        $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $filename = str_replace(' ', '', $random_number.$_FILES['file']['name']);

		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = 'pdf';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE;
        $config['file_name']            = "$filename";

		$this->load->library('upload', $config);
      
	    
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());
			$data['token']    = $this->security->get_csrf_hash();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
            return $res;
		} else {
			$dataFile 			= $this->upload->data();
           
            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);

            $tglsk_timkerja = date("Y-m-d", strtotime($this->input->post('tglsk_timkerja')));

            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['nm_timkerja']      = $this->input->post('nm_timkerja');
            $dataInsert['jabatan']      = $this->input->post('jabatan');
            $dataInsert['lingkup_timkerja']      = $this->input->post('lingkup_timkerja');
            $dataInsert['gambarsk']         = $filename;
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['updated_by']      = $this->general_library->getId();
            // $dataInsert['flag_lingkup_baru']      = 1;
             $dataInsert['tglsk_timkerja']      =  $tglsk_timkerja;
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->db->insert('db_pegawai.pegtimkerja', $dataInsert);

            // if($target_dir != null){
            //     unlink($target_dir.$dataFile['file_name']);
            // }

            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
   
		}

         
        
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

    public function doUploadKeluarga()
	{

        $this->db->trans_begin();
            

        if($_FILES['file']['name'] != ""){
            $target_dir						= './arsipkeluarga/';
        
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = str_replace(' ', '', $random_number.$_FILES['file']['name']);
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = "$filename";
    
            $this->load->library('upload', $config);
          
            // coba upload file		
            if (!$this->upload->do_upload('file')) {
    
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                $dataFile 			= $this->upload->data();
               
                $file_tmp = $_FILES['file']['tmp_name'];
                $data_file = file_get_contents($file_tmp);
                $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
                $path = substr($target_dir,2);
               
    
                $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
                $dataInsert['hubkel']      = $this->input->post('hubkel');
                $dataInsert['namakel']      = $this->input->post('namakel');
                $dataInsert['tptlahir']      = $this->input->post('tptlahir');
                $dataInsert['tgllahir']      = $this->input->post('tgllahir');
                $dataInsert['pendidikan']      = $this->input->post('pendidikan');
                $dataInsert['pekerjaan']      = $this->input->post('pekerjaan');
    
                 if($this->input->post('hubkel') == 20 || $this->input->post('hubkel') || 30){
                    $dataInsert['pasangan_ke']      = $this->input->post('pasangan_ke');
                    $dataInsert['tglnikah']      = $this->input->post('tglnikah');
                    $dataInsert['gambarsk']         = $filename;
                 }
    
                 if($this->input->post('hubkel') == 40){
                    $dataInsert['statusanak']      = $this->input->post('statusanak');
                    $dataInsert['nama_ortu_anak']      = $this->input->post('nama_ortu_anak');
                    $dataInsert['gambarsk']         = $filename;
                 }
                
    
                $dataInsert['created_by']      = $this->general_library->getId();
                $dataInsert['updated_by']      = $this->general_library->getId();
                
                if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                    $dataInsert['status']      = 2;
                    $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                    $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                    }
                $result = $this->db->insert('db_pegawai.pegkeluarga', $dataInsert);
    
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
       
            }
        } else {
            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['hubkel']      = $this->input->post('hubkel');
            $dataInsert['namakel']      = $this->input->post('namakel');
            $dataInsert['tptlahir']      = $this->input->post('tptlahir');
            $dataInsert['tgllahir']      = $this->input->post('tgllahir');
            $dataInsert['pendidikan']      = $this->input->post('pendidikan');
            $dataInsert['pekerjaan']      = $this->input->post('pekerjaan');
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['updated_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            }
            $result = $this->db->insert('db_pegawai.pegkeluarga', $dataInsert);

            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        }
       

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

    public function doUploadInovasi()
	{

        $this->db->trans_begin();
            
        $target_dir						= './arsipinovasi/';
        
        $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $filename = str_replace(' ', '', $random_number.$_FILES['file']['name']);
		
		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = 'pdf';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE;
        $config['file_name']            = "$filename";
        

       
		$this->load->library('upload', $config);
      
	
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());
			$data['token']    = $this->security->get_csrf_hash();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
            return $res;
		} else {
			$dataFile 			= $this->upload->data();
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            
            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);

            

            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['nm_inovasi']      = $this->input->post('nm_inovasi');
            $dataInsert['kriteria_inovasi']      = $this->input->post('kriteria_inovasi');
            $dataInsert['gambarsk']         = $filename;
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['updated_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->db->insert('db_pegawai.peginovasi', $dataInsert);

            // if($target_dir != null){
            //     unlink($target_dir.$dataFile['file_name']);
            // }

            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
   
		}

         
        
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

    public function doUploadSk()
	{

      
        $this->db->trans_begin();
            
        $target_dir						= './arsipsosialkultural/';
        
		
		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = 'pdf';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE;

		$this->load->library('upload', $config);
      
	
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());
			$data['token']    = $this->security->get_csrf_hash();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
            return $res;
		} else {
			$dataFile 			= $this->upload->data();

            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $this->general_library->getId().$random_number.$dataFile['file_name'];
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);

           

            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['nm_timkerja']      = $this->input->post('nm_timkerja');
            $dataInsert['jabatan']      = $this->input->post('jabatan');
            $dataInsert['lingkup_timkerja']      = $this->input->post('lingkup_timkerja');
            $dataInsert['gambarsk']         = $filename;
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['updated_by']      = $this->general_library->getId();
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->db->insert('db_pegawai.pegtimkerja', $dataInsert);

            // if($target_dir != null){
            //     unlink($target_dir.$dataFile['file_name']);
            // }

            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
   
		}

         
        
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}


    public function doUploadArsipLainnya()
	{

        $this->db->trans_begin();
        $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $nama_dok =  str_replace(' ', '', $_FILES['file']['name']);
        $filename = date('Y')."_".$this->general_library->getId().$random_number."ArsipLain.pdf";
        $target_dir						= './arsiplain/';
        		
		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = '*';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE;
        $config['file_name']            = $filename;
		$this->load->library('upload', $config);

		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());
			$data['token']    = $this->security->get_csrf_hash();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
            return $res;
	
		} else {
			$dataFile 			= $this->upload->data();
            $file_tmp = $_FILES['file']['tmp_name'];
            
            $data_file = file_get_contents($file_tmp);
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path. $filename,
            //     'docfile'  => $base64
            // ]);

             $cekArsip = $this->db->select('*')
                                        ->from('db_pegawai.pegarsip a')
                                        ->where('a.flag_active', 1)
                                        ->where('id_pegawai', $this->input->post('id_pegawai'))
                                        ->where('id_dokumen', $this->input->post('jenis_arsip'))
                                        ->limit(1)
                                        ->order_by('a.id','desc')
                                        ->get()->result_array();

            if($cekArsip) {
            if($this->input->post('jenis_arsip') == 11 || $this->input->post('jenis_arsip') == 73){
            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['id_dokumen']      = $this->input->post('jenis_arsip');
            $dataInsert['gambarsk']         = $filename;
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['tahun']      = $this->input->post('arsip_tahun');
            $dataInsert['status']      = 2;
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->db->insert('db_pegawai.pegarsip', $dataInsert);
            } else {
            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['id_dokumen']      = $this->input->post('jenis_arsip');
            $dataInsert['gambarsk']         = $filename;
            $this->db->where('id', $cekArsip[0]['id'])
                ->update('db_pegawai.pegarsip', $dataInsert);

            }
            } else {
            $dataInsert['id_pegawai']     = $this->input->post('id_pegawai');
            $dataInsert['id_dokumen']      = $this->input->post('jenis_arsip');
            $dataInsert['gambarsk']         = $filename;
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['updated_by']      = $this->general_library->getId();
            $dataInsert['status']      = 2;
            if($this->general_library->isProgrammer() || $this->general_library->isAdminAplikasi()){
                $dataInsert['status']      = 2;
                $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
                $dataInsert['id_m_user_verif']      = $this->general_library->getId();
                }
            $result = $this->db->insert('db_pegawai.pegarsip', $dataInsert);
            }

 

            // if($target_dir != null){
            //     unlink($target_dir.$dataFile['file_name']);
            // }
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
   
		}
        
     
    
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

    function _isAdaNIP($string)
	{
		$number = $this->_extract_numbers($string);
		$cek  = 0;
		foreach ($number as $value) {
			if (strlen($value) == 18) {
				$cek |= TRUE;
			} else {
				$cek |= FALSE;
			}
		}

		return boolval($cek);
	}

    function _isAdaNIPSaya($string)
	{


		$user_id  = $this->general_library->getUserName();

		$number = $this->_extract_numbers($string);
		$cek  = 0;
		foreach ($number as $value) {
			if ($value == $user_id) {
				$cek |= TRUE;
			} else {
				$cek |= FALSE;
			}
		}

		return boolval($cek);
	}

    function _getNip($string)
	{
		$number = $this->_extract_numbers($string);
		$r      = 0;
		foreach ($number as $value) {
			if (strlen($value) == 18) {
				$r  = $value;
			}
		}

		return $r;
	}

    function prosesName($id_dok)
    {
       
        
        $query = $this->db->select('*')
        ->from('db_siladen.dokumen a')
        ->where('a.id_dokumen', $id_dok)
        ->get()->row_array();
        
        $name = null;
        if($query){
            $format = $query['format'];
            $nip = $this->general_library->getUserName();
        if($id_dok == 4){
            $pangkat = $this->input->post('pangkat');
            $name = str_replace("NIP",$nip,$format);
            $name = str_replace("KODE",$pangkat,$name);
        } else if($id_dok == 7){
            if($this->input->post('tmt_gaji_berkala')){
                $date = $this->input->post('tmt_gaji_berkala');
                $tahun = explode('-', $date);
                $tahun = $tahun[2];
            } else {
                $tahun = date('Y');
            }
          
            $name = str_replace("NIP",$nip,$format);
            $name = str_replace("TAHUN",$tahun,$name);
        } else if($id_dok == 6){
            $tkt_pendidikan = $this->input->post('pendidikan_tingkat');
            if($tkt_pendidikan == "0000"){
                $kode = "05";
            } else if($tkt_pendidikan == "1000"){
                $kode = "10";
            } else if($tkt_pendidikan == "2000"){
                $kode = "15";
            } else if($tkt_pendidikan == "3000"){
                $kode = "20";
            } else if($tkt_pendidikan == "4000"){
                $kode = "25";
            } else if($tkt_pendidikan == "5000"){
                $kode = "30";
            } else if($tkt_pendidikan == "6000"){
                $kode = "35";
            } else if($tkt_pendidikan == "7000"){
                $kode = "40";
            } else if($tkt_pendidikan == "8000"){
                $kode = "45";
            } else if($tkt_pendidikan == "9000"){
                $kode = "50";
            } else {
                $kode = "99";
            }
            
            $name = str_replace("NIP",$nip,$format);
            $name = str_replace("KODE",$kode,$name);
        } else if($id_dok == 8){
            $date = $this->input->post('jabatan_tmt');
            $tahun = explode('-', $date);
            $tahun = $tahun[2];
            $name = str_replace("NIP",$nip,$format);
            $name = str_replace("TAHUN",$tahun,$name);
        } else if($id_dok == 20){
            $name = str_replace("NIP",$nip,$format);
        } else if($id_dok == 5){
            $tahun = $this->input->post('skp_tahun');
            $name = str_replace("NIP",$nip,$format);
            $name = str_replace("TAHUN",$tahun,$name);
        }  else if($id_dok == 17){
            $date = $this->input->post('cuti_tglmulai');
            $tahun = explode('-', $date);
            $tahun = $tahun[0];
            $name = str_replace("NIP",$nip,$format);
            $name = str_replace("TAHUN",$this->input->post('cuti_tglmulai'),$name);
            
        }  else if($id_dok == 2){
            $jenissk = $this->input->post('jenissk');
            if($jenissk == 1){
                $name = "SK_CPNS_".$nip;
            } else if($jenissk){
                $name = "SK_PNS_".$nip;
            }
        }  else if($id_dok == 41){
                $name = "SUMJAN_".$nip;
        } else if($id_dok == 49){
                $name = "PENGHARGAAN_".$nip;
        } else if($id_dok == 18){
            $name = "HD_".$nip;
        } else {
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $name = $random_number."_dokumenpegawai"; 
        } 
       } else {
        // $name = $_FILES['file']['name'];
        $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $name = $random_number."_dokumenpegawai";
       }
    return $name;
    }


    public function getJenisLayanan()
    {
        $this->db->select('*')
        ->where('flag_active', 1)
        ->order_by('nama_layanan')
        ->from('m_layanan');
        return $this->db->get()->result_array(); 
    }

    public function insertUsulLayanan(){
     
        $this->db->trans_begin();
        $nip = $this->general_library->getUserName();
        $tanggal_usul = $this->input->post('tanggal_mulai');

        // dd($_FILES['surat_keterangan']);
    

        if($_FILES){
        if($this->input->post('jenis_layanan') == 3){
            $nama_file = "pengantar_$nip"."_$tanggal_usul";
            $target_dir						= './dokumen_layanan/cuti/' . $this->general_library->getUserName();
            // $target_dir						= './siladen/dokumen_layanan/cuti/' . $this->general_library->getUserName();
        } else {
            $nama_file = "pengantar_$nip"."_$tanggal_usul";
            $target_dir						= './dokumen_layanan/' . $this->general_library->getUserName();
            // $target_dir						= '../siladen/dokumen_layanan/' . $this->general_library->getUserName();
        } 

        $config['upload_path']          = $target_dir;
		$config['allowed_types']        = 'pdf';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE;
        // $config['file_name']            = "$nama_file.pdf";

        if (!file_exists($target_dir)) {
			mkdir($target_dir, 0777);
		}
        

		$this->load->library('upload', $config);
        $nama_file = [];
        $jumlah_berkas = count($_FILES['berkas']['name']);
        for($i = 0; $i < $jumlah_berkas;$i++)
		{
            if(!empty($_FILES['berkas']['name'][$i])){
 
				$_FILES['file']['name'] = $_FILES['berkas']['name'][$i];
                // $nama_file[] = $_FILES['berkas']['name'][$i];
                
				$_FILES['file']['type'] = $_FILES['berkas']['type'][$i];
				$_FILES['file']['tmp_name'] = $_FILES['berkas']['tmp_name'][$i];
				$_FILES['file']['error'] = $_FILES['berkas']['error'][$i];
				$_FILES['file']['size'] = $_FILES['berkas']['size'][$i];
	   
				if(!$this->upload->do_upload('file')){
                    $res = array('msg' => 'Data gagal disimpan', 'error' => $this->upload->display_errors(), 'success' => false);
                    return $res;
					// $uploadData = $this->upload->data();
					// $data['nama_berkas'] = $uploadData['file_name'];
					// $data['keterangan_berkas'] = $keterangan_berkas[$i];
					// $data['tipe_berkas'] = $uploadData['file_ext'];
					// $data['ukuran_berkas'] = $uploadData['file_size'];
					// $this->db->insert('tb_berkas',$data);
				} else {
                    $uploadData = $this->upload->data();
					$data['nama_berkas'] = $uploadData['file_name'];
                    $nama_file[] = $data['nama_berkas'];
					$data['tipe_berkas'] = $uploadData['file_ext'];
					$data['ukuran_berkas'] = $uploadData['file_size'];
                }
                
			}
          
           
		}
        

       
			$dataFile 			= $this->upload->data();
            $dataUsul['nomor_usul']     = $this->input->post('nomor_usul');
            $dataUsul['tanggal_usul']      = $this->input->post('tanggal_usul');
            $dataUsul['unit_organisasi']     =$this->general_library->getUnitKerjaPegawai();
            $dataUsul['jenis_layanan']      = $this->input->post('jenis_layanan');
            if($this->input->post('jenis_layanan') == 3){
            $dataUsul['file_pengantar']      = $nama_file[0];
            if(isset($nama_file[1])){
                $dataUsul['surat_keterangan']      = $nama_file[1];
            }
           
            } else  {
            $dataUsul['file_pengantar']      = $nama_file[0];
            }
           
            $dataUsul['usul_by']      = $this->general_library->getId();
            $this->db->insert('db_siladen.usul_layanan', $dataUsul);
            $id_usul =  $this->db->insert_id();
          
            if($this->input->post('jenis_layanan') == 3){
                // dd($nama_file[0]);
            $datacuti['id_usul']     = $id_usul;
            // $datacuti['nomor_usul']     = $this->input->post('nomor_usul');
            // $datacuti['tanggal_usul']      = $this->input->post('tanggal_usul');

            // $datacuti['lama_cuti']      = $this->input->post('lama_cuti');
            // $datacuti['tahun1']      = $this->input->post('tahun1');
            // $datacuti['tahun2']      = $this->input->post('tahun2');
            // $datacuti['tahun3']      = $this->input->post('tahun3');
            // $datacuti['jenis_lama_cuti']      = $this->input->post('jenis_lama_cuti');
            // $datacuti['tanggal_mulai']      = $this->input->post('tanggal_mulai');
            // $datacuti['tanggal_selesai']      = $this->input->post('tanggal_selesai');
            // $datacuti['jenis_cuti']      = $this->input->post('jenis_cuti');
            $datacuti['file_pengantar']      = $nama_file[0];
            if(isset($nama_file[1])){
                $datacuti['surat_keterangan']      = $nama_file[1];
            }
           
            $datacuti['id_user']      = $this->general_library->getId();
            $datacuti['created_by']      = $this->general_library->getId();
            $this->db->insert('db_siladen.t_cuti', $datacuti);
            } 
            // else {
            // $datacuti['id_usul']     = $id_usul;
            // $datacuti['file_pengantar']      = $nama_file[0];
            // $datacuti['id_user']      = $this->general_library->getId();
            // $datacuti['created_by']      = $this->general_library->getId();
            // $this->db->insert('db_siladen.t_perbaikan_data_pegawai', $datacuti);
            // }
        
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
           
		
        } else {
            $dataUsul['nomor_usul']     = $this->input->post('nomor_usul');
            $dataUsul['tanggal_usul']      = $this->input->post('tanggal_usul');
            $dataUsul['unit_organisasi']     =$this->general_library->getUnitKerjaPegawai();
            $dataUsul['jenis_layanan']      = $this->input->post('jenis_layanan');
            $dataUsul['file_pengantar']      = "";
            $dataUsul['usul_by']      = $this->general_library->getId();
            $this->db->insert('db_siladen.usul_layanan', $dataUsul);
            $id_usul =  $this->db->insert_id();
          
            if($this->input->post('jenis_layanan') == 12){
                $dataPerbaikan['id_usul']     = $id_usul;
                $dataPerbaikan['keterangan_perbaikan']      = $this->input->post('keterangan_perbaikan');
                $dataPerbaikan['created_by']      = $this->general_library->getId();
                $dataPerbaikan['id_user']      = $this->general_library->getId();
                $this->db->insert('db_siladen.t_perbaikan_data_pegawai', $dataPerbaikan);
            }
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true); 
        }

        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
        }
        return $res;

       
    }


    function getListUsulLayanan($id_peg){

        // if($id == 3){
        //     return $this->db->select('g.nm_cuti,c.status,c.jenis_layanan,c.id_usul,f.status_verif,c.usul_status,e.nama,c.tanggal_usul,d.lama_cuti,d.tanggal_mulai,d.tanggal_selesai,c.file_pengantar')
        //     ->from('m_user a')
        //     ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
        //     ->join('db_siladen.usul_layanan c', 'a.id = c.usul_by')
        //     ->join('db_siladen.t_cuti d', 'c.id_usul = d.id_usul')
        //     ->join('db_siladen.jenis_layanan e', 'c.jenis_layanan = e.kode')
        //     ->join('m_status_verif f', 'c.status = f.id')
        //     ->join('db_siladen.m_cuti g', 'g.id_cuti = d.jenis_cuti')
        //     // ->where('c.jenis_layanan', $id)
        //     ->where('b.id_peg', $id_peg)
        //     ->where('c.flag_active', 1)
        //     ->order_by('c.id_usul','desc')
        //     ->get()->result_array();
        // } else {
            return $this->db->select('c.status,c.jenis_layanan,c.id_usul,f.status_verif,c.usul_status,e.nama,c.tanggal_usul,c.file_pengantar')
            ->from('m_user a')
            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
            ->join('db_siladen.usul_layanan c', 'a.id = c.usul_by')
            // ->join('db_siladen.t_perbaikan_data_pegawai d', 'c.id_usul = d.id_usul')
            ->join('db_siladen.jenis_layanan e', 'c.jenis_layanan = e.kode')
            ->join('db_efort.m_status_verif f', 'c.status = f.id')
            // ->where('c.jenis_layanan', $id)
            ->where('b.id_peg', $id_peg)
            ->where('c.flag_active', 1)
            ->order_by('c.id_usul','desc')
            ->get()->result_array();
        // }

    }


    function getAllUsulLayananOld(){
        // return $this->db->select('f.nm_unitkerja,b.nama as nama_pegawai,c.id_usul,e.nama as nama_layanan,c.tanggal_usul,d.lama_cuti,d.tanggal_mulai,d.tanggal_selesai,c.file_pengantar,a.username as nip')
        return $this->db->select('*')

                        ->from('m_user a')
                        ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                        ->join('db_siladen.usul_layanan c', 'a.id = c.usul_by')
                        // ->join('db_siladen.nominatif_usul d', 'c.id_usul = d.id_usul')
                        // ->join('db_siladen.jenis_layanan e', 'c.jenis_layanan = e.kode')
                        ->join('db_pegawai.unitkerja f', 'b.skpd = f.id_unitkerja')
                        ->where('c.jenis_layanan', 3)
                        ->order_by('c.id_usul', 'desc')
                        ->get()->result_array();
    }

    function getAllUsulLayanan(){
        return $this->db->select('f.nm_unitkerja,b.nama as nama_pegawai,c.*')
                        ->from('m_user a')
                        ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                        ->join('t_layanan c', 'a.id = c.id_m_user')
                        ->join('db_pegawai.unitkerja f', 'b.skpd = f.id_unitkerja')
                        ->order_by('c.id', 'desc')
                        ->get()->result_array();
    }

    
        
    function getDataUsulLayanan($id_usul,$jenis_layanan){
        // if($jenis_layanan == 3){
        //     return $this->db->select('c.surat_keterangan,d.jenis_lama_cuti,d.jenis_cuti,d.nomor_surat,d.tanggal_surat,
        //     j.nm_cuti,b.gelar1,b.gelar2,c.status,b.id_peg,c.jenis_layanan, b.nik, i.nm_agama,
        //     h.nm_unitkerja,g.nama_jabatan,f.nm_pangkat,b.nama as nama_pegawai, b.tptlahir, b.tgllahir,
        //     c.id_usul,e.nama as nama_layanan,c.tanggal_usul,d.lama_cuti,d.tanggal_mulai,d.tanggal_selesai,
        //     c.file_pengantar,a.username as nip, b.statuspeg, b.fotopeg, b.nipbaru_ws, b.tmtpangkat, b.tmtjabatan,
        //     a.id as id_m_user, b.jk, b.alamat')
        //     ->from('m_user a')
        //     ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
        //     ->join('db_siladen.usul_layanan c', 'a.id = c.usul_by')
        //     ->join('db_siladen.t_cuti d', 'c.id_usul = d.id_usul')
        //     ->join('db_siladen.jenis_layanan e', 'c.jenis_layanan = e.kode')
        //     ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
        //     ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
        //     ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
        //     ->join('db_siladen.m_cuti j', 'd.jenis_cuti = j.id_cuti')
        //     ->join('db_pegawai.agama i', 'b.agama = id_agama')
        //     ->where('c.id_usul', $id_usul)
        //     ->get()->result_array();
        // } else {
        //     return $this->db->select('c.surat_keterangan,
        //     b.gelar1,b.gelar2,c.status,b.id_peg,c.jenis_layanan, b.nik, i.nm_agama,
        //     h.nm_unitkerja,g.nama_jabatan,f.nm_pangkat,b.nama as nama_pegawai, b.tptlahir, b.tgllahir,
        //     c.id_usul,e.nama as nama_layanan,c.tanggal_usul,
        //     c.file_pengantar,a.username as nip, b.statuspeg, b.fotopeg, b.nipbaru_ws, b.tmtpangkat, b.tmtjabatan,
        //     a.id as id_m_user, b.jk, b.alamat, j.id_unitkerjamaster,j.nm_unitkerjamaster,c.tanggal_surat,c.nomor_surat')
        //     ->from('m_user a')
        //     ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
        //     ->join('db_siladen.usul_layanan c', 'a.id = c.usul_by')
        //     // ->join('db_siladen.t_perbaikan_data_pegawai d', 'c.id_usul = d.id_usul')
        //     ->join('db_siladen.jenis_layanan e', 'c.jenis_layanan = e.kode')
        //     ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
        //     ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
        //     ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
        //     ->join('db_pegawai.agama i', 'b.agama = id_agama')
        //     ->join('db_pegawai.unitkerjamaster j', 'h.id_unitkerjamaster = j.id_unitkerjamaster')
        //     ->where('c.id_usul', $id_usul)
        //     ->get()->result_array();
        // }

        // return $this->db->select('*,c.id as id_usul')
        // ->from('m_user a')
        // ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
        // ->join('t_layanan c', 'a.id = c.id_m_user')
        // ->join('m_layanan d', 'c.id_m_layanan = d.id')
        // ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
        // ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
        // ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
        // ->join('db_pegawai.agama i', 'b.agama = id_agama')
        // ->join('db_pegawai.unitkerjamaster j', 'h.id_unitkerjamaster = j.id_unitkerjamaster')
        // ->where('c.id', $id_usul)
        // ->get()->result_array();

        return $this->db->select('c.surat_keterangan,
        b.gelar1,b.gelar2,c.status,b.id_peg,c.jenis_layanan, b.nik, i.nm_agama,
        h.nm_unitkerja,g.nama_jabatan,f.nm_pangkat,b.nama as nama_pegawai, b.tptlahir, b.tgllahir,
        c.id_usul,e.nama as nama_layanan,c.tanggal_usul,
        c.file_pengantar,a.username as nip, b.statuspeg, b.fotopeg, b.nipbaru_ws, b.tmtpangkat, b.tmtjabatan,
        a.id as id_m_user, b.jk, b.alamat, j.id_unitkerjamaster,j.nm_unitkerjamaster,c.tanggal_surat,c.nomor_surat')
        ->from('m_user a')
        ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
        ->join('db_siladen.usul_layanan c', 'a.id = c.usul_by')
        // ->join('db_siladen.t_perbaikan_data_pegawai d', 'c.id_usul = d.id_usul')
        ->join('db_siladen.jenis_layanan e', 'c.jenis_layanan = e.kode')
        ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
        ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
        ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
        ->join('db_pegawai.agama i', 'b.agama = id_agama')
        ->join('db_pegawai.unitkerjamaster j', 'h.id_unitkerjamaster = j.id_unitkerjamaster')
        ->where('c.id_usul', $id_usul)
        ->get()->result_array();

        
        
    }


    public function getFile()
    {      
        $id_peg = $this->input->post('id_peg');
        if($this->input->post('file') == "pangkat"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpangkat as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->order_by('a.tglsk', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "jabatan"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegjabatan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->order_by('a.tglsk', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pendidikan"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpendidikan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->order_by('a.tglijasah', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skcpns"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 1)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skpns"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 2)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "gajiberkala"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.peggajiberkala as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->order_by('a.tmtgajiberkala', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skp"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegskp as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->order_by('a.tahun', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "drp"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 42)
                // ->order_by('a.tahun', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "honor"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 33)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "suket_lain"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 16)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ibel"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 13)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "forlap"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 12)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "diklat"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegdiklat as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->order_by('a.tglsttpp', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "karya_tulis"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 43)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "tubel"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 14)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "mutasi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 23)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "serkom"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 9)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pak"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->where('a.id_dokumen', 11)
                ->limit(1);
                return $this->db->get()->result_array();
        }  else {
         return [''];
        }
        
        
    }

    

    // function getAllUsulLayananAdmin($id){
    //     $this->db->select('c.jenis_layanan,c.status,f.nm_unitkerja,b.nama,b.gelar1,b.gelar2,c.id_usul,e.nama as nama_layanan,c.tanggal_usul,c.file_pengantar,a.username as nip')
    //                     ->from('m_user a')
    //                     ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
    //                     ->join('db_siladen.usul_layanan c', 'a.id = c.usul_by')
    //                     ->join('db_siladen.jenis_layanan e', 'c.jenis_layanan = e.kode')
    //                     ->join('db_pegawai.unitkerja f', 'b.skpd = f.id_unitkerja')
    //                     // ->where('c.jenis_layanan', 3)
    //                     ->where('c.status', $id)
    //                     ->where('c.flag_active', 1)
    //                     ->order_by('c.id_usul', 'desc');

    //     // if(!$this->general_library->isProgrammer() && !$this->general_library->isAdminAplikasi()){
    //     //     $this->db->where_in('e.kode', $this->general_library->listHakAkses());
    //     // }

    //     return $this->db->get()->result_array();
    // }

    function getAllUsulLayananAdmin($id){
            $this->db->select('c.*,f.nm_unitkerja,b.nama,b.gelar1,b.gelar2,e.nama_layanan, c.created_date as tanggal_usul')
            ->from('m_user a')
            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
            ->join('t_layanan c', 'a.id = c.id_m_user')
            ->join('m_layanan e', 'c.id_m_layanan = e.id')
            ->join('db_pegawai.unitkerja f', 'b.skpd = f.id_unitkerja')
            ->where('c.status', $id)
            ->where('c.flag_active', 1)
            ->order_by('c.id', 'desc');
    

        if($this->general_library->isHakAkses('manajemen_talenta')){
            $this->db ->where('c.id_m_layanan', 6);
        } else {
            $this->db ->where('c.id_m_layanan', 99);
        }

        return $this->db->get()->result_array();
    }

    public function submitVerifikasiLayanan(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        
        $this->db->trans_begin();
        $id_usul = $datapost['id_usul'];
        $data["status"] = $datapost["status"];
        $this->db->where('id_usul', $id_usul)
                ->update('db_siladen.usul_layanan', $data);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }


    public function batalVerifikasiLayanan(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        
        $this->db->trans_begin();
        $id_usul = $datapost['id_batal'];
        $data["status"] = 0;
        $this->db->where('id_usul', $id_usul)
                ->update('db_siladen.usul_layanan', $data);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }



    public function submitNomorTglSurat(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        $this->db->trans_begin();
        $id_usul = $datapost['id_usul'];
        $data["nomor_surat"] = $datapost["nomor_surat"];
        $data["tanggal_surat"] = $datapost["tanggal_surat"];

        if( $datapost['jenis_layanan'] == 3){
            $this->db->where('id_usul', $id_usul)
            ->update('db_siladen.t_cuti', $data);
        } else {
            $this->db->where('id_usul', $id_usul)
            ->update('db_siladen.usul_layanan', $data);
        }
        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function getNomorTanggalSurat()
    {      
        $id = $this->input->post('id');
        $this->db->select('*')
            ->from('db_siladen.t_cuti as a')
            ->where('a.id_usul', $id)
            ->limit(1);
            return $this->db->get()->result_array();
    }


    function getDataJabatan($id_unitkerja, $searchTerm = "")
    {        
        $this->db->select('*');
        $this->db->where('id_unitkerja', $id_unitkerja);
        // $this->db->where("nama like '%" . $searchTerm . "%' ");    
        $this->db->order_by('id_unitkerja', 'asc');
        $fetched_records = $this->db->get('db_pegawai.jabatan');
        $datajab = $fetched_records->result_array();
 
        $data = array();
        foreach ($datajab as $jab) {
            $data[] = array("id" => $jab['id_jabatanpeg'], "text" => $jab['nama_jabatan']);
        }
        return $data;
    }

     
function getNamaJabatan(){
    $this->db->select('*')
    ->where_not_in('id_jabatanpeg', ['0000005J001','0000005J002'])
    ->where('flag_active', 1)
    ->group_by('a.nama_jabatan')
    ->from('db_pegawai.jabatan a');
    return $this->db->get()->result_array(); 
}

function getNamaJabatanFungsional(){
    $this->db->select('*')
    ->where_not_in('id_jabatanpeg', ['0000005J001','0000005J002'])
    ->where('flag_active', 1)
     ->where('jenis_jabatan', "JFT")
    ->group_by('a.nama_jabatan')
    ->from('db_pegawai.jabatan a');
    return $this->db->get()->result_array(); 
}

function getJenisJabatan(){
    $this->db->select('*')
    ->where_in('id_jenisjab', ['00','10'])
    // ->where('flag_active', 1)
    ->from('db_pegawai.jenisjab a');
    return $this->db->get()->result_array(); 
}

function getTingkatPendidikan(){
    $this->db->select('*')
    ->where_not_in('id_tktpendidikanb', [2004,2005,2027])
    // ->where('flag_active', 1)
    ->from('db_pegawai.tktpendidikanb a');
    return $this->db->get()->result_array(); 
}

function getNamaJabatanEdit(){
    $this->db->select('*')
    // ->where('id !=', 0)
    // ->where('flag_active', 1)
    ->group_by('a.nama_jabatan')
    ->from('db_pegawai.jabatan a');
    return $this->db->get()->result_array(); 
}


public function delete($fieldName, $fieldValue, $tableName,$file)
{
    $res['code'] = 0;
    $res['message'] = 'ok';
    $res['data'] = null;
   
   
    $this->db->trans_begin();

    if($tableName == "db_pegawai.pegpangkat"){
        $path = './arsipelektronik/'.$file;
    } else if($tableName == "db_pegawai.peggajiberkala"){
        $path = './arsipgjberkala/'.$file;
    } else if($tableName == "db_pegawai.pegpendidikan"){
        $path = './arsippendidikan/'.$file;
    } else if($tableName == "db_pegawai.pegjabatan"){
        $path = './arsipjabatan/'.$file;
    } else if($tableName == "db_pegawai.pegdiklat"){
        $path = './arsipdiklat/'.$file;
    } else if($tableName == "db_pegawai.pegorganisasi"){
        $path = null;
    } else if($tableName == "db_pegawai.pegpenghargaan"){
        $path = null;
    } else if($tableName == "db_pegawai.pegsumpah"){
        $path = null;
    } else if($tableName == "db_pegawai.pegkeluarga"){
        $path = null;
    } else if($tableName == "db_pegawai.pegdatalain"){
        $path = null;
    } else if($tableName == "db_pegawai.pegcuti"){
        $path = './arsipcuti/'.$file;
    } else if($tableName == "db_pegawai.pegskp"){
        $path = './arsipskp/'.$file;
    } else if($tableName == "db_pegawai.pegassesment"){
        $path = './arsipassesment/'.$file;
    } else if($tableName == "db_pegawai.pegarsip"){
        $path = './arsiplain/'.$file;
    } else if($tableName == "db_pegawai.pegtimkerja"){
        $path = './arsiptimkerja/'.$file;
    }

   
    // $path = substr($path,2);

    // $res = $this->dokumenlib->delDokumenWs('POST',[
    //     'username' => $this->general_library->getUsername(),
    //     'password' => $this->general_library->getPassword(),
    //     'filename' => $path
    // ]);
    

    $this->db->where($fieldName, $fieldValue)
         ->update($tableName, ['flag_active' => 0, 'updated_by' => $this->general_library->getId()]);


    if($tableName == "db_pegawai.pegpangkat"){
        $getPangkat = $this->db->select('*')
        ->from('db_pegawai.pegpangkat a')
        ->where('a.id', $fieldValue)
        ->order_by('tmtpangkat', 'desc')
        ->limit(1)
        ->get()->row_array();
 
        $id_peg = $getPangkat['id_pegawai'];
        $this->updatePangkat($id_peg);
    }

    if($tableName == "db_pegawai.pegjabatan"){
        $getJabatan = $this->db->select('*')
        ->from('db_pegawai.pegjabatan a')
        ->where('a.id', $fieldValue)
        ->order_by('tmtjabatan', 'desc')
        ->limit(1)
        ->get()->row_array();

        if($getJabatan['id_siasn']){
            $delete = $this->siasnlib->deleteJabatanByIdRiwayat($getJabatan['id_siasn']);
        }

        // dd($getJabatan['statusjabatan']);

        if($getJabatan['statusjabatan'] == 1){
            $id_peg = $getJabatan['id_pegawai'];
            $this->updateJabatan($id_peg);
    //     $getJabatanOld = $this->db->select('*')
    //     ->from('db_pegawai.pegjabatan a')
    //     ->where('a.id_pegawai', $getJabatan['id_pegawai'])
    //     ->where_in('a.flag_active', [1,2])
    //     ->where_not_in('a.statusjabatan', [2,3])
    //     ->order_by('tmtjabatan', 'desc')
    //     ->limit(1)
    //     ->get()->row_array();

      
    //    if($getJabatanOld){
    //     if($getJabatanOld['id_unitkerja'] != null){
    //         $dataUpdate["skpd"] =  $getJabatanOld['id_unitkerja'];
    //     }
    //     $dataUpdate["tmtjabatan"] =  $getJabatanOld['tmtjabatan'];
    //     $dataUpdate["jabatan"] =   $getJabatanOld['id_jabatan'];
    //     $dataUpdate["jenisjabpeg"] =  $getJabatanOld['jenisjabatan'];
    //     $this->db->where('a.id_peg', $getJabatan['id_pegawai'])
    //             ->update('db_pegawai.pegawai as a', $dataUpdate);
    //    } else {
    //     $dataUpdate2["tmtjabatan"] =  "";
    //     $dataUpdate2["jabatan"] =   0;
    //     $dataUpdate2["jenisjabpeg"] =  0;
    //     $this->db->where('a.id_peg', $getJabatan['id_pegawai'])
    //             ->update('db_pegawai.pegawai as a', $dataUpdate2);
    //    }
    }
           
    }

    if($tableName == "db_pegawai.peggajiberkala"){
        $getBerkala = $this->db->select('*')
        ->from('db_pegawai.peggajiberkala a')
        ->where('a.id', $fieldValue)
        ->limit(1)
        ->get()->row_array();
        $id_peg = $getBerkala['id_pegawai'];
        $this->updateBerkala($id_peg);
    }

    if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
    } else {
    $this->db->trans_commit();
    }
    
    return $res;



}

public function submitVerifikasiDokumen(){
    $res['code'] = 0;
    $res['message'] = 'ok';
    $res['data'] = null;
    $datapost = $this->input->post();
    $this->db->trans_begin();
    $id = $datapost['id'];
    $id_peg = $datapost["id_pegawai"];
    $data["status"] = $datapost["verif"];
    $data["keterangan"] = $datapost["keterangan"];
    $data["tanggal_verif"] = date('Y-m-d h:i:s');
    $data["id_m_user_verif"] = $this->general_library->getId();
    // dd($datapost['tglsttpp']);
    $mydate = $datapost['tglsttpp'];
    $timestamp = strtotime($mydate);
    $tahun = date("Y", $timestamp);
    $bulansertifikat = date("m", $timestamp);
   
    // if($this->general_library->isProgrammer()){
        // dd(base_url($datapost['file_path']));
        $base64 = convertToBase64(($datapost['file_path']));
        $bulan = date('m');
        
        if(!file_exists('assets/bukti_kegiatan/'.date('Y')) && !is_dir('assets/bukti_kegiatan/'.date('Y'))) {
            mkdir('assets/bukti_kegiatan/'.date('Y'), 0777);       
        }

        if(!file_exists('assets/bukti_kegiatan/'.date('Y').'/'.$bulan) && !is_dir('assets/bukti_kegiatan/'.date('Y').'/'.$bulan)) {
            mkdir('assets/bukti_kegiatan/'.date('Y').'/'.$bulan, 0777);       
        }

        $file_name = 'VERIF_PDM_'.$this->general_library->getUserName().'_'.date('Ymdhis').'.jpg';
        $urlFile = 'assets/bukti_kegiatan/'.date('Y').'/'.$bulan.'/'.$file_name;
        // $img = imagegrabscreen();
        // imagepng($im, $urlFile);
        // base64ToFile($base64, $urlFile);
        base64ToFile($base64, $urlFile);

        $peg = $this->db->select('b.id as id_m_user, a.*')
                        ->from('db_pegawai.pegawai a')
                        ->join('m_user b', 'a.nipbaru_ws = b.username')
                        ->where('b.flag_active', 1)
                        ->where('a.id_peg', $datapost['id_pegawai'])
                        ->get()->row_array();
        if($peg){
            $list_tugas_jabatan = [
                'Melakukan Verifikasi Data PDM di Siladen',
                'Melakukan Verifikasi Data PDM',
                'Memverifikasi Data PDM di Siladen',
                'Memverifikasi Data PDM',
            ];
            $exists = $this->db->select('*')
                            ->from('t_rencana_kinerja')
                            ->where('bulan', floatval(date('m')))
                            ->where('tahun', floatval(date('Y')))
                            ->where_in('tugas_jabatan', $list_tugas_jabatan)
                            ->where('flag_active', 1)
                            ->where('id_m_user', $this->general_library->getId())
                            ->order_by('created_date', 'desc')
                            ->get()->row_array();
            $realisasi = null;
            if($exists){
                $realisasi = [
                    'id_t_rencana_kinerja' => $exists['id'],
                    'tanggal_kegiatan' => date('Y-m-d H:i:s'),
                    'deskripsi_kegiatan' => 'Melakukan Verifikasi Data PDM '.strtoupper($datapost['jenis_dokumen']).' untuk pegawai atas nama '.getNamaPegawaiFull($peg),
                    'bukti_kegiatan' => json_encode([$file_name]),
                    'realisasi_target_kuantitas' => 1,
                    'satuan' => 'Data',
                    'target_kualitas' => 100,
                    'id_m_user' => $this->general_library->getId(),
                    'status_verif' => 1,
                    'tanggal_verif' => date('Y-m-d H:i:s'),
                    'created_by' => $this->general_library->getId(),
                ];

                $totalRealisasi = floatval($exists['total_realisasi']) + 1;

                $this->db->where('id', $exists['id'])
                        ->update('t_rencana_kinerja', [
                            'total_realisasi' => $totalRealisasi,
                            'target_kuantitas' => $totalRealisasi,
                            'updated_by' => $this->general_library->getId()
                        ]);
                        
            } else {
                $this->db->insert('t_rencana_kinerja', [
                    'id_m_user' => $this->general_library->getId(),
                    'tugas_jabatan' => 'Melakukan Verifikasi Data PDM di Siladen',
                    'tahun' => date('Y'),
                    'bulan' => floatval($bulan),
                    'satuan' => 'Data',
                    'sasaran_kerja' => 'Terverifikasinya Data PDM di Siladen',
                    'target_kualitas' => 100,
                    'target_kuantitas' => 1,
                    'total_realisasi' => 1,
                    'target_kuantitas' => 1,
                    'created_by' => $this->general_library->getId()
                ]);
                $insertId = $this->db->insert_id();

                $realisasi = [
                    'id_t_rencana_kinerja' => $insertId,
                    'tanggal_kegiatan' => date('Y-m-d H:i:s'),
                    'deskripsi_kegiatan' => 'Melakukan Verifikasi Data PDM '.strtoupper($datapost['jenis_dokumen']).' untuk pegawai atas nama '.getNamaPegawaiFull($peg),
                    'bukti_kegiatan' => json_encode([$file_name]),
                    'realisasi_target_kuantitas' => 1,
                    'satuan' => 'Data',
                    'target_kualitas' => 100,
                    'id_m_user' => $this->general_library->getId(),
                    'status_verif' => 1,
                    'tanggal_verif' => date('Y-m-d H:i:s'),
                    'created_by' => $this->general_library->getId(),
                ];
            }

            if($realisasi){
                $this->db->insert('t_kegiatan', $realisasi);
            }
        }
    // }
    
    if(trim($datapost["jenis_dokumen"]) == "jabatan"){
    $data["tmtjabatan"] = $datapost["edit_tmt_jabatan_verif"];
    // $data["id_jabatan"] = $datapost["edit_nama_jabatan_verif"];
    $str = $datapost["edit_nama_jabatan_verif"];
    if($str){
        $newStr = explode(",", $str);
        $id_jabatan = $newStr[0];
        $nama_jabatan = $newStr[1];
        $data['id_jabatan']      = $id_jabatan; 
        $data['nm_jabatan']      = $nama_jabatan; 
    }
    }
    if(trim($datapost["jenis_dokumen"]) == "skp"){
        $data["predikat"] = $datapost["edit_predikat"];
    }

    if(trim($datapost["jenis_dokumen"]) == "penghargaan"){
        $data["lingkup_penghargaan"] = $datapost["edit_penghargaan_lingkup_verif"];
    }

    $this->db->where('id', $id)
    ->update('db_pegawai.'.$datapost['db_dokumen'], $data);

    // $message = "*[VERIFIKASI BANGKOM]*\n\nSelamat";

    // $this->db->insert('t_notifikasi', [
    //                         'id_m_user' => '78',
    //                         'jenis_notifikasi' => 'verifikasi_bangkom',
    //                         'judul_notifikasi' => 'Verifikasi Bangkom',
    //                         'pesan' => $message,
    //                         'link_href' => 'kepegawaian/profil',
    //                         'fa_icon' => "fa fa-times",
    //                         'icon_color' => "red"
    //                     ]);

  
    
    // if(trim($datapost["jenis_dokumen"]) == "pangkat"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegpangkat', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "gajiberkala"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.peggajiberkala', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "jabatan"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegjabatan', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "diklat"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegdiklat', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "organisasi"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegorganisasi', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "penghargaan"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegpenghargaan', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "sumpahjanji"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegsumpah', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "keluarga"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegkeluarga', $data);
    // } else if(trim($datapost["jenis_dokumen"]) == "penugasan"){
    //     $this->db->where('id', $id)
    //     ->update('db_pegawai.pegpenugasan', $data);
    // }
   
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $res['code'] = 1;
        $res['message'] = 'Terjadi Kesalahan';
        $res['data'] = null;
    } else {
        $this->db->trans_commit();
          if($datapost['jenis_dokumen'] == "diklat") {
            if($tahun >= '2026'){
            $this->general->cronCheckBangkom($bulansertifikat,$tahun, $peg['nipbaru_ws']);
            // $this->general->cronCheckDataBangkom($peg['nipbaru_ws']);
            // $this->general->logCron('cronCheckDataBangkom');
            }
            }

    }

    if(trim($datapost["jenis_dokumen"]) == "pangkat"){
        $this->updatePangkat($id_peg);
    }

    if(trim($datapost["jenis_dokumen"]) == "gajiberkala"){
        $this->updateBerkala($id_peg);
    }

  if($datapost['jenis_dokumen'] != "diklat") {
    $eselonPeg = $this->general_library->getEselonPegawai($id_peg);           
    if($eselonPeg['eselon'] == "III A" || $eselonPeg['eselon'] == "III B"){
    $id = 1; 
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,3,$id);
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,2,$id);
    } else if($eselonPeg['eselon'] == "II A" || $eselonPeg['eselon'] == "II B") {
    $id = 2;
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,3,$id);
    } else {
    $id = 3;
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,2,$id);
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,1,$id);
    }
  }



    return $res;
}


public function batalSubmitVerifikasiDokumen(){
    $res['code'] = 0;
    $res['message'] = 'ok';
    $res['data'] = null;
    $datapost = $this->input->post();
   
    $id = $datapost['id_batal'];
    $id_peg = $datapost["id_pegawai_batal"];
    $data["status"] = 1;
    $data["keterangan"] = "";
    $this->db->trans_begin();
    
    $this->db->where('id', $id)
    ->update('db_pegawai.'.$datapost['db_dokumen_batal'], $data);

    

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $res['code'] = 1;
        $res['message'] = 'Terjadi Kesalahan';
        $res['data'] = null;
    } else {
        $this->db->trans_commit();
    }

    if(trim($datapost["jenis_dokumen_batal"]) == "jabatan"){
        $this->updateJabatan($id_peg);
    }

    if(trim($datapost["jenis_dokumen_batal"]) == "pangkat"){
        $this->updatePangkat($id_peg);
    }

    if(trim($datapost["jenis_dokumen_batal"]) == "gajiberkala"){
        $this->updateBerkala($id_peg);
    }

    $peg = $this->db->select('b.id as id_m_user, a.*')
                        ->from('db_pegawai.pegawai a')
                        ->join('m_user b', 'a.nipbaru_ws = b.username')
                        ->where('b.flag_active', 1)
                        ->where('a.id_peg', $datapost['id_pegawai_batal'])
                        ->get()->row_array();
  
    if($datapost['jenis_dokumen_batal'] == "diklat") {
    $mydate = $datapost['tglsttpp_batal'];
    $timestamp = strtotime($mydate);
    $tahun = date("Y", $timestamp);
    $bulan = date("m", $timestamp);
     // $this->general->cronCheckDataBangkom($peg['nipbaru_ws']);
     if($tahun >= '2026'){
     $this->general->cronCheckBangkom($bulan,$tahun, $peg['nipbaru_ws']);
     }
    }

 


    $eselonPeg = $this->general_library->getEselonPegawai($id_peg);           
    if($eselonPeg['eselon'] == "III A" || $eselonPeg['eselon'] == "III B"){
    $id = 1;
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,3,$id);
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,2,$id);
    } else if($eselonPeg['eselon'] == "II A" || $eselonPeg['eselon'] == "II B") {
    $id = 2;
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,3,$id);
    } else {
    $id = 3;
    $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,2,$id);
    }

    return $res;
}

public function getDetailLayanan()
{      
    $id = $this->input->post('id_usul');
    if($this->input->post('layanan') == "Cuti"){
        $this->db->select('a.id_usul,c.jenis_layanan,a.nomor_surat,a.tanggal_surat')
        ->from('db_siladen.t_cuti as a')
        ->join('db_siladen.m_cuti b', 'b.id_cuti = a.jenis_cuti')
        ->join('db_siladen.usul_layanan c', 'c.id_usul = a.id_usul')
        ->where('a.id_usul', $id)
        ->limit(1);
        return $this->db->get()->result_array();
    } else if($this->input->post('layanan') == "Surat Keterangan Tidak Hukdis dan Pidana") {
        $this->db->select('*')
        ->from('db_siladen.usul_layanan as a')
        ->where('a.id_usul', $id)
        ->limit(1);
        return $this->db->get()->result_array();
    } 

}


public function getJenisArsip()
{
    $ignore = array(1,2,3,4,5,6,7,8,9,17,20,23,41,47,48,49);


    $this->db->select('*, CONCAT(nama_dokumen, '.' , " / ", keterangan) AS name')
    // ->where('id !=', 0)
    ->where('aktif', 1)
    ->order_by('id_dokumen', 'asc')
    ->where_not_in('id_dokumen', $ignore)
    ->from('m_dokumen');
    return $this->db->get()->result_array(); 
}

public function updateTmBerkala()
{
  


    // // $this->db->select('a.id_peg,a.tmtgjberkala,
    // // (SELECT bb.tmtgajiberkala from db_pegawai.peggajiberkala as bb
    // //   where a.id_peg = bb.id_pegawai and bb.flag_active = 1 and bb.status = 2 ORDER BY bb.tmtgajiberkala desc limit 1) as tmt_peggajiberkala')
    // $this->db->select('a.id_peg,a.tmtgjberkala')
    // ->from('db_pegawai.pegawaix as a')
    // ->join('db_pegawa.peggajiberkala b', 'b.id_pegawai = a.id_peg')
    // ->where('a.id_m_status_pegawai', 1)
    // ->order_by('b.tmtgajiberkala', 'desc')
    // ->where('a.skpd', '5006004')
    // ->where('a.statuspeg', 2)
    // ->group_by('a.id_peg');
    // $result = $this->db->get()->result_array(); 

        $this->db->select('a.id_pegawai,
                            b.tmtgjberkala as kgbprofil,
	                        max(a.tmtgajiberkala) as kgbpeg')
    ->from('db_pegawai.peggajiberkala_copy1 as a')
    ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
    // ->where('a.status', 2)
    // ->where('a.flag_active', 1)
    // ->where('b.nip_baruws', '196809121995031005')
    ->order_by('a.id', 'desc')
    ->group_by('a.id_pegawai');
    $result = $this->db->get()->result_array(); 
    foreach($result as $res){
        if($res['kgbpeg'] > $res['kgbprofil']){
            $data["tmtgjberkala"] = $res['kgbpeg'];
            $this->db->where('id_peg', $res['id_pegawai'])
            ->update('db_pegawai.pegawai', $data);
        }
    }
}

public function updateTmBerkalaPPPK()
{
   

        $this->db->select('*')
    ->from('db_pegawai.pegawai as a')
    ->where('a.statuspeg', 3)
    ->where('a.tmtgjberkala', '0000-00-00');
    $result = $this->db->get()->result_array(); 
    // dd($result);

    foreach($result as $res){
            $data["tmtgjberkala"] = $res['tmtcpns'];
            // $data["tmtgjberkala"] = '2024-02-01';

            $this->db->where('id_peg', $res['id_peg'])
            ->update('db_pegawai.pegawai', $data);
    }
}

    public function mergeBerkala(){
    $this->db->select('*')
    ->from('db_pegawai.peggajiberkala_copy1 as a')
    // ->where('a.id_pegawai', 'PEG0000000ei284')
    ->where('a.flag_active', 1);
    $result = $this->db->get()->result_array(); 
    // dd($result);
    foreach($result as $res){

        $this->db->select('*')
        ->from('db_pegawai.peggajiberkala as b')
        ->where('b.id_pegawai', $res['id_pegawai'])
        ->where('b.tmtgajiberkala', $res['tmtgajiberkala']);
        $result2 = $this->db->get()->result_array(); 

      
        if(!$result2){
            $data["id_pegawai"] = $res['id_pegawai'];
            $data["pangkat"] = $res['pangkat'];
            $data["masakerja"] = $res['masakerja'];
            $data["pejabat"] = $res['pejabat'];
            $data["nosk"] = $res['nosk'];
            $data["tglsk"] = $res['tglsk'];
            $data["tmtgajiberkala"] = $res['tmtgajiberkala'];
            $data["gambarsk"] = $res['gambarsk'];
            $data["gajilama"] = $res['gajilama'];
            $data["gajibaru"] = $res['gajibaru'];
            $data["status"] = 2;
            $data["created_by"] = 1;
            $this->db->insert('db_pegawai.peggajiberkala', $data);
        }


     
    }
    

}

public function updateJenisKelamin()
{
  
        $this->db->select('*')
    ->from('db_pegawai.pegawai as a')
    ->where('a.id_m_status_pegawai',1)
    ->where('a.jk is null');
    $result = $this->db->get()->result_array(); 
   
    foreach($result as $res){

        // dd($res['nipbaru_ws']);
        // dd(substr($res['nipbaru_ws'],14,1));
        // dd(substr("199503222020122021",14,1));

        if(substr($res['nipbaru_ws'],14,1) == 1){
            $data["jk"] = "Laki-Laki";
        } else {
            $data["jk"] = "Perempuan";
        }


           
            $this->db->where('id_peg', $res['id_peg'])
            ->update('db_pegawai.pegawai', $data);
    }
    

}




public function submitEditProfil(){
    
    $datapost = $this->input->post();
    
    $this->db->trans_begin();

    if(isset($datapost["edit_goldar"])){
        $goldar = $datapost["edit_goldar"];
    } else {
        $goldar = null;
    } 

    $id_pegawai = $datapost['edit_id_pegawai'];
    $data["gelar1"] = $datapost["edit_gelar1"];
    $data["nama"] = $datapost["edit_nama"];
    $data["gelar2"] = $datapost["edit_gelar2"];
    $data["nipbaru"] = $datapost["edit_nip_baru"];
    $data["tptlahir"] = $datapost["edit_tptlahir"];
    $data["tgllahir"] = $datapost["edit_tgllahir"];
    $data["alamat"] = $datapost["edit_alamat"];
    $data["jk"] = $datapost["edit_jkelamin"];
    $data["goldarah"] = $goldar;
    $data["agama"] = $datapost["edit_agama"];
    $data["skpd"] = $datapost["edit_unit_kerja"];
    $data["pendidikan"] = $datapost["edit_pendidikan"];
    // $data["tmtjabatan"] = $datapost["edit_gelar1"];
    $data["statusjabatan"] = $datapost["edit_status_jabatan"];
    $data["jenisjabpeg"] = $datapost["edit_jenis_jabatan"];
    $data["pangkat"] = $datapost["edit_pangkat"];
    // $data["tmtpangkat"] = $datapost["edit_tmt_pangkat"];
    $data["tmtcpns"] = $datapost["edit_tmt_cpns"];
    $data["tmtgjberkala"] = $datapost["edit_tmt_berkala"];
    // $data["tmtgjberkala"] = $datapost["edit_tmt_gjberkala"];
    $data["status"] = $datapost["edit_status_kawin"];
    $data["statuspeg"] = $datapost["edit_status_pegawai"];
    $data["jenispeg"] = $datapost["edit_jenis_pegawai"];
    $data["nik"] = $datapost["edit_nik"];
    $data["taspen"] = $datapost["edit_taspen"];
    $data["karpeg"] = $datapost["edit_karpeg"];
    $data["handphone"] = $datapost["edit_no_hp"];
    $data["email"] = $datapost["edit_email"];
    $data["updated_by"] = $this->general_library->getId();
    if(isset($datapost["edit_flag_terima_tpp"])){
        $data["flag_terima_tpp"] = $datapost["edit_flag_terima_tpp"];
    }

    $data["id_m_provinsi"] = 71;
    if(isset($datapost['edit_kab_kota'])){
    $data["id_m_kabupaten_kota"] = $datapost["edit_kab_kota"];
    $data["id_m_kecamatan"] = $datapost["edit_kecamatan"];
    $data["id_m_kelurahan"] = $datapost["edit_kelurahan"];
    }

    if(isset($datapost["edit_id_m_status_pegawai"])){
        $data["id_m_status_pegawai"] = $datapost["edit_id_m_status_pegawai"];
    }
    $idUser = $datapost["edit_id_m_user"];
    $dataUser["id_m_bidang"] = $datapost["edit_id_m_bidang"];
    $dataUser["id_m_sub_bidang"] = $datapost["edit_id_m_sub_bidang"];

    // dd($data);
    $this->db->where('id_peg', $id_pegawai)
            ->update('db_pegawai.pegawai', $data);

    $this->db->where('id', $idUser)
            ->update('m_user', $dataUser);

    $res = array('msg' => 'Data berhasil disimpan', 'success' => true);


    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        // $res['code'] = 1;
        // $res['message'] = 'Terjadi Kesalahan';
        // $res['data'] = null;
        $res = array('msg' => 'Data gagal disimpan', 'success' => false);
    } else {
        $this->db->trans_commit();
    }

    return $res;
} 

public function copyfoto(){
    

                // $this->db->select('a.fotopeg')
                // ->from('db_pegawai.pegawai as a')
                // ->where('a.fotopeg is not null');
                // $query = $this->db->get();
                // foreach ($query->result() as $row)
                //     {
                        
                //             $des = './assets/bukti_kegiatan/tes/'.$row->fotopeg; 
                //             $from = 'http://simpegserver/adm/fotopeg/'.$row->fotopeg; 
                //             $files = copy($from, $des);

                //     }
       

		dd('selesai');
}

public function getDataKabanBkd()
{
    $this->db->select('a.*, f.*, g.*, h.*, b.id as id_m_user')
    ->from('db_pegawai.pegawai a')
    ->join('m_user b', 'a.nipbaru_ws = b.username')
    ->join('db_pegawai.pangkat f', 'a.pangkat = f.id_pangkat')
    ->join('db_pegawai.jabatan g', 'a.jabatan = g.id_jabatanpeg')
    ->join('db_pegawai.unitkerja h', 'a.skpd = h.id_unitkerja')
    ->group_by('a.nipbaru_ws')
    ->where('b.flag_active', 1)
    ->where('a.jabatan', '4018000JS01');
    return $this->db->get()->row_array(); 
}

public function getDetailKegiatanDispensasi($id_kegiatan)
{
    $this->db->select('*')
    ->from('t_kegiatan_dispensasi a')
    ->join('m_kecamatan b', 'a.kecamatan_kegiatan = b.id')
    ->join('m_kabupaten_kota c', 'a.kota_kab_kegiatan = c.id')
    ->join('m_provinsi d', 'a.provinsi_kegiatan = d.id')

    ->where('a.flag_active', 1)
    ->where('a.id', $id_kegiatan);
    return $this->db->get()->row_array(); 
}

public function getDataCutiPegawai($id)
{
    $this->db->select('*,a.alamat as alamat_cuti, a.created_date as tanggal_surat')
    ->from('db_efort.t_pengajuan_cuti a')
    ->join('db_efort.m_user b', 'a.id_m_user = b.id')
    ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
    ->join('db_pegawai.jabatan d', 'c.jabatan = d.id_jabatanpeg')
    ->join('db_pegawai.unitkerja e', 'c.skpd = e.id_unitkerja')
    ->where('b.flag_active', 1)
    ->where('a.id', $id);
    return $this->db->get()->row_array(); 
}


public function getDataKepalaOpd($unitkerja)
{
    $this->db->select('*')
    ->from('db_pegawai.pegjabatan a')
    ->where('a.nm_jabatan', 'Kepala '.$unitkerja)
    ->order_by('a.tmtjabatan', 'desc');
    return $this->db->get()->row_array(); 
  
}

public function updateStatusBerkas(){
    $res['code'] = 0;
    $res['message'] = 'ok';
    $res['data'] = null;

    $this->db->trans_begin();

    $datapost = $this->input->post();
    $id_m_user = $this->general_library->getId();
    $data["jenis_berkas"] = $datapost["jenis_berkas"];


     $query = $this->db->select('*')
        ->from('t_pdm a')
        ->where('a.id_m_user', $id_m_user)
        ->where('a.flag_active', 1)
        ->where('a.jenis_berkas', $datapost["jenis_berkas"])
        ->get()->row_array();

    
        if($query) {
            $this->db->where('id_m_user', $id_m_user)
            ->where('jenis_berkas', $datapost["jenis_berkas"])
            ->update('t_pdm', ['flag_active' => 0, 'updated_by' => $this->general_library->getId()]);
            $res = array('msg' => 'Berhasil Update Status', 'success' => true);
        } else {  
    
            $dataInsert['id_m_user']      = $this->general_library->getId();
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['jenis_berkas']      = $datapost["jenis_berkas"];
            $this->db->insert('t_pdm', $dataInsert);

            $res = array('msg' => 'Berhasil Update Status', 'success' => true);
            
 
        }
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $res['code'] = 1;
        $res['message'] = 'Terjadi Kesalahan';
        $res['data'] = null;
    } else {
        $this->db->trans_commit();
    }

    return $res;
}

public function updateProfilePicture($data){ 
   
                $getFP = $this->db->select('fotopeg')
                ->from('db_pegawai.pegawai a')
                ->where('a.nipbaru_ws', $data['nip'])
                ->limit(1)
                ->get()->result_array();
                
                $path = './assets/fotopeg/';
                unlink($path.$getFP[0]['fotopeg']);



                $this->db->where('nipbaru_ws', $data['nip'])
                ->update('db_pegawai.pegawai', ['fotopeg' => $data['data']['file_name']]);


 

                return ['message' => '0'];
}


public function updateJabatanPeg(){
    $res['code'] = 0;
    $res['message'] = 'ok';
    $res['data'] = null;

    $this->db->trans_begin();

    $datapost = $this->input->post();
    // dd([$datapost['edit_jabatan_nama']]);
    $this->db->where('id', $datapost['edit_jabatan_id'])
            ->update('db_pegawai.pegjabatan', ['nm_jabatan' => $datapost['edit_jabatan_nama'], 
                                                'tmtjabatan' => $datapost['edit_jabatan_tmt'], 
                                                'skpd' => $datapost['edit_jabatan_skpd'], 
                                                 'updated_by' => $this->general_library->getId()]);
            $res = array('msg' => 'Berhasil Update Status', 'success' => true);
      
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $res['code'] = 1;
        $res['message'] = 'Terjadi Kesalahan';
        $res['data'] = null;
    } else {
        $this->db->trans_commit();
    }

    return $res;
}



public function tambahPegawai(){
    $res['code'] = 0;
    $res['message'] = 'ok';
    $res['data'] = null;

    $this->db->trans_begin();
    
    $datapost = $this->input->post();
    $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );

    $datapost['id_peg'] = "PEG00".$random_number;
    $datapost['nipbaru_ws'] = $datapost['nipbaru'];
    $this->db->insert('db_pegawai.pegawai', $datapost);
    $res = array('msg' => 'Berhasil Tambah Data Pegawai', 'success' => true, 'nip' =>  $datapost['nipbaru_ws']);

    $nip = $datapost['nipbaru_ws'];

    $exist = $this->db->select('*')
                            ->from('m_user')
                            ->where('username', $nip)
                            ->where('flag_active', 1)
                            ->get()->row_array();
            $pegawai = $this->db->select('*')
                            ->from('db_pegawai.pegawai')
                            ->where('nipbaru_ws', $nip)
                            ->get()->row_array();

            if($exist){
                $rs['code'] = 1;
                $rs['message'] = 'User sudah terdaftar';
                // $this->db->where('nipbaru_ws', $nip)
                //         ->update('db_pegawai.pegawai', ['flag_user_created' => 1]);
            } else if(!$pegawai){
                $rs['code'] = 1;
                $rs['message'] = 'Terjadi Kesalahan';
            } else {
                $user['username'] = $pegawai['nipbaru_ws'];
                $user['nama'] = getNamaPegawaiFull($pegawai);
                $nip_baru = explode(" ", $pegawai['nipbaru']);
                $password = $nip_baru[0];
                $pass_split = str_split($password);
                $new_password = $pass_split[6].$pass_split[7].$pass_split[4].$pass_split[5].$pass_split[0].$pass_split[1].$pass_split[2].$pass_split[3];
                $user['password'] = $this->general_library->encrypt($user['username'], $new_password);
                $this->db->insert('m_user', $user);
            }
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $res['code'] = 1;
        $res['message'] = 'Terjadi Kesalahan';
        $res['data'] = null;
    } else {
        $this->db->trans_commit();
    }

    return $res;
}


function getJenjangDiklat($id)
{        
    $this->db->select('*');
    $this->db->where('id_jenisdiklat', $id);
    $this->db->order_by('id', 'asc');
    $fetched_records = $this->db->get('db_pegawai.jenjang_diklat');
    $datajd = $fetched_records->result_array();

    $data = array();
    foreach ($datajd as $jd) {
        $data[] = array("id" => $jd['id'], "jenjang_diklat" => $jd['jenjang_diklat']);
    }
    return $data;
}

function getJenisHd($id)
{        
    $this->db->select('*');
    $this->db->where('id_hd', $id);
    // $this->db->order_by('id', 'asc');
    $fetched_records = $this->db->get('db_pegawai.jhd');
    $datajd = $fetched_records->result_array();

    $data = array();
    foreach ($datajd as $jd) {
        $data[] = array("id" => $jd['id_jhd'], "nama_jhd" => $jd['nama_jhd']);
    }
    return $data;
}

public function getProvinsi($tableName, $orderBy = 'created_date', $whatType = 'desc')
{
    $this->db->select('*')
    // ->where('id !=', 0)
    // ->where('id_m_provinsi', 71)
    ->order_by($orderBy, $whatType)
    ->from($tableName);
    return $this->db->get()->result_array(); 
}


public function getKabKota($tableName, $orderBy = 'created_date', $whatType = 'desc')
{
    $this->db->select('*')
    // ->where('id !=', 0)
    ->where('id_m_provinsi', 71)
    ->order_by($orderBy, $whatType)
    ->from($tableName);
    return $this->db->get()->result_array(); 
}

function getdatakotakab($id_provinsi)
{        
    $this->db->select('id, nama_kabupaten_kota');
    $this->db->where('id_m_provinsi', $id_provinsi);
    $this->db->order_by('id', 'asc');
    $fetched_records = $this->db->get('m_kabupaten_kota');
    $datakec = $fetched_records->result_array();

    $data = array();
    foreach ($datakec as $kec) {
        $data[] = array("id" => $kec['id'], "nama_kabupaten_kota" => $kec['nama_kabupaten_kota']);
    }
    return $data;
}


function getkec($id_kab)
{        
    $this->db->select('id, nama_kecamatan');
    $this->db->where('id_m_kabupaten_kota', $id_kab);
    $this->db->order_by('id', 'asc');
    $fetched_records = $this->db->get('m_kecamatan');
    $datakec = $fetched_records->result_array();

    $data = array();
    foreach ($datakec as $kec) {
        $data[] = array("id" => $kec['id'], "nama_kecamatan" => $kec['nama_kecamatan']);
    }
    return $data;
}



function getdatajab()
{        
    $id = $this->input->post('id');
    $skpd = $this->input->post('skpd');
    $newSkpd = explode("/", $skpd);
    $id_skpd = $newSkpd[0];
    $nama_skpd = $newSkpd[1];
    $jnsfung = $this->input->post('jnsfung');

      $this->db->select('a.id_unitkerjaMaster')
            ->from('db_pegawai.unitkerja a')
            ->where('a.id_unitkerja', $id_skpd);
            $uk_master = $this->db->get()->row_array();
    

    if($id == "00"){
        $this->db->select('id_jabatanpeg, nama_jabatan');
        $this->db->where('jenis_jabatan', "Struktural");
        $this->db->where('id_unitkerja', $id_skpd);
        $this->db->where('flag_active', 1);
        $fetched_records = $this->db->get('db_pegawai.jabatan');
        $datajab = $fetched_records->result_array();
    } else if($id == "40"){
        $this->db->select('id_jabatanpeg, nama_jabatan');
        $this->db->where('jenis_jabatan', "Lainnya");
        $this->db->where('id_unitkerja', $id_skpd);
        $this->db->where('flag_active', 1);
        $fetched_records = $this->db->get('db_pegawai.jabatan');
        $datajab = $fetched_records->result_array();
    } else {
        if($jnsfung == "1"){
            $this->db->select('id_jabatanpeg, nama_jabatan');
            $this->db->where('flag_active', 1);
            $this->db->where('jenis_jabatan', "JFT");
            $this->db ->where_not_in('nama_jabatan', ['Pelaksana']);
            $this->db->group_by('nama_jabatan');
            $fetched_records = $this->db->get('db_pegawai.jabatan');
            $datajab = $fetched_records->result_array();
        } else {
            // if($uk_master['id_unitkerjaMaster'] != '8020000') {
            $this->db->select('id_jabatanpeg, nama_jabatan');
            $this->db->where('jenis_jabatan', "JFU");
            $this->db->where('id_unitkerja', $id_skpd);
            $this->db->where('flag_active', 1);
            $fetched_records1 = $this->db->get('db_pegawai.jabatan');
            $datajab1 = $fetched_records1->result_array();

            $this->db->select('id_jabatanpeg, nama_jabatan');
            $this->db->where('jenis_jabatan', "JFU");
            $this->db->where('id_unitkerja !=', $id_skpd);
            $this->db->where('nama_jabatan !=', "Pelaksana");
            $this->db->where('flag_active', 1);
            $fetched_records2 = $this->db->get('db_pegawai.jabatan');
            $datajab2 = $fetched_records2->result_array();

             $datajab = array_merge($datajab1,$datajab2);


            // } else {
            // $this->db->select('id_jabatanpeg, nama_jabatan');
            // $this->db->where('jenis_jabatan', "JFU");
            // $this->db->where('id_unitkerja', '9999001');
            // $this->db->where('flag_active', 1);
            // $fetched_records = $this->db->get('db_pegawai.jabatan');
            // $datajab = $fetched_records->result_array();
            // }
           
        }
       
    }
    

    $data = array();
    foreach ($datajab as $jab) {
        $data[] = array("id" => $jab['id_jabatanpeg'], "nama_jabatan" => $jab['nama_jabatan']);
    }
    return $data;
}



function getkel($id_kec)
{        
    $this->db->select('id, nama_kelurahan');
    $this->db->where('id_m_kecamatan', $id_kec);
    $this->db->order_by('id', 'asc');
    $fetched_records = $this->db->get('m_kelurahan');
    $datakec = $fetched_records->result_array();

    $data = array();
    foreach ($datakec as $kec) {
        $data[] = array("id" => $kec['id'], "nama_kelurahan" => $kec['nama_kelurahan']);
    }
    return $data;
}

public function getAllPelanggaranByNip($nip){
    return $this->db->select('b.id as id_m_user, a.*, c.nama_pelanggaran_detail')
                    ->from('t_pelanggaran a')
                    ->join('m_user b', 'a.id_m_user = b.id')
                    ->join('m_pelanggaran_detail c', 'a.id_m_pelanggaran_detail = c.id')
                    ->where('a.flag_active', 1)
                    ->order_by('a.created_date', 'desc')
                    ->get()->result_array();
}
            
        function getLingkupTimKerja(){
            $this->db->select('*')
            // ->where('id !=', 0)
            // ->group_by('a.nama_jabatan')
            ->from('db_pegawai.lingkup_timkerja a');
            return $this->db->get()->result_array(); 

        }

        function getPemberiPenghargaan(){
            $this->db->select('*')
            // ->where('id !=', 0)
            // ->group_by('a.nama_jabatan')
            ->from('db_pegawai.pemberipenghargaan a');
            return $this->db->get()->result_array(); 

        }

        function getJenjangDiklatEdit($id){
            $this->db->select('*')
            ->where('id_jenisdiklat', $id)
            ->from('db_pegawai.jenjang_diklat a');
            return $this->db->get()->result_array(); 

        }

        function getJabatanOrganisasi(){
            $this->db->select('*')
            ->where('id !=', 0)
            ->order_by('a.no_urut','asc')
            ->from('db_pegawai.jabatan_organisasi a');
            return $this->db->get()->result_array(); 

        }

        function syncSiasnJabatan($id, $flagCronSync = 0, $dataSync = null){
            $siasn = null;
            $data = $this->getJabatanPegawaiEdit($id)[0];
            // dd(json_encode($data));
            if($data['meta_data_siasn']){
                $siasn = json_decode($data['meta_data_siasn'], true);
            }

            $data_siasn = null;
            if($siasn){
                $data_siasn = $siasn;
            }

            $update = null;

            // $path = null;
            // if($data_siasn && isset($data_siasn['path'][872])){
            //     $path[] = $data_siasn['path'][872];
            // }
            $jenis_jabatan = "4";
            if($data['jenis_jabatan'] == "Struktural"){
                $jenis_jabatan = "1";
            } else if($data['jenis_jabatan'] == "JFT"){
                $jenis_jabatan = "2";
            }

            if(stringStartWith("Kepala Puskesmas", $data['nama_jabatan'])){
                $jenis_jabatan = "1";
                $data['jenis_jabatan'] = "Struktural";
            }
            
            $id_jabatan_siasn = $flagCronSync == 1 ? $dataSync['id_jabatan_siasn'] : $data['id_jabatan_siasn']; 
            $update = [
                "eselonId" => $data['id_eselon_siasn'],
                "id" => $data_siasn ? $data_siasn['id'] : null,
                "instansiIndukId" => ID_INSTANSI_SIASN, 
                "instansiId" => ID_INSTANSI_SIASN,
                "jabatanFungsionalId" => $data['jenis_jabatan'] == 'JFT' ? $id_jabatan_siasn : null,
                "jabatanFungsionalUmumId" => $data['jenis_jabatan'] == 'JFU' ? $id_jabatan_siasn : null,
                "jabatanStrukturalId" => $data['jenis_jabatan'] == 'Struktural' ? $id_jabatan_siasn : null,
                "jenisJabatan" => $jenis_jabatan,
                "nomorSk" => $data['nosk'],
                "jenisMutasiId" => $flagCronSync == 1 ? $dataSync['jenisMutasiId'] : "MJ",
                "jenisPenugasanId" => $flagCronSync == 1 ? $dataSync['jenisPenugasanId'] : "D",
                // "path" => $path,
                "pnsId" => $data['id_pns_siasn'],
                "satuanKerjaId" => ID_SATUAN_KERJA_SIASN,
                "tanggalSk" => formatDateOnlyForEdit2($data['tglsk']),
                "tmtJabatan" => formatDateOnlyForEdit2($data['tmtjabatan']),
                "tmtPelantikan" => formatDateOnlyForEdit2($data['tmtjabatan']),
                "tmtMutasi" => formatDateOnlyForEdit2($data['tmtjabatan']),
                "unorId" => $flagCronSync == 1 ? $dataSync['id_unor_siasn'] : $data['id_unor_siasn'],
            ];
            // dd(json_encode($update));
            
            $idSubJabatan = $flagCronSync == 1 ? $dataSync['subJabatanId'] : $data['id_m_ref_sub_jabatan_siasn'];
            if($idSubJabatan == null){
                if(in_array($data['kel_jabatan_id'], LIST_ID_NEED_SUB_JABATAN)){
                    $update['subJabatanId'] = getDefaultSubJabatan($data['kel_jabatan_id']);
                }
            }
            // dd($id_jabatan_siasn);
            $ws = $this->siasnlib->saveJabatan($update);
            // dd($ws);
            $rs = json_decode($ws['data'], true);
            if($ws['code'] == 0 && $rs['message'] != "Not Found"){
                $data_success = json_decode($ws['data'], true);
                $id_jabatan_siasn = $data_success['mapData']['rwJabatanId'];

                $url = ('arsipjabatan/'.$data['gambarsk']);
                $request = [
                    'id_riwayat' => $id_jabatan_siasn,
                    'id_ref_dokumen' => 872,
                    'file' => new CURLFile ($url)
                    // 'file' => base_url($url)
                ];

                $this->db->where('id', $data['id'])
                            ->update('db_pegawai.pegjabatan', [
                                'meta_data_siasn' => json_encode($ws),
                                'id_siasn' => $id_jabatan_siasn,
                                // 'data_upload_dok' => json_encode($request),
                                'updated_by' => $this->general_library->getId()
                            ]);
                
                // karena proses sinkron terlalu lama, setelah berhasil, input ke cron untuk upload dokumen
                // ==== cut here for cron upload docs ==== 

                // dd($request);
                $reqUploadDokumen = $this->siasnlib->uploadRiwayatDokumen($request);
                $updatedJabatan = $this->siasnlib->getJabatanByIdRiwayat($id_jabatan_siasn);
                if($updatedJabatan['code'] == 0){
                    $newMeta = json_decode($updatedJabatan['data'], true);
                    $this->db->where('id', $data['id'])
                            ->update('db_pegawai.pegjabatan', [
                                'meta_data_siasn' => json_encode($newMeta['data']),
                                // 'id_siasn' => $newMeta['data']['id'],
                                'id_unor_siasn' => $newMeta['data']['unorId'],
                                'gambarsk' => $data['gambarsk'],
                                // 'gambarsk' => isset($newMeta['data']['path'][872]['dok_uri']) ? $newMeta['data']['path'][872]['dok_uri'] : null,
                                'updated_by' => $this->general_library->getId()
                            ]);
                }
            } else {
                $ws['code'] = 1;
                $ws['message'] = json_encode($ws);
            }

            return $ws;
        }
        
        // belum jadi pake karena file tidak terbaca saat upload
        // public function cronUploadDokRwSiasn($data){
        //     $request = json_decode($data['data_upload_dok'], true);
        //     $reqUploadDokumen = $this->siasnlib->uploadRiwayatDokumen($request);
        //     if($reqUploadDokumen['code'] != 1){
        //         $updatedJabatan = $this->siasnlib->getJabatanByIdRiwayat($data['id_siasn']);
        //         if($updatedJabatan['code'] == 0){
        //             $newMeta = json_decode($updatedJabatan['data'], true);
        //             $this->db->where('id', $data['id'])
        //                     ->update('db_pegawai.pegjabatan', [
        //                         'meta_data_siasn' => json_encode($newMeta['data']),
        //                         'id_siasn' => $newMeta['data']['id'],
        //                         'id_unor_siasn' => $newMeta['data']['unorId'],
        //                         'gambarsk' => $data['gambarsk'],
        //                         'flag_upload_dok' => 1,
        //                         'log_sync' => json_encode($reqUploadDokumen),
        //                         'temp_count_upload_dok' => intval($data['temp_count_upload_dok']+=1)
        //                     ]);
        //         } else {
        //             $this->db->where('id', $data['id'])
        //                     ->update('db_pegawai.pegjabatan', [
        //                         'log_sync' => json_encode($reqUploadDokumen),
        //                         'temp_count_upload_dok' => intval($data['temp_count_upload_dok']+=1)
        //                     ]);
        //         }
        //     } else {
        //         $this->db->where('id', $data['id'])
        //                     ->update('db_pegawai.pegjabatan', [
        //                         'log_sync' => json_encode($reqUploadDokumen),
        //                         'temp_count_upload_dok' => intval($data['temp_count_upload_dok']+=1)
        //                     ]);
        //     }
        // }

        function getJabatanPegawaiEdit($id){
            $this->db->select('d.jenis_jabatan,c.id_unitkerja,b.skpd as unitkerja_id,c.eselon,c.pejabat,c.jenisjabatan, b.id_pns_siasn, c.id_siasn,
            c.id_jabatan,c.statusjabatan,c.id_pegawai,c.created_date,c.id,c.status,c.nm_jabatan as nama_jabatan,c.tmtjabatan, d.id_jabatan_siasn, b.nipbaru_ws,
            c.angkakredit, e.nm_eselon,c.skpd,c.nosk,c.tglsk,c.ket,c.gambarsk,c.keterangan, c.id_unor_siasn, c.meta_data_siasn, e.id_eselon, e.id_eselon_siasn,
            c.id_m_ref_sub_jabatan_siasn, f.kel_jabatan_id')
                          ->from('m_user a')
                          ->join('db_pegawai.pegawai b','a.username = b.nipbaru_ws')
                          ->join('db_pegawai.pegjabatan c','b.id_peg = c.id_pegawai')
                          ->join('db_pegawai.jabatan d','c.id_jabatan = d.id_jabatanpeg','left')
                          ->join('db_pegawai.eselon e','c.eselon = e.id_eselon','left')
                          ->join('db_siasn.m_ref_jabatan_fungsional f', 'd.id_jabatan_siasn = f.id', 'left')
                          ->where('a.flag_active', 1)
                          ->where('c.id', $id);
                          $query = $this->db->get()->result_array();
                          return $query;
      }

        function getPangkatPegawaiEdit($id){
            $this->db->select('b.id_peg,c.id,e.id_jenispengangkatan,c.keterangan,c.created_date,c.gambarsk,c.id,c.status,e.nm_jenispengangkatan, c.masakerjapangkat, d.nm_pangkat, c.tmtpangkat, c.pejabat,
                           c.nosk, c.tglsk, c.gambarsk,c.pangkat')
                           ->from('m_user a')
                           ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                           ->join('db_pegawai.pegpangkat c', 'b.id_peg = c.id_pegawai')
                           ->join('db_pegawai.pangkat d','c.pangkat = d.id_pangkat')
                           ->join('db_pegawai.jenispengangkatan e','c.jenispengangkatan = e.id_jenispengangkatan')
                           ->where('c.id', $id)
                           ->where('a.flag_active', 1)
                           ->where('c.flag_active', 1);

                           $query = $this->db->get()->result_array();
                           return $query;
       }

       function getGajiBerkalaEdit($id){
        $this->db->select('*')
                       ->from('m_user a')
                       ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                       ->join('db_pegawai.peggajiberkala c', 'b.id_peg = c.id_pegawai')
                       ->join('db_pegawai.pangkat d', 'b.pangkat = d.id_pangkat')
                       ->where('c.id', $id)
                       ->where('a.flag_active', 1)
                       ->where('c.flag_active', 1);
                    
                       $query = $this->db->get()->result_array();
                       return $query;
   }

   function getArsipLainEdit($id){
    $this->db->select('*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegarsip c', 'b.id_peg = c.id_pegawai')
                   ->where('c.id', $id);                
                   $query = $this->db->get()->result_array();
                   return $query;
}

   function getPendidikanEdit($id){
    $this->db->select('*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b','a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegpendidikan c', 'b.id_peg = c.id_pegawai')
                   // ->join('db_pegawai.tktpendidikan d','c.tktpendidikan = d.id_tktpendidikan')
                   ->join('db_pegawai.tktpendidikanb e','c.tktpendidikan = e.id_tktpendidikanb')
                   ->where('c.id', $id)
                   ->where('a.flag_active', 1)
                   ->where('c.flag_active', 1);
                   $query = $this->db->get()->result_array();
                   return $query;
}

function getCutiEdit($id){
    $this->db->select('*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegcuti c', 'b.id_peg = c.id_pegawai')
                   ->join('db_pegawai.cuti d', 'c.jeniscuti = d.id_cuti')
                   ->where('c.id', $id)
                   ->where('c.flag_active', 1)
                   ->where('a.flag_active', 1);
                   $query = $this->db->get()->result_array();
                   return $query;
}

function getDiklatEdit($id){
    $this->db->select('c.*,b.*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegdiklat c', 'b.id_peg = c.id_pegawai')
                   ->join('db_pegawai.diklat d','c.jenisdiklat = d.id_diklat')
                   ->join('db_pegawai.jenjang_diklat e','c.jenjang_diklat = e.id')
                   ->where('c.id', $id)
                   ->where('a.flag_active', 1)
                   ->where('c.flag_active', 1);

                   $query = $this->db->get()->result_array();
                   return $query;
}

function getDisiplinEdit($id){
    $this->db->select('c.*,b.*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegdisiplin c', 'b.id_peg = c.id_pegawai')
                   ->join('db_pegawai.hd d','c.hd = d.idk')
                   ->join('db_pegawai.jhd e','c.jhd = e.id_jhd')
                   ->where('c.id', $id)
                   ->where('a.flag_active', 1)
                   ->where('c.flag_active', 1);

                   $query = $this->db->get()->result_array();
                   return $query;
}


function getOrganisasiEdit($id){
    //  $this->db->select('b.*,c.*,b.*,d.*,e.nm_jabatan_organisasi')
     $this->db->select('*, c.id as id_pegorganisasi')

                    ->from('m_user a')
                    ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                    ->join('db_pegawai.pegorganisasi c', 'b.id_peg = c.id_pegawai')
                    ->join('db_pegawai.organisasi d', 'c.jenis_organisasi = d.id_organisasi')
                    ->join('db_pegawai.jabatan_organisasi e', 'c.id_jabatan_organisasi = e.id')

                    ->where('c.id', $id)
                    ->where('c.flag_active', 1)
                    ->where('a.flag_active', 1);
                    $query = $this->db->get()->result_array();
                    return $query;
}

function getPenghargaanEdit($id){
    $this->db->select('a.*, b.*,c.*,d.nm_pemberipenghargaan,d.id as id_pemberi')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegpenghargaan c', 'b.id_peg = c.id_pegawai')
                   ->join('db_pegawai.pemberipenghargaan d', 'c.pemberi = d.id', 'left')
                   ->where('c.id', $id)
                   ->where('c.flag_active', 1)
                   ->where('a.flag_active', 1);
                   $query = $this->db->get()->result_array();
                   return $query;
}

function getSkpEdit($id){
    $this->db->select('a.*, b.*,c.*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegskp c', 'b.id_peg = c.id_pegawai')
                   ->where('c.id', $id)
                   ->where('c.flag_active', 1)
                   ->where('a.flag_active', 1);
                   $query = $this->db->get()->result_array();
                   return $query;
}

function getSumpahJanjiEdit($id){
    $this->db->select('*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegsumpah c', 'b.id_peg = c.id_pegawai')
                   ->join('db_pegawai.sumpah d', 'c.sumpahpeg = d.id_sumpah')
                   ->where('c.id', $id)
                   ->where('c.flag_active', 1)
                   ->where('a.flag_active', 1);
                   $query = $this->db->get()->result_array();
                   return $query;
}

function getTimKerjaEdit($id){
    $this->db->select('*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegtimkerja c', 'b.id_peg = c.id_pegawai')
                   ->where('c.id', $id)
                   ->where('c.flag_active', 1)
                   ->where('a.flag_active', 1);
                   $query = $this->db->get()->result_array();
                   return $query;
}

function getKeluargaEdit($id){
    $this->db->select('*')
                   ->from('m_user a')
                   ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                   ->join('db_pegawai.pegkeluarga c', 'b.id_peg = c.id_pegawai')
                   ->where('c.id', $id)
                   ->where('c.flag_active', 1)
                   ->where('a.flag_active', 1);
                   $query = $this->db->get()->result_array();
                   return $query;
}


public function submitEditJabatan(){
    $nama_jabatan = null;
    $id_jabatan = null;
    $datapost = $this->input->post();
    $this->db->trans_begin();
    $target_dir = './arsipjabatan/';
    $filename = str_replace(' ', '', $this->input->post('gambarsk')); 

    if($_FILES['file']['name'] != ""){
      
        if($filename == ""){
            $filename = $_FILES['file']['name'];
        } 

    $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
    $filename = $random_number.$filename;

    $config['upload_path']          = $target_dir;
    $config['allowed_types']        = 'pdf';
    $config['encrypt_name']			= FALSE;
    $config['overwrite']			= TRUE;
    $config['detect_mime']			= TRUE; 
    $config['file_name']            = "$filename";

    $this->load->library('upload', $config);

    // coba upload file		
    if (!$this->upload->do_upload('file')) {

        $data['error']    = strip_tags($this->upload->display_errors());
        // $data['token']    = $this->security->get_csrf_hash();
        
        $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
        return $res;

    } else {
        $dataFile = $this->upload->data();
 

        // $file_tmp = $_FILES['file']['tmp_name'];
        // $data_file = file_get_contents($file_tmp);
        // $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        // $filename = $random_number.$filename;

        // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
        // $path = substr($target_dir,2);
        // $res = $this->dokumenlib->setDokumenWs('POST',[
        //     'username' => "199401042020121011",
        //     'password' => "039945c6ccf8669b8df44612765a492a",
        //     'filename' => $path.$filename,
        //     'docfile'  => $base64
        // ]);
       
            $str = $this->input->post('jabatan_nama');
            if($str){
                $newStr = explode(";", $str);
                $id_jabatan = $newStr[0];
                $nama_jabatan = $newStr[1];
                $data['id_jabatan']      = $id_jabatan; 
            }
           
            if($nama_jabatan == null){
                $nama_jabatan = $this->input->post('teks_jabatan');
            } 

            $skpd = explode("/", $this->input->post('edit_jabatan_unit_kerja'));
            $id_skpd = $skpd[0];
            $nama_skpds = $skpd[1];
               

            $id = $datapost['id'];
            // $data['nm_jabatan']      = $this->input->post('edit_jabatan_nama');
            $data['id_unitkerja']     = $id_skpd;
            $data['skpd']     = $nama_skpds;
            $data['nm_jabatan']      = $nama_jabatan;
            $data['id_jabatan']      = $id_jabatan;
            $data['tmtjabatan']     = $this->input->post('edit_jabatan_tmt');
            $data['jenisjabatan']      = $this->input->post('edit_jabatan_jenis');
            $data['statusjabatan']      = $this->input->post('edit_jabatan_status');
            $data['pejabat']      = $this->input->post('edit_jabatan_pejabat');
            $data['eselon']      = $this->input->post('edit_jabatan_eselon');
            $data['nosk']      = $this->input->post('edit_jabatan_no_sk');
            $data['angkakredit']      = $this->input->post('edit_jabatan_angka_kredit');
            $data['ket']      = $this->input->post('edit_jataban_keterangan');
            $data['tglsk']      = $this->input->post('edit_jabatan_tanggal_sk');
            $data['id_unor_siasn']      = $this->input->post('id_unor_siasn');
            $data['updated_by']      = $this->general_library->getId();
            $data["gambarsk"] = $filename;
             $this->db->where('id', $id)
                ->update('db_pegawai.pegjabatan', $data);

        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

    }
    } else {
        $str = $this->input->post('jabatan_nama');
        if($str){
            $newStr = explode(";", $str,2);
            // dd($newStr);
            $id_jabatan = $newStr[0];
            $nama_jabatan = $newStr[1];
            $data['id_jabatan']      = $id_jabatan; 
        }
        if($nama_jabatan == null){
            $nama_jabatan = $this->input->post('teks_jabatan');
        } 

        $skpd = explode("/", $this->input->post('edit_jabatan_unit_kerja'));
            $id_skpd = $skpd[0];
            $nama_skpds = $skpd[1];


        $id = $datapost['id'];
        $data['id_unitkerja']     = $id_skpd;
        $data['skpd']     = $nama_skpds;
        $data['nm_jabatan']      =  $nama_jabatan;
        $data['tmtjabatan']     = $this->input->post('edit_jabatan_tmt');
        $data['jenisjabatan']      = $this->input->post('edit_jabatan_jenis');
        $data['statusjabatan']      = $this->input->post('edit_jabatan_status');
        $data['pejabat']      = $this->input->post('edit_jabatan_pejabat');
        $data['eselon']      = $this->input->post('edit_jabatan_eselon');
        $data['nosk']      = $this->input->post('edit_jabatan_no_sk');
        $data['angkakredit']      = $this->input->post('edit_jabatan_angka_kredit');
        $data['ket']      = $this->input->post('edit_jataban_keterangan');
        $data['tglsk']      = $this->input->post('edit_jabatan_tanggal_sk');
        $data['id_unor_siasn']      = $this->input->post('id_unor_siasn');
        $data['updated_by']      = $this->general_library->getId();
        $this->db->where('id', $id)
                ->update('db_pegawai.pegjabatan', $data);
    
        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

    }

    if($res['success']){
        $input_post = $this->input->post();
        $pegjabatan = $this->getJabatanPegawaiEdit($datapost['id']);

        if($pegjabatan && isset($pegjabatan[0]['id_siasn']) && $pegjabatan[0]['id_siasn']){
            $pegjabatan = $pegjabatan[0];

            // $jenis_jabatan = "4";
            // if($input_post['edit_jabatan_jenis'] == "00"){
            //     $jenis_jabatan = "1";
            // } else if($input_post['edit_jabatan_jenis'] == "10"){
            //     $jenis_jabatan = "2";
            // }

            $mEselon = $this->db->select('*')
                        ->from('db_pegawai.eselon')
                        ->where('id_eselon', $input_post['edit_jabatan_eselon'])
                        ->get()->row_array();

            if($id_jabatan){
                $dataJabatan = $this->db->select('*')
                                ->from('db_pegawai.jabatan')
                                ->where('id_jabatanpeg', $id_jabatan)
                                ->get()->row_array();

                if($dataJabatan && $dataJabatan['id_jabatan_siasn']){
                    $jenis_jabatan = "4";
                    if($dataJabatan['jenis_jabatan'] == "JFT"){
                        $jenis_jabatan = "2";
                    } else if($dataJabatan['jenis_jabatan'] == "Struktural"){
                        $jenis_jabatan = "1";
                    } else {
                        $jenis_jabatan = "4";
                    }

                    $update = [
                        "eselonId" => $mEselon ? $mEselon['id_eselon_siasn'] : null,
                        "id" => $pegjabatan['id_siasn'],
                        "instansiIndukId" => ID_INSTANSI_SIASN, 
                        "instansiId" => ID_INSTANSI_SIASN,
                        "jabatanFungsionalId" => $dataJabatan['jenis_jabatan'] == 'JFT' ? $dataJabatan['id_jabatan_siasn'] : null,
                        "jabatanFungsionalUmumId" => $dataJabatan['jenis_jabatan'] == 'JFU' ? $dataJabatan['id_jabatan_siasn'] : null,
                        "jabatanStrukturalId" => $dataJabatan['jenis_jabatan'] == 'Struktural' ? $dataJabatan['id_jabatan_siasn'] : null,
                        "jenisJabatan" => $jenis_jabatan,
                        "nomorSk" => $input_post['edit_jabatan_no_sk'],
                        // "path" => $path,
                        "pnsId" => $pegjabatan['id_pns_siasn'],
                        "satuanKerjaId" => ID_SATUAN_KERJA_SIASN,
                        "tanggalSk" => formatDateOnlyForEdit2($input_post['edit_jabatan_tanggal_sk']),
                        "tmtJabatan" => formatDateOnlyForEdit2($input_post['edit_jabatan_tmt']),
                        "tmtPelantikan" => formatDateOnlyForEdit2($input_post['edit_jabatan_tmt']),
                        "unorId" => $input_post['id_unor_siasn']
                    ];
                    
                    // $reqWs = $this->siasnlib->saveJabatan($update);
                    // if($reqWs['code'] == 1){
                    //     $res = array('msg' => 'Data di SILADEN berhasil disimpan tapi gagal menyimpan data di SIASN. '.$reqWs['data'], 'success' => false);
                    //     // $this->db->trans_rollback();
                    //     // return $res;    
                    // } else {
                    //     if($_FILES['file']['name'] != ""){
                    //         $url = ('arsipjabatan/'.$filename);
                    //         $request = [
                    //             'id_riwayat' => $pegjabatan['id_siasn'],
                    //             'id_ref_dokumen' => 872,
                    //             'file' => new CURLFile ($url)
                    //         ];
                    //         $reqWsDokumen = $this->siasnlib->uploadRiwayatDokumen($request);
                    //     }
                    // }
                    
                    // $updatedJabatan = $this->siasnlib->getJabatanByIdRiwayat($pegjabatan['id_siasn']);

                    // if($updatedJabatan['code'] == 0){
                    //     $newMeta = json_decode($updatedJabatan['data'], true);
                    //     $this->db->where('id', $pegjabatan['id'])
                    //             ->update('db_pegawai.pegjabatan', [
                    //                 'meta_data_siasn' => json_encode($newMeta['data']),
                    //                 'updated_by' => $this->general_library->getId()
                    //             ]);
                    // }
                } else {
                    // $res = array('msg' => 'Data gagal disimpan. Data Jabatan belum tersinkron dengan SIASN', 'success' => false);
                    // $this->db->trans_rollback();
                    // return $res;
                }
            } else {
                $res = array('msg' => 'Data gagal disimpan. Gagal menyimpan data di SIASN', 'success' => false);
                $this->db->trans_rollback();
                return $res;
            }  
        } else {
            // $res = array('msg' => 'Data gagal disimpan. Gagal menyimpan data di SIASN', 'success' => false);
            // $this->db->trans_rollback();
            // return $res;
        }   
    }

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $res = array('msg' => 'Data gagal disimpan', 'success' => false);
    } else {
        $this->db->trans_commit();
    }
    $id_peg = $datapost['id_peg'];
    $this->updateJabatan($id_peg);
    return $res;

   }

    public function tesUploadDokumenRiwayat(){
        $pegjabatan = $this->getJabatanPegawaiEdit('25113')[0];

        $url = ('arsipjabatan/'.$pegjabatan['gambarsk']);
        
        $request = [
            'id_riwayat' => $pegjabatan['id_siasn'],
            'id_ref_dokumen' => 872,
            'file' => new CURLFile ($url)
        ];
        // dd($request);
        $reqWs = $this->siasnlib->uploadRiwayatDokumen($request);
        dd($reqWs);
    }



       public function submitEditPangkat(){

        $datapost = $this->input->post();
        $this->db->trans_begin();
        $target_dir = './arsipelektronik/';
        // $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($_FILES['file']['name'] != ""){
          
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
        
        if($filename == ""){
            $filename = $_FILES['file']['name'];
        } 

        $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $filename = $random_number.$filename;

		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = '*';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE; 
        $config['file_name']            = "$filename";

		$this->load->library('upload', $config);

	

		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());
			// $data['token']    = $this->security->get_csrf_hash();
            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $dataFile 			= $this->upload->data();
            // $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            // $filename = $random_number.$filename;

            // $file_tmp = $_FILES['file']['tmp_name'];
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            // if($target_dir != null){
            //     unlink($target_dir."$nama_file");
            // }

            $id = $datapost['id'];
            $data["jenispengangkatan"] = $datapost["edit_jenis_pengangkatan"];
            $data["pangkat"] = $datapost["edit_pangkat"];
            $data["tmtpangkat"] = $datapost["edit_tmt_pangkat"];
            $data["masakerjapangkat"] = $datapost["edit_masa_kerja"];
            $data["pejabat"] = $datapost["edit_pejabat"];
            $data["nosk"] = $datapost["edit_no_sk"];
            $data["tglsk"] = $datapost["edit_tanggal_sk"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegpangkat', $data);
        

            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
   
		}
        } else {

            $id = $datapost['id'];
            $data["jenispengangkatan"] = $datapost["edit_jenis_pengangkatan"];
            $data["pangkat"] = $datapost["edit_pangkat"];
            $data["tmtpangkat"] = $datapost["edit_tmt_pangkat"];
            $data["masakerjapangkat"] = $datapost["edit_masa_kerja"];
            $data["pejabat"] = $datapost["edit_pejabat"];
            $data["nosk"] = $datapost["edit_no_sk"];
            $data["tglsk"] = $datapost["edit_tanggal_sk"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegpangkat', $data);
        
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            // $res['code'] = 1;
            // $res['message'] = 'Terjadi Kesalahan';
            // $res['data'] = null;
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }

        $id_peg = $datapost['id_peg'];
        $this->updatePangkat($id_peg);
    
        return $res;

       }


       public function submitEditBerkala(){

        $datapost = $this->input->post();
        $this->db->trans_begin();
        $target_dir = './arsipgjberkala/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
        $id_pegawai = $datapost["id_pegawai"];
        if($_FILES['file']['name'] != ""){
          
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } else {
                
            }

            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename";
    
		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $file_tmp = $_FILES['file']['tmp_name'];
            // $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            // $filename = $random_number.$filename;

            
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            $data["pangkat"] = $datapost["edit_gb_pangkat"];
            $data["masakerja"] = $datapost["edit_gb_masa_kerja"];
            $data["pejabat"] = "WALI KOTA";
            $data["nosk"] = $datapost["edit_gb_no_sk"];
            $data["tglsk"] = $datapost["edit_gb_tanggal_sk"];
            $data["tmtgajiberkala"] = $datapost["edit_tmt_gaji_berkala"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.peggajiberkala', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data["pangkat"] = $datapost["edit_gb_pangkat"];
            $data["masakerja"] = $datapost["edit_gb_masa_kerja"];
            $data["pejabat"] = $datapost["edit_gb_pejabat"];
            $data["nosk"] = $datapost["edit_gb_no_sk"];
            $data["tglsk"] = $datapost["edit_gb_tanggal_sk"];
            $data["tmtgajiberkala"] = $datapost["edit_tmt_gaji_berkala"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.peggajiberkala', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
            $this->updateBerkala($id_pegawai);
        }
    
        return $res;

       }



       public function submitEditPendidikan(){

        $datapost = $this->input->post();
        $this->db->trans_begin();
        $target_dir = './arsippendidikan/';
        $filename = $this->input->post('gambarsk');
       
        if($_FILES['file']['name'] != ""){
          
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 

            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
        
		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = 'pdf';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE; 
        $config['file_name']            = "$filename";

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            $data["tktpendidikan"] = $datapost["edit_pendidikan_tingkat"];
            $data["jurusan"] = $datapost["edit_pendidikan_jurusan"];
            $data["fakultas"] = $datapost["edit_pendidikan_fakultas"];
            $data["namasekolah"] = $datapost["edit_pendidikan_nama_sekolah_universitas"];
            $data["pimpinansekolah"] = $datapost["edit_pendidikan_nama_pimpinan"];
            $data["tahunlulus"] = $datapost["edit_pendidikan_tahun_lulus"];
            $data["noijasah"] = $datapost["edit_pendidikan_no_ijazah"];
            $data["tglijasah"] = $datapost["edit_pendidikan_tanggal_ijazah"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegpendidikan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data["tktpendidikan"] = $datapost["edit_pendidikan_tingkat"];
            $data["jurusan"] = $datapost["edit_pendidikan_jurusan"];
            $data["fakultas"] = $datapost["edit_pendidikan_fakultas"];
            $data["namasekolah"] = $datapost["edit_pendidikan_nama_sekolah_universitas"];
            $data["pimpinansekolah"] = $datapost["edit_pendidikan_nama_pimpinan"];
            $data["tahunlulus"] = $datapost["edit_pendidikan_tahun_lulus"];
            $data["noijasah"] = $datapost["edit_pendidikan_no_ijazah"];
            $data["tglijasah"] = $datapost["edit_pendidikan_tanggal_ijazah"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegpendidikan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }


       public function submitEditCuti(){

        $datapost = $this->input->post();
       
        $this->db->trans_begin();
        $target_dir = './arsipcuti/';
        $filename = $this->input->post('gambarsk');
       
        if($_FILES['file']['name'] != ""){
            
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = 'pdf';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);
            $res = $this->dokumenlib->setDokumenWs('POST',[
                'username' => "199401042020121011",
                'password' => "039945c6ccf8669b8df44612765a492a",
                'filename' => $path.$filename,
                'docfile'  => $base64
            ]);
           
            $id = $datapost['id'];
            $data["jeniscuti"] = $datapost["edit_cuti_jenis"];
            // $data["lamacuti"] = $datapost["edit_pendidikan_jurusan"];
            $data["tglmulai"] = $datapost["edit_cuti_tglmulai"];
            $data["tglselesai"] = $datapost["edit_cuti_tglselesai"];
            $data["nosttpp"] = $datapost["edit_cuti_nosurat"];
            $data["tglsttpp"] = $datapost["edit_cuti_tglsurat"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegcuti', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
          
            $id = $datapost['id'];
            $data["jeniscuti"] = $datapost["edit_cuti_jenis"];
            // $data["lamacuti"] = $datapost["edit_pendidikan_jurusan"];
            $data["tglmulai"] = $datapost["edit_cuti_tglmulai"];
            $data["tglselesai"] = $datapost["edit_cuti_tglselesai"];
            $data["nosttpp"] = $datapost["edit_cuti_nosurat"];
            $data["tglsttpp"] = $datapost["edit_cuti_tglsurat"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegcuti', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }


       public function submitEditDiklat(){

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $target_dir = './arsipdiklat/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($_FILES['file']['name'] != ""){
       
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename";

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $file_tmp = $_FILES['file']['tmp_name'];
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            $data["jenisdiklat"] = $datapost["edit_diklat_jenis"];
            if(isset($datapost["edit_diklat_jenjang"])){
                $data["jenjang_diklat"] = $datapost["edit_diklat_jenjang"];
            }
            $data["nm_diklat"] = $datapost["edit_diklat_nama"];
            $data["tptdiklat"] = $datapost["edit_diklat_tempat"];
            $data["penyelenggara"] = $datapost["edit_diklat_penyelenggara"];
            $data["angkatan"] = $datapost["edit_diklat_angkatan"];
            $data["jam"] = $datapost["edit_diklat_jam"];
            $data["tglmulai"] = $datapost["edit_diklat_tangal_mulai"];
            $data["tglselesai"] = $datapost["edit_diklat_tanggal_selesai"];
            $data["nosttpp"] = $datapost["edit_diklat_no_sttpp"];
            $data["tglsttpp"] = $datapost["edit_diklat_tanggal_sttpp"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegdiklat', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data["jenisdiklat"] = $datapost["edit_diklat_jenis"];
            if(isset($datapost["edit_diklat_jenjang"])){
                $data["jenjang_diklat"] = $datapost["edit_diklat_jenjang"];
            }
            $data["nm_diklat"] = $datapost["edit_diklat_nama"];
            $data["tptdiklat"] = $datapost["edit_diklat_tempat"];
            $data["penyelenggara"] = $datapost["edit_diklat_penyelenggara"];
            $data["angkatan"] = $datapost["edit_diklat_angkatan"];
            $data["jam"] = $datapost["edit_diklat_jam"];
            $data["tglmulai"] = $datapost["edit_diklat_tangal_mulai"];
            $data["tglselesai"] = $datapost["edit_diklat_tanggal_selesai"];
            $data["nosttpp"] = $datapost["edit_diklat_no_sttpp"];
            $data["tglsttpp"] = $datapost["edit_diklat_tanggal_sttpp"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegdiklat', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditDisiplin(){

        $datapost = $this->input->post();
     
         $getpotongan = $this->db->select('*')
                                            ->from('db_pegawai.jhd')
                                            ->where('id_jhd', $datapost['edit_disiplin_jenjang'])
                                            ->get()->row_array();
         
      
        $this->db->trans_begin();
        $target_dir = './arsipdisiplin/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($_FILES['file']['name'] != ""){
       
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename";

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
           
           
            $id = $datapost['id'];

            $data['besar_potongan']         = $getpotongan['besar_potongan'];
            $data['lama_potongan']         = $getpotongan['lama_potongan'];
            $data['hd']         = $this->input->post('edit_disiplin_jenis');
            $data['jhd']         = $this->input->post('edit_disiplin_jenjang');
            $data['jp']         = $this->input->post('edit_disiplin_nama');
            $data['nosurat']         = $this->input->post('edit_disiplin_nosurat');
            $data['tglsurat']         = $this->input->post('edit_disiplin_tglsurat');
            $data['tmt']         = $this->input->post('edit_disiplin_tmt');
            $data['tgl_mulaiberlaku']         = $this->input->post('edit_disiplin_tgl_mulaiberlaku');
            $data['tgl_selesaiberlaku']         = $this->input->post('edit_disiplin_tgl_selesaiberlaku');
            $data["gambarsk"]     = $filename;
            $data['created_by']      = $this->general_library->getId();
            $data['status']      = 2;
            $data['tanggal_verif']      = date('Y-m-d H:i:s');
            $data['id_m_user_verif']      = $this->general_library->getId();
            
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegdisiplin', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data['besar_potongan']         = $getpotongan['besar_potongan'];
            $data['lama_potongan']         = $getpotongan['lama_potongan'];
            $data['hd']         = $this->input->post('edit_disiplin_jenis');
            $data['jhd']         = $this->input->post('edit_disiplin_jenjang');
            $data['jp']         = $this->input->post('edit_disiplin_nama');
            $data['nosurat']         = $this->input->post('edit_disiplin_nosurat');
            $data['tglsurat']         = $this->input->post('edit_disiplin_tglsurat');
            $data['tmt']         = $this->input->post('edit_disiplin_tmt');
            $data['tgl_mulaiberlaku']         = $this->input->post('edit_disiplin_tgl_mulaiberlaku');
            $data['tgl_selesaiberlaku']         = $this->input->post('edit_disiplin_tgl_selesaiberlaku');
            $data['created_by']      = $this->general_library->getId();
            $data['status']      = 2;
            $data['tanggal_verif']      = date('Y-m-d H:i:s');
            $data['id_m_user_verif']      = $this->general_library->getId();
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegdisiplin', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }


       public function submitEditOrganisasi(){

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $target_dir = './arsiporganisasi/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($_FILES['file']['name'] != ""){
       
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename";

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $file_tmp = $_FILES['file']['tmp_name'];
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            $data["jenis_organisasi"] = $datapost["edit_jenis_organisasi"];
            $data["nama_organisasi"] = $datapost["edit_nama_organisasi"];
            $data["id_jabatan_organisasi"] = $datapost["edit_id_jabatan_organisasi"];
            $data["tglmulai"] = $datapost["edit_tglmulai"];
            $data["tglselesai"] = $datapost["edit_tglselesai"];
            $data["pemimpin"] = $datapost["edit_pemimpin"];
            $data["tempat"] = $datapost["edit_tempat"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegorganisasi', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data["jenis_organisasi"] = $datapost["edit_jenis_organisasi"];
            $data["nama_organisasi"] = $datapost["edit_nama_organisasi"];
            $data["id_jabatan_organisasi"] = $datapost["edit_id_jabatan_organisasi"];
            $data["tglmulai"] = $datapost["edit_tglmulai"];
            $data["tglselesai"] = $datapost["edit_tglselesai"];
            $data["pemimpin"] = $datapost["edit_pemimpin"];
            $data["tempat"] = $datapost["edit_tempat"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegorganisasi', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }


       public function submitEditPenghargaan(){

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $target_dir = './arsippenghargaan/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($_FILES['file']['name'] != ""){
       
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename";

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $file_tmp = $_FILES['file']['tmp_name'];
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            $data["nm_pegpenghargaan"] = $datapost["edit_nm_pegpenghargaan"];
            $data["nosk"] = $datapost["edit_nosk"];
            $data["tglsk"] = $datapost["edit_tglsk"];
            $data["tahun_penghargaan"] = $datapost["edit_tahun_penghargaan"];
            $data["lingkup_penghargaan"] = $datapost["edit_lingkup_penghargaan"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegpenghargaan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data["nm_pegpenghargaan"] = $datapost["edit_nm_pegpenghargaan"];
            $data["nosk"] = $datapost["edit_nosk"];
            $data["tglsk"] = $datapost["edit_tglsk"];
            $data["tahun_penghargaan"] = $datapost["edit_tahun_penghargaan"];
             $data["lingkup_penghargaan"] = $datapost["edit_lingkup_penghargaan"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegpenghargaan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditSkp(){

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $target_dir = './arsipskp/';
        // $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
        $filename = $datapost['id']."_SKP.pdf"; 

            // if($filename == ""){
            //     $filename = $_FILES['file']['name'];
            // } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9));
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename";

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            $id = $datapost['id'];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegskp', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
      

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditSumjan(){

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $target_dir = './arsipsumpah/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($_FILES['file']['name'] != ""){
       
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $file_tmp = $_FILES['file']['tmp_name'];
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            $data["sumpahpeg"] = $datapost["edit_sumpahpeg"];
            $data["pejabat"] = $datapost["edit_pejabat"];
            $data["noba"] = $datapost["edit_noba"];
            $data["tglba"] = $datapost["edit_tglba"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegsumpah', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data["sumpahpeg"] = $datapost["edit_sumpahpeg"];
            $data["pejabat"] = $datapost["edit_pejabat"];
            $data["noba"] = $datapost["edit_noba"];
            $data["tglba"] = $datapost["edit_tglba"];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegsumpah', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditTimKerja(){

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $target_dir = './arsiptimkerja/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($_FILES['file']['name'] != ""){
       
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $file_tmp = $_FILES['file']['tmp_name'];
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            $data["nm_timkerja"] = $datapost["edit_nama_timkerja"];
            $data["jabatan"] = $datapost["edit_jabatan_timkerja"];
            $data["lingkup_timkerja"] = $datapost["edit_ruanglingkup"];
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegtimkerja', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            $data["nm_timkerja"] = $datapost["edit_nama_timkerja"];
            $data["jabatan"] = $datapost["edit_jabatan_timkerja"];
            $data["lingkup_timkerja"] = $datapost["edit_ruanglingkup"];
           
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegtimkerja', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditKeluarga(){

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $target_dir = './arsipkeluarga/';
        // $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
       
        if($this->input->post('hubkel_edit') == 20 || $this->input->post('hubkel_edit') == 30 || $this->input->post('hubkel_edit') == 40 ){
        if($_FILES['file']['name'] != ""){
            $filename = str_replace(' ', '', $_FILES['file']['name']);
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            
           
            $id = $datapost['id'];
           
                $data['hubkel']      = $this->input->post('hubkel_edit');
                $data['namakel']      = $this->input->post('namakel_edit');
                $data['tptlahir']      = $this->input->post('tptlahir_edit');
                $data['tgllahir']      = $this->input->post('tgllahir_edit');
                $data['pendidikan']      = $this->input->post('pendidikan_edit');
                $data['pekerjaan']      = $this->input->post('pekerjaan_edit');
    
                 if($this->input->post('hubkel_edit') == 20 || $this->input->post('hubkel_edit') || 30){
                    $data['pasangan_ke']      = $this->input->post('pasangan_ke_edit');
                    $data['tglnikah']      = $this->input->post('tglnikah_edit');
                    $data['gambarsk']         = $filename;
                 }
    
                 if($this->input->post('hubkel') == 40){
                    $data['statusanak']      = $this->input->post('statusanak_edit');
                    $data['nama_ortu_anak']      = $this->input->post('nama_ortu_anak_edit');
                    $data['gambarsk']         = $filename;
                 }
                

            $this->db->where('id', $id)
                    ->update('db_pegawai.pegkeluarga', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
                $data['hubkel']      = $this->input->post('hubkel_edit');
                $data['namakel']      = $this->input->post('namakel_edit');
                $data['tptlahir']      = $this->input->post('tptlahir_edit');
                $data['tgllahir']      = $this->input->post('tgllahir_edit');
                $data['pendidikan']      = $this->input->post('pendidikan_edit');
                $data['pekerjaan']      = $this->input->post('pekerjaan_edit');
    
                 if($this->input->post('hubkel_edit') == 20 || $this->input->post('hubkel_edit') || 30){
                    $data['pasangan_ke']      = $this->input->post('pasangan_ke_edit');
                    $data['tglnikah']      = $this->input->post('tglnikah_edit');
                 }
    
                 if($this->input->post('hubkel_edit') == 40){
                    $data['statusanak']      = $this->input->post('statusanak_edit');
                    $data['nama_ortu_anak']      = $this->input->post('nama_ortu_anak_edit');
                 }
                

            $this->db->where('id', $id)
                    ->update('db_pegawai.pegkeluarga', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        }
           
        } else {
            $id = $datapost['id'];
            $data['hubkel']      = $this->input->post('hubkel_edit');
            $data['namakel']      = $this->input->post('namakel_edit');
            $data['tptlahir']      = $this->input->post('tptlahir_edit');
            $data['tgllahir']      = $this->input->post('tgllahir_edit');
            $data['pendidikan']      = $this->input->post('pendidikan_edit');
            $data['pekerjaan']      = $this->input->post('pekerjaan_edit');
           
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegkeluarga', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditArsipLain(){

        $datapost = $this->input->post();
        $this->db->trans_begin();
        $target_dir = './arsiplain/';
        $filename = str_replace(' ', '', $this->input->post('gambarsk')); 
        
       
        if($_FILES['file']['name'] != ""){
       
            if($filename == ""){
                $filename = $_FILES['file']['name'];
            } 
           
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number.$filename;
    
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            // $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            // $filename = $this->general_library->getId().$random_number.$filename;

            // $file_tmp = $_FILES['file']['tmp_name'];
            // $data_file = file_get_contents($file_tmp);
            // $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            // $path = substr($target_dir,2);
            // $res = $this->dokumenlib->setDokumenWs('POST',[
            //     'username' => "199401042020121011",
            //     'password' => "039945c6ccf8669b8df44612765a492a",
            //     'filename' => $path.$filename,
            //     'docfile'  => $base64
            // ]);
           
            $id = $datapost['id'];
            if(isset($datapost['arsip_tahun_edit'])){
            $data["tahun"] = $datapost['arsip_tahun_edit'];
            }
            $data["gambarsk"] = $filename;
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegarsip', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        } else {
            $id = $datapost['id'];
            if(isset($datapost['arsip_tahun_edit'])){
            $data["tahun"] = $datapost['arsip_tahun_edit'];
            $this->db->where('id', $id)
                    ->update('db_pegawai.pegarsip', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            } else {
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

    public function getDataSatyalencanaPegawai($nip){
        return $this->db->select('a.*, c.nama_satya_lencana')
                        ->from('db_pegawai.pegpenghargaan a')
                        ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                        ->join('m_satyalencana c', 'a.id_m_satyalencana = c.id')
                        ->where('b.nipbaru_ws', $nip)
                        ->where('a.flag_active', 1)
                        ->where('a.status = 2')
                        ->where('a.id_m_satyalencana IS NOT NULL')
                        ->order_by('a.id_m_satyalencana', 'asc')
                        ->get()->result_array();
    }

    public function getDataDisiplinSedangBerat($id){
        return $this->db->select('a.*')
                        ->from('db_pegawai.pegdisiplin a')
                        ->where('a.id_pegawai', $id)
                        ->where('a.flag_active', 1)
                        ->where('a.status = 2')
                        ->where_in('a.hd',[20,30])
                        ->where('a.tgl_mulaiberlaku <', date('Y-m-d'))
                        ->where('a.tgl_selesaiberlaku >', date('Y-m-d'))
                        ->order_by('a.tgl_selesaiberlaku', 'desc')
                        ->limit(1)
                        ->get()->result_array();
    }

    public function loadDataDrh($nip){
        $rs['riwayat_pendidikan'] = null;
        $rs['riwayat_pangkat'] = null;
        $rs['riwayat_diklat'] = null;
        $rs['riwayat_jabatan'] = null;
        $rs['riwayat_keluarga'] = null;

        $rs['data_pegawai'] = $this->db->select('a.*, j.nm_tktpendidikan, b.nm_unitkerja, c.nama_jabatan, d.nm_pangkat, e.nm_agama,
                                f.nama_kelurahan, g.nama_kecamatan, h.nama_kabupaten_kota, i.nm_sk')
                                ->from('db_pegawai.pegawai a')
                                ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                                ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                                ->join('db_pegawai.pangkat d', 'a.pangkat = d.id_pangkat')
                                ->join('db_pegawai.agama e', 'a.agama = e.id_agama')
                                ->join('m_kelurahan f', 'a.id_m_kelurahan = f.id', 'left')
                                ->join('m_kecamatan g', 'a.id_m_kecamatan = g.id', 'left')
                                ->join('m_kabupaten_kota h', 'a.id_m_kabupaten_kota = h.id', 'left')
                                ->join('db_pegawai.statuskawin i', 'a.status = i.id_sk')
                                ->join('db_pegawai.tktpendidikan j', 'a.pendidikan = j.id_tktpendidikan', 'left')
                                ->where('a.nipbaru_ws', $nip)
                                ->get()->row_array();

        if($rs['data_pegawai']){
            $rs['riwayat_pendidikan'] = $this->db->select('a.*, c.nm_tktpendidikanb')
                                            ->from('db_pegawai.pegpendidikan a')
                                            ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                            ->join('db_pegawai.tktpendidikanb c', 'a.tktpendidikan = c.id_tktpendidikanb')
                                            ->where('b.id_peg', $rs['data_pegawai']['id_peg'])
                                            ->order_by('tahunlulus', 'asc')
                                            ->get()->result_array();

           
        }
        return $rs;
    }

    public function loadDataDrhSatyalencana($nip){
        $rs['riwayat_pendidikan'] = null;
        $rs['riwayat_pangkat'] = null;
        $rs['riwayat_diklat'] = null;
        $rs['riwayat_jabatan'] = null;
        $rs['riwayat_keluarga'] = null;

        $rs['data_pegawai'] = $this->db->select('a.*, j.nm_tktpendidikan, b.nm_unitkerja, c.nama_jabatan, d.nm_pangkat, e.nm_agama,
                                f.nama_kelurahan, g.nama_kecamatan, h.nama_kabupaten_kota, i.nm_sk,
                                (SELECT CONCAT(aa.nm_jabatan,"|",aa.nosk,"|",aa.tglsk) from db_pegawai.pegjabatan as aa where a.id_peg = aa.id_pegawai and aa.flag_active in (1,2) and aa.status = 2 and aa.statusjabatan not in (2,3) ORDER BY aa.tmtjabatan desc limit 1) as data_jabatan,
                                (SELECT CONCAT(cc.nm_pangkat,"|",bb.nosk,"|",bb.tglsk) from db_pegawai.pegpangkat as bb
                                 join db_pegawai.pangkat as cc on bb.pangkat = cc.id_pangkat where a.id_peg = bb.id_pegawai and bb.flag_active = 1 and bb.status = 2  ORDER BY bb.tmtpangkat desc limit 1) as data_pangkat')
                                ->from('db_pegawai.pegawai a')
                                ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                                ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                                ->join('db_pegawai.pangkat d', 'a.pangkat = d.id_pangkat')
                                ->join('db_pegawai.agama e', 'a.agama = e.id_agama')
                                ->join('m_kelurahan f', 'a.id_m_kelurahan = f.id', 'left')
                                ->join('m_kecamatan g', 'a.id_m_kecamatan = g.id', 'left')
                                ->join('m_kabupaten_kota h', 'a.id_m_kabupaten_kota = h.id', 'left')
                                ->join('db_pegawai.statuskawin i', 'a.status = i.id_sk')
                                ->join('db_pegawai.tktpendidikan j', 'a.pendidikan = j.id_tktpendidikan', 'left')
                                ->where('a.nipbaru_ws', $nip)
                                ->get()->row_array();

        if($rs['data_pegawai']){
            $rs['riwayat_satyalencana'] = $this->db->select('a.*,c.*')
                                            ->from('db_pegawai.pegpenghargaan a')
                                            ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                            ->join('db_efort.m_satyalencana c', 'a.id_m_satyalencana = c.id')
                                            ->where('b.id_peg', $rs['data_pegawai']['id_peg'])
                                            ->where('a.status', 2)
                                            ->where('a.flag_active', 1)
                                            ->order_by('a.tglsk', 'desc')
                                            ->get()->result_array();

            $rs['riwayat_disiplin'] = $this->db->select('a.*,c.nama, a.tgl_selesaiberlaku')
                                            ->from('db_pegawai.pegdisiplin a')
                                            ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                            ->join('db_pegawai.hd c', 'a.hd = c.idk')
                                            ->where('b.id_peg', $rs['data_pegawai']['id_peg'])
                                            ->where('a.status', 2)
                                            ->where('a.flag_active', 1)  
                                            ->where('a.hd !=', 10)
                                            ->order_by('a.tglsurat', 'desc')
                                            ->get()->result_array();
            $rs['riwayat_cuti'] = $this->db->select('a.*')
                                            ->from('db_pegawai.pegcuti a')
                                            ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                                            ->where('b.id_peg', $rs['data_pegawai']['id_peg'])
                                            ->where('a.status', 2)
                                            ->where('a.flag_active', 1)  
                                            ->where('a.jeniscuti', 50)
                                            ->order_by('a.tglsttpp', 'desc')
                                            ->get()->result_array();
           
        }
        return $rs;
    }
       function getMasterBidang($skpd){
        $this->db->select('*')
        ->where('id_unitkerja',$skpd)
        ->where('flag_active',1)
        ->from('db_efort.m_bidang');
        return $this->db->get()->result_array(); 
       }

            function getMasterSubBidang($id)
            {        
                $this->db->select('id, nama_sub_bidang');
                $this->db->where('id_m_bidang', $id);
                $this->db->where('flag_active', 1);
                $this->db->order_by('id', 'asc');
                $fetched_records = $this->db->get('m_sub_bidang');
                $datasub = $fetched_records->result_array();

                $data = array();
                foreach ($datasub as $sub) {
                    $data[] = array("id" => $sub['id'], "nama_sub_bidang" => $sub['nama_sub_bidang']);
                }
                return $data;
            }

       function getBidang($id){
            $this->db->select('a.id_m_bidang,a.id_m_sub_bidang, b.id_unitkerja')
                ->join('db_efort.m_bidang as b', 'a.id_m_bidang = b.id','left')
                ->from('db_efort.m_user a')
                ->where('a.id', $id);
            return $this->db->get()->row_array();
       }

       function getVerifLayanan($id){
        $id_layanan[] = null;
        if($this->general_library->isHakAkses('verifikasi_permohonan_salinan_sk')){
            $id_layanan[] = 11;
        }

        if($this->general_library->getId() != 78 AND $this->general_library->getId() != 87){
        if($this->general_library->isHakAkses('verifikasi_pengajuan_kenaikan_pangkat')){
            // $id_layanan = array(6,7,8,9);
            $id_layanan[] = 6;
            $id_layanan[] = 7;
            $id_layanan[] = 8;
            $id_layanan[] = 9;
            $id_layanan[] = 29;
            $id_layanan[] = 32;
        }

        if($this->general_library->isHakAkses('verifikasi_ujian_dinas')){
            $id_layanan[] = 18;
            $id_layanan[] = 19;
            $id_layanan[] = 20;
        }

        if($this->general_library->isHakAkses('verifikasi_layanan_jabatan_fungsional')){
            $id_layanan[] = 12;
            $id_layanan[] = 13;
            $id_layanan[] = 14;
            $id_layanan[] = 15;
            $id_layanan[] = 16;
            $id_layanan[] = 30;

        }

         if($this->general_library->isHakAkses('verifikasi_peningkatan_penambahan_gelar')){
            $id_layanan[] = 21;
        }

        if($this->general_library->isHakAkses('verifikasi_layanan_suket_pidana_hukdis')){
            $id_layanan[] = 23;
        }

         if($this->general_library->isHakAkses('verifikasi_layanan_suket_tidak_tubel')){
            $id_layanan[] = 24;
            $id_layanan[] = 25;
            $id_layanan[] = 26;
            $id_layanan[] = 27;
         }

        if($this->general_library->isHakAkses('verifikasi_pengajuan_mutasi_pindah_masuk')){
            $id_layanan[] = 28;
        }

        if($this->general_library->isHakAkses('verifikasi_cpns_pns')){
            $id_layanan[] = 35;
        }

        if($this->general_library->isHakAkses('verifikasi_pengajuan_satyalancana')){
            $id_layanan[] = 36;
            $id_layanan[] = 37;
            $id_layanan[] = 38;
        }

        if($this->general_library->isHakAkses('verifikasi_layanan_kontrak_pppk_pw')){
            $id_layanan[] = 40;
        }

         if($this->general_library->isHakAkses('verifikasi_layanan_dispensasi')){
            $id_layanan[] = 39;
        }


        }

       

        if($this->general_library->isHakAkses('verifikasi_perbaikan_data_kepegawaian')){
            $id_layanan[] = 10;
        }

        if($this->general_library->isHakAkses('verifikasi_pengajuan_karis_karsu')){
            $id_layanan[] = 1;
        }

        if($this->general_library->isHakAkses('admin_pengajuan_cuti')){
            $id_layanan[] = 34;
        }

        



      

   
        $this->db->select('*, a.id as id_t_layanan, a.created_date as tanggal_pengajuan')
            ->join('db_efort.m_layanan as b', 'a.id_m_layanan = b.id')
            ->join('db_efort.m_user as c', 'a.id_m_user = c.id')
            ->from('db_efort.t_layanan a')
            ->where('a.status', 0)
            ->where('a.flag_active', 1)
            ->where_in('a.id_m_layanan',$id_layanan)
            ->order_by('a.created_date', 'desc');
            // ->where_in('a.id_m_layanan',$id_layanan)
            // ->group_by('a.id_m_layanan');
        
            // if($this->general_library->isHakAkses('verifikasi_pengajuan_kenaikan_pangkat')){
            //     $this->db->group_start(); 
            //     $this->db->or_where('a.id_m_layanan',6);
            //     $this->db->group_end(); 
            // }
            
        return $this->db->get()->result_array();
   }

   function getVerifLayananPensiun($id){

    $id_layanan[] = null;
    if($this->general_library->isHakAkses('verifikasi_permohonan_pensiun')){
        if($this->general_library->getId() != 78){
        $id_layanan[] = 17;
    }
    }

    $this->db->select('*, a.id as id_t_layanan, a.created_date as tanggal_pengajuan')
        ->join('db_efort.m_layanan as b', 'a.jenis_pensiun = b.id')
        ->join('db_efort.m_user as c', 'a.id_m_user = c.id')
        ->join('db_efort.t_checklist_pensiun as d', 'c.username = d.nip','left')
        ->from('db_efort.t_pensiun a')
        ->where('a.status', 0)
        ->where('a.flag_active', 1)
        ->where('d.id is null')
        ->where_in('a.jenis_pensiun',$id_layanan)
        ->order_by('a.created_date', 'desc');
        
    return $this->db->get()->result_array();
}




       public function submiDataBidang(){
    
        $datapost = $this->input->post();
        
        $this->db->trans_begin();
    
        $id = $this->general_library->getId();
        
        $data["id_m_bidang"] = $datapost["id_m_bidang"];
        $data["id_m_sub_bidang"] = $datapost["id_m_sub_bidang"];
    
        $this->db->where('id', $id)
                ->update('m_user', $data);
    
        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
    
    
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            // $res['code'] = 1;
            // $res['message'] = 'Terjadi Kesalahan';
            // $res['data'] = null;
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

    public function getSisaCuti($id_m_user = 0){
        $this->db->trans_begin();

        if($id_m_user == 0){
            $id_m_user = $this->general_library->getId();
        }
        $total_year = 3;
        $tahunIni = date('Y');
        // if($this->general_library->isProgrammer()){
        //     $tahunIni = 2026;
        // }
        $yearlist = null;
        for($i = $total_year-1; $i >= 0; $i--){
            $tahun = $tahunIni-$i;
            $yearlist[$tahun] = null;
            $dataSisaCuti = $this->db->select('*')
                                    ->from('t_sisa_cuti')
                                    ->where('tahun', $tahun)
                                    ->where('id_m_user', $id_m_user)
                                    ->where('flag_active', 1)
                                    ->get()->row_array();
            if($dataSisaCuti){
                $yearlist[$tahun] = $dataSisaCuti;
                if($tahun != $tahunIni){
                    if($dataSisaCuti['sisa'] > 6){ //jika lebih dari 6, maka ubah menjadi sisa 6
                        $yearlist[$tahun]['sisa'] = 6;

                        $this->db->where('id', $dataSisaCuti['id'])
                                ->update('t_sisa_cuti', [
                                    'sisa' => 6,
                                    'updated_by' => $this->general_library->getId()
                                ]);
                    }
                }
            } else {
                $jatah = 12;
                if($tahun != $tahunIni){
                    $jatah = 6;
                    $dataInsert = [
                        'id_m_user' => $id_m_user,
                        'tahun' => $tahun,
                        'jatah' => $jatah,
                        'sisa' => $jatah,
                        'created_by' => $this->general_library->getId(),
                    ];
                } else {
                    $cuti_bersama = $this->db->select('*')
                                ->from('t_hari_libur')
                                ->where('tahun', $tahun)
                                ->where('flag_active', 1)
                                ->where('flag_potong_cuti', 1)
                                ->get()->result_array();

                    $dataPotongCuti = $this->db->select('*')
                                        ->from('t_potong_cuti')
                                        ->where('id_m_user', $id_m_user)
                                        ->where('flag_active', 1)
                                        ->where('flag_executed', 0)
                                        ->get()->row_array();
                    $potongCuti = $dataPotongCuti ? $dataPotongCuti['jumlah'] : 0;
                    if($dataPotongCuti){
                        $this->db->where('id', $dataPotongCuti['id'])
                                ->update('t_potong_cuti', [
                                    'flag_executed' => 1
                                ]);
                    }

                    $dataInsert = [
                        'id_m_user' => $id_m_user,
                        'tahun' => $tahun,
                        'jatah' => $jatah,
                        'sisa' => $jatah - count($cuti_bersama) - $potongCuti,
                        'created_by' => $this->general_library->getId(),
                    ];
                }
                $this->db->insert('t_sisa_cuti', $dataInsert);
                $yearlist[$tahun] = $dataInsert;
            }
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
        return $yearlist;
    }

    public function getProgressCutiAktif($id){
        // $nomor = '6282115407812';
        // dd('0'.substr($nomor, 2, strlen($nomor)-1));
        $progress = $this->loadProgressCuti($id);
        $result['before'] = null;
        $result['current'] = null;
        $result['next'] = null;
        $result['list'] = null;
        $result['indexAktif'] = 0;
        if($progress){
            $i = 0;
            foreach($progress as $pr){
                if($pr['flag_verif'] == 0 && $result['current'] == null){
                    $result['current'] = $progress[$i];
                    $result['indexAktif'] = $pr['urutan'];
                }
                $result['list'][$pr['urutan']] = $pr;
                $i++;
            }

            if($result['current'] == null){
                // $result['before'] = null;
                // $result['current'] = $progress[0];
            } else {
                if(isset($result['list'][$result['indexAktif']-1])){
                    $result['before'] = $result['list'][$result['indexAktif']-1]; // ambil next dari current
                }
            }

            if($result['current'] && isset($progress[$result['current']['urutan']])){
                $result['next'] = $progress[$result['current']['urutan']]; // ambil next dari current
            }
        }

        return $result;
    }

    public function verifPermohonanCutiFromWa($resp, $chat, $flag_prog = 0){
        $this->db->trans_begin();
        $dataCuti = $this->db->select('a.*, c.skpd, b.user_id_telegram')
                            ->from('t_pengajuan_cuti a')
                            ->join('m_user b', 'a.id_m_user = b.id')
                            ->join('db_pegawai.pegawai c', 'c.nipbaru_ws = b.username')
                            ->where('a.id', $resp['cuti']['id'])
                            ->get()->row_array();

        $progress = $this->getProgressCutiAktif($resp['cuti']['id']);
        if($flag_prog == 1){
            dd($progress);
        }
        $flag_reply_thankyou = 1;

        $nomor_sender = '0'.substr($chat->from, 2, strlen($chat->from)-1);

        // cek jika pengirim adalah progress yang aktif
        if($progress['indexAktif'] == 0){ // verifikasi sudah selesai
            $exists = $this->db->select('*')
                            ->from('t_pengajuan_cuti')
                            ->where('id', $resp['cuti']['id'])
                            ->get()->row_array();

            $ket_tambahan = '';
            if($exists){
                $ket_tambahan = 'Proses telah disetujui, silahkan menjalankan Cuti. SK Cuti sedang menunggu Digital Signature oleh Kepala BKPSDM Kota Manado.';
                if($exists['url_sk']){
                    $ket_tambahan = 'SK Cuti sudah ditandatangani secara digital oleh Kepala BKPSDM Kota Manado.';
                }
            }

            $replyToVerifikator = 'Mohon maaf, Proses Verifikasi sudah selesai. '.$ket_tambahan;
            $cronWaVerifikator = [
                'sendTo' => ($chat->from),
                'message' => trim($replyToVerifikator.FOOTER_MESSAGE_CUTI),
                'type' => 'text',
                'ref_id' => $resp['cuti']['id'],
                'jenis_layanan' => 'Cuti'
            ];
            $this->db->insert('t_cron_wa', $cronWaVerifikator);
        } else if($progress['current']['nohp'] != $nomor_sender){ // nomor hp tidak sesuai
            $replyToVerifikator = 'Mohon maaf, Anda tidak memiliki akses untuk melakukan verifikasi pada tahapan ini. Progress Cuti saat ini: "'.$progress['current']['keterangan'].'"';
            $cronWaVerifikator = [
                'sendTo' => ($chat->from),
                'message' => trim($replyToVerifikator.FOOTER_MESSAGE_CUTI),
                'type' => 'text',
                'ref_id' => $resp['cuti']['id'],
                'jenis_layanan' => 'Cuti'
            ];
            $this->db->insert('t_cron_wa', $cronWaVerifikator);
        } else if($progress['current']['chatId'] != $chat->replyId){ // salah reply pesan
            $replyToVerifikator = 'Mohon maaf, pesan ini tidak dapat direply untuk verifikasi cuti. Silahkan mereply pesan yang benar untuk verifikasi.';
            $cronWaVerifikator = [
                'sendTo' => ($chat->from),
                'message' => trim($replyToVerifikator.FOOTER_MESSAGE_CUTI),
                'type' => 'text',
                'ref_id' => $resp['cuti']['id'],
                'jenis_layanan' => 'Cuti'
            ];
            $this->db->insert('t_cron_wa', $cronWaVerifikator);
        } else if(!$progress){
            $replyToVerifikator = 'Mohon maaf, progress cuti ini tidak dapat dilakukan verifikasi.';
            $cronWaVerifikator = [
                'sendTo' => ($chat->from),
                'message' => trim($replyToVerifikator.FOOTER_MESSAGE_CUTI),
                'type' => 'text',
                'ref_id' => $resp['cuti']['id'],
                'jenis_layanan' => 'Cuti'
            ];
            $this->db->insert('t_cron_wa', $cronWaVerifikator);
        } else {
            //kirim pemberitahuan kepada pegawai
            $reply = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().", \nYth. ".getNamaPegawaiFull($resp['cuti']).", permohonan ".$resp['cuti']['nm_cuti']." Anda telah ";
            if($resp['response']['flag_diterima'] == 1){
                $reply .= '*DISETUJUI*';

                if(!$progress['next']){ // jika kaban melakukan verif, kirim pesan harus melakukan DS
                    $flag_reply_thankyou = 0;
                    $replyToVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nTerima Kasih, balasan Anda sudah kami terima. Silahkan melakukan *_Digital Signature (DS)_* melalui aplikasi Siladen.";
                    $cronWaVerifikator = [
                        'sendTo' => ($chat->from),
                        'message' => trim($replyToVerifikator.FOOTER_MESSAGE_CUTI),
                        'type' => 'text',
                        // 'ref_id' => $resp['cuti']['id'],
                        'jenis_layanan' => 'Cuti'
                    ];
                    $this->db->insert('t_cron_wa', $cronWaVerifikator);
                } else {
                    $pada_tanggal = formatDateNamaBulan($resp['cuti']['tanggal_mulai']);
                    if($resp['cuti']['tanggal_mulai'] != $resp['cuti']['tanggal_akhir']){
                        $pada_tanggal .= " sampai ".formatDateNamaBulan($resp['cuti']['tanggal_akhir']);
                    }
                    
                    if($progress['current']){
                        $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().
                                ", pegawai atas nama: ".getNamaPegawaiFull($resp['cuti'])." telah mengajukan Permohonan ".
                                $resp['cuti']['nm_cuti']." selama ".$resp['cuti']['lama_cuti']." hari pada ".$pada_tanggal.
                                ". Permohonan Cuti ini telah disetujui sebelumnya oleh ".
                                $progress['current']['nama_jabatan'].
                                ". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                    } else {
                        $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().", pegawai atas nama: ".getNamaPegawaiFull($resp['cuti'])." telah mengajukan Permohonan ".$resp['cuti']['nm_cuti']." selama ".$resp['cuti']['lama_cuti']." hari pada ".$pada_tanggal.". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                    }
                    
                    // $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().", pegawai atas nama: ".getNamaPegawaiFull($resp['cuti'])." telah mengajukan Permohonan ".$resp['cuti']['nm_cuti'].". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                    $cronWaNextVerifikator = null;
                    // if($progress['next']['nohp'] == NOMOR_HP_KABAN){
                    if($progress['next']['nohp'] == NOMOR_HP_KABAN){
                        if($dataCuti['skpd'] == 4018000){
                            $cronWaNextVerifikator = [
                                'sendTo' => convertPhoneNumber($progress['next']['nohp']),
                                'message' => trim($replyToNextVerifikator.FOOTER_MESSAGE_CUTI),
                                'type' => 'text',
                                'ref_id' => $resp['cuti']['id'],
                                'jenis_layanan' => 'Cuti',
                                'table_state' => 't_progress_cuti',
                                'column_state' => 'chatId',
                                'id_state' => $progress['next']['id']
                            ];
                            // $this->db->insert('t_cron_wa', $cronWaNextVerifikator);
                        }
                    } else {
                        $cronWaNextVerifikator = [
                            'sendTo' => convertPhoneNumber($progress['next']['nohp']),
                            'message' => trim($replyToNextVerifikator.FOOTER_MESSAGE_CUTI),
                            'type' => 'text',
                            'ref_id' => $resp['cuti']['id'],
                            'jenis_layanan' => 'Cuti',
                            'table_state' => 't_progress_cuti',
                            'column_state' => 'chatId',
                            'id_state' => $progress['next']['id']
                        ];
                        // $this->db->insert('t_cron_wa', $cronWaNextVerifikator);
                    }
                    if($cronWaNextVerifikator){
                        if($cronWaNextVerifikator['sendTo'] == convertPhoneNumber(NOMOR_HP_KABAN)){ // jika kaban
                            if($dataCuti['skpd'] == 4018000){ // hanya pegawai bkpsdm
                                $this->db->insert('t_cron_wa', $cronWaNextVerifikator);
                            }
                        } else {
                            $this->db->insert('t_cron_wa', $cronWaNextVerifikator);
                        }
                    }

                    // update t_pengajuan_cuti
                    if($progress['next']){
                        $this->db->where('id', $resp['cuti']['id'])
                                ->update('t_pengajuan_cuti', [
                                    'id_t_progress_cuti' => $progress['next']['id'],
                                    'status_pengajuan_cuti' => $progress['next']['keterangan']
                                ]);
                    }
                }

                if(!$progress['next'] || $progress['next']['id_m_user_verifikasi'] == $this->getDataKabanBkd()['id_m_user']){ // jika kaban yang verif atau selanjutnya kaban, input di usul DS
                    $dataCuti = $this->db->select('a.*, b.nm_cuti, b.nomor_cuti, d.gelar1, d.nama, d.gelar2, d.nipbaru_ws, e.nm_pangkat,
                            f.nama_jabatan, g.nm_unitkerja, a.id as id_t_pengajuan_cuti,
                            g.id_unitkerja, b.id_cuti, c.id as id_m_user, d.id_peg, d.handphone, d.nipbaru_ws')
                            ->from('t_pengajuan_cuti a')
                            ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                            ->join('m_user c', 'c.id = a.id_m_user')
                            ->join('db_pegawai.pegawai d', 'd.nipbaru_ws = c.username')
                            ->join('db_pegawai.pangkat e', 'd.pangkat = e.id_pangkat')
                            ->join('db_pegawai.jabatan f', 'd.jabatan = f.id_jabatanpeg', 'left')
                            ->join('db_pegawai.unitkerja g', 'd.skpd = g.id_unitkerja')
                            ->where('a.id', $resp['cuti']['id'])
                            ->get()->row_array();
                    $this->inputDokumenPendukungCuti($dataCuti);

                    $master = $this->db->select('*')
                            ->from('m_jenis_layanan')
                            ->where('integrated_id', $dataCuti['id_cuti'])
                            ->get()->row_array();

                    $nomor_surat = "";
                    if(FLAG_INPUT_MANUAL_NOMOR_SURAT_CUTI == 0){
                        $tahun = date('Y');
                        $counter = qounterNomorSurat($tahun);
                        $nomor_surat = $master['nomor_surat']."/BKPSDM/SK/".$counter."/".$tahun;
                        $resCuti['data']['nomor_surat'] = $nomor_surat;
                    }

                    $resCuti['data'] = $dataCuti;
                    // $resCuti['data']['ds'] = 1;
                    $resCuti['data']['nomor_surat'] = $nomor_surat;

                    $filename = 'CUTI_'.$resCuti['data']['nipbaru_ws'].'_'.date("Y", strtotime($resCuti['data']['tanggal_mulai']))."_".date("m", strtotime($resCuti['data']['tanggal_mulai'])).'_'.date("d", strtotime($resCuti['data']['tanggal_mulai'])).'.pdf';
                    $path_file = 'arsipcuti/'.$filename;

                    // $randomString = generateRandomString(30, 1, 't_file_ds'); 
                    // $contentQr = trim(base_url('verifPdf/'.str_replace( array( '\'', '"', ',' , ';', '<', '>' ), ' ', $randomString)));
                    // $resCuti['qr'] = generateQr($contentQr);

                    $mpdf = new \Mpdf\Mpdf([
                        'format' => 'Legal-P',
                    ]);

                    $html = $this->load->view('kepegawaian/V_SKPermohonanCuti', $resCuti, true);
                    $mpdf->WriteHTML($html);
                    $mpdf->showImageErrors = true;
                    $mpdf->Output($path_file, 'F');

                    // $fileBase64 = convertToBase64(($path_file));
                    // $signatureProperties = array();
                    // $signatureProperties = [
                    //     'signatureProperties' => [
                    //         'tampilan' => 'INVISIBLE',
                    //         'reason' => REASON_TTE
                    //     ]
                    // ];

                    $perihal = 'SURAT IZIN '.strtoupper($dataCuti['nm_cuti']).' PEGAWAI a.n. '.getNamaPegawaiFull($dataCuti);

                    if(FLAG_INPUT_MANUAL_NOMOR_SURAT_CUTI == 0){
                        $this->db->insert('t_nomor_surat', [
                            'perihal' => $perihal,
                            'counter' => $counter,
                            'nomor_surat' => $nomor_surat,
                            // 'created_by' => $kepala_bkpsdm['id_m_user'],
                            'tanggal_surat' => $dataCuti['created_date'],
                            'id_m_jenis_layanan' => $master['id']
                        ]);
                        $last_insert_nomor_surat = $this->db->insert_id();
                    }

                    $usulDs = $this->db->select('*')
                                    ->from('t_usul_ds')
                                    ->where('flag_active', 1)
                                    ->where('ref_id', $dataCuti['id_t_pengajuan_cuti'])
                                    ->where('table_ref', 't_pengajuan_cuti')
                                    ->get()->row_array();

                    if(!$usulDs){
                        $this->db->where('id', $dataCuti['id_t_pengajuan_cuti'])
                                ->update('t_pengajuan_cuti', [
                                    'url_sk' => $path_file,
                                    'meta_data' => json_encode($resCuti)
                                ]);

                        $usulCuti['table_ref'] = "t_pengajuan_cuti";
                        $usulCuti['ref_id'] = $dataCuti['id_t_pengajuan_cuti'];
                        $usulCuti['nama_kolom_ds'] = 'flag_ds_cuti';
                        $usulCuti['ds_code'] = "$";
                        $usulCuti['page'] = 1;
                        $usulCuti['flag_use_nomor_surat'] = 1;
                        $usulCuti['keterangan'] = $perihal;
                        $usulCuti['id_m_jenis_layanan'] = $master['id'];
                        $usulCuti['url_ds'] = $path_file;
                        $usulCuti['id_m_user'] = $dataCuti['id_m_user'];
                        $usulCuti['meta_view'] = 'kepegawaian/V_SKPermohonanCuti';
                        $usulCuti['files'][0]['url'] = $path_file;
                        $usulCuti['files'][0]['name'] = generateRandomString()."_".$filename;

                        $this->layanan->submitUploadFileUsulDs($usulCuti, 1);
                    }

                    // $existsRequestDs = $this->db->select('*')
                    //                             ->from('t_request_ds')
                    //                             ->where('table_ref', 't_penggajuan_cuti')
                    //                             ->where('ref_id', $dataCuti['id'])
                    //                             ->where('flag_active', 1)
                    //                             ->get()->row_array();
                                                
                    // if(!$existsRequestDs){
                    //     $this->db->insert('t_request_ds', [
                    //         'ref_id' => $dataCuti['id'],
                    //         'table_ref' => 't_pengajuan_cuti',
                    //         'id_m_jenis_ds' => 4,
                    //         'nama_jenis_ds' => 'PERMOHONAN CUTI',
                    //         'id_m_jenis_layanan' => $master['id'],
                    //         'request' => json_encode($signatureProperties),
                    //         'url_file' => $path_file,
                    //         'url_image_ds' => null,
                    //         'random_string' => $randomString,
                    //         'created_by' => $this->general_library->getId(),
                    //         'nama_kolom_flag' => 'flag_ds_cuti',
                    //         'nip' => $dataCuti['nipbaru_ws'],
                    //         'id_t_nomor_surat' => $last_insert_nomor_surat,
                    //         'meta_data' => json_encode($resCuti),
                    //         'meta_view' => 'kepegawaian/V_SKPermohonanCuti',
                    //         'perihal' => $perihal,
                    //         'id_m_jenis_layanan' => '3'
                    //     ]);

                    //     $request_tte = [
                    //         'id_ref' => [$dataCuti['id']],
                    //         'table_ref' => 't_pengajuan_cuti',
                    //         // 'nik' => $input_post['nik'],
                    //         // 'passphrase' => $input_post['passphrase'],
                    //         'signatureProperties' => [$signatureProperties],
                    //         'file' => [
                    //             $fileBase64
                    //         ]
                    //     ];
    
                    //     $this->db->where('id', $data['id_t_pengajuan_cuti'])
                    //             ->update('t_pengajuan_cuti', [
                    //                 'url_sk' => $path_file,
                    //                 'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                    //             ]);
                        
                    //     $this->db->insert('t_file_ds', [
                    //         'random_string' => $randomString,
                    //         'url' => $path_file,
                    //         'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                    //     ]);
                    // }
                }
            } else {
                $reply .= '*DITOLAK*';
                $this->db->where('id', $dataCuti['id'])
                        ->update('t_pengajuan_cuti', [
                            'status_pengajuan_cuti' => 'Ditolak oleh '.$progress['current']['nama_jabatan'],
                            'flag_ditolak' => 1
                        ]);

                $this->updateSisaCuti($dataCuti['id'], 'plus');
            }

            $reply .= ' oleh '.$progress['current']['nama_jabatan'].' pada '.formatDateNamaBulanWT($resp['response']['tanggal_verif']); // pilih dari progress untuk progress yang aktif
            // update progress cuti
            $this->db->where('id', $progress['current']['id'])
                    ->update('t_progress_cuti', $resp['response']);

            // send message to pegawai
            $cronWaPegawai = [
                'sendTo' => convertPhoneNumber($resp['cuti']['handphone']),
                'message' => trim($reply.FOOTER_MESSAGE_CUTI),
                'type' => 'text',
                'jenis_layanan' => 'Cuti'
            ];
            $this->db->insert('t_cron_wa', $cronWaPegawai);

            if($flag_reply_thankyou == 1){
               // balasan ucapan terima kasih
                $replyToVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]* \n\nTerima Kasih, balasan Anda sudah kami terima.";
                $cronWaVerifikator = [
                    'sendTo' => ($chat->from),
                    'message' => trim($replyToVerifikator.FOOTER_MESSAGE_CUTI),
                    'type' => 'text',
                    // 'ref_id' => $resp['cuti']['id'],
                    'jenis_layanan' => 'Cuti'
                ];
                $this->db->insert('t_cron_wa', $cronWaVerifikator);
            }
        }

        if($this->db->trans_status() == TRUE){
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }
    }

    public function verifPermohonanCutiFromTelegram($resp, $chat, $flag_prog = 0){
        $this->db->trans_begin();
        $dataCuti = $this->db->select('a.*, c.skpd')
                            ->from('t_pengajuan_cuti a')
                            ->join('m_user b', 'a.id_m_user = b.id')
                            ->join('db_pegawai.pegawai c', 'c.nipbaru_ws = b.username')
                            ->where('a.id', $resp['cuti']['id'])
                            ->get()->row_array();

        $progress = $this->getProgressCutiAktif($resp['cuti']['id']);
        if($flag_prog == 1){
            dd($progress);
        }
        $flag_reply_thankyou = 1;

        $userIdTelegramSender = $chat['user_id'];

        $userSender = $this->db->select('*')
                            ->from('m_user')
                            ->where('flag_active', 1)
                            ->where('user_id_telegram', $chat['user_id'])
                            ->get()->row_array();

        // cek jika pengirim adalah progress yang aktif
        if($progress['indexAktif'] == 0){ // verifikasi sudah selesai
            $exists = $this->db->select('*')
                            ->from('t_pengajuan_cuti')
                            ->where('id', $resp['cuti']['id'])
                            ->get()->row_array();

            $ket_tambahan = '';
            if($exists){
                $ket_tambahan = 'Proses telah disetujui, silahkan menjalankan Cuti. SK Cuti sedang menunggu Digital Signature oleh Kepala BKPSDM Kota Manado.';
                if($exists['url_sk']){
                    $ket_tambahan = 'SK Cuti sudah ditandatangani secara digital oleh Kepala BKPSDM Kota Manado.';
                }
            }

            $replyToVerifikator = 'Mohon maaf, Proses Verifikasi sudah selesai. '.$ket_tambahan;
            $cronTelegramVerifikator = [
                'sendTo' => ($chat['user_id']),
                'method' => 'sendMessage',
                'type' => 'text',
                'data_post' => json_encode([
                    'chat_id' => $chat['user_id'],
                    'text' => toTelegramHtml(trim($replyToVerifikator.FOOTER_MESSAGE_CUTI)),
                    'reply_parameters' => [
                        "message_id" => $resp['response']['messageId']
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            ];
            $this->db->insert('t_cron_telegram', $cronTelegramVerifikator);
        } else if($progress['current']['id_m_user_verifikasi'] != $userSender['id']){ // nomor hp tidak sesuai
            $replyToVerifikator = 'Mohon maaf, Anda tidak memiliki akses untuk melakukan verifikasi pada tahapan ini. Progress Cuti saat ini: "'.$progress['current']['keterangan'].'"';
            $cronTelegramVerifikator = [
                'sendTo' => ($chat['user_id']),
                'method' => 'sendMessage',
                'type' => 'text',
                'data_post' => json_encode([
                    'chat_id' => $chat['user_id'],
                    'text' => toTelegramHtml(trim($replyToVerifikator.FOOTER_MESSAGE_CUTI)),
                    'reply_parameters' => [
                        "message_id" => $resp['response']['messageId']
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            ];
            $this->db->insert('t_cron_telegram', $cronTelegramVerifikator);
        } else if($progress['current']['messageId'] != $chat['reply_to_message_id']){ // salah reply pesan
            $replyToVerifikator = 'Mohon maaf, pesan ini tidak dapat direply untuk verifikasi cuti. Silahkan mereply pesan yang benar untuk verifikasi.';
            $cronTelegramVerifikator = [
                'sendTo' => ($chat['user_id']),
                'method' => 'sendMessage',
                'type' => 'text',
                'data_post' => json_encode([
                    'chat_id' => $chat['user_id'],
                    'text' => toTelegramHtml(trim($replyToVerifikator.FOOTER_MESSAGE_CUTI)),
                    'reply_parameters' => [
                        "message_id" => $resp['response']['messageId']
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            ];
            $this->db->insert('t_cron_telegram', $cronTelegramVerifikator);
        } else if(!$progress){
            $replyToVerifikator = 'Mohon maaf, progress cuti ini tidak dapat dilakukan verifikasi.';
            $cronTelegramVerifikator = [
                'sendTo' => ($chat['user_id']),
                'method' => 'sendMessage',
                'type' => 'text',
                'data_post' => json_encode([
                    'chat_id' => $chat['user_id'],
                    'text' => toTelegramHtml(trim($replyToVerifikator.FOOTER_MESSAGE_CUTI)),
                    'reply_parameters' => [
                        "message_id" => $resp['response']['messageId']
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            ];
            $this->db->insert('t_cron_telegram', $cronTelegramVerifikator);
        } else {
            //kirim pemberitahuan kepada pegawai
            $reply = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().", \nYth. ".getNamaPegawaiFull($resp['cuti']).", permohonan ".$resp['cuti']['nm_cuti']." Anda telah ";
            if($resp['response']['flag_diterima'] == 1){
                $reply .= '*DISETUJUI*';

                if(!$progress['next']){ // jika kaban melakukan verif, kirim pesan harus melakukan DS
                    $flag_reply_thankyou = 0;
                    $replyToVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nTerima Kasih, balasan Anda sudah kami terima. Silahkan melakukan *_Digital Signature (DS)_* melalui aplikasi Siladen.";
                    $cronTelegramVerifikator = [
                        'sendTo' => ($chat['user_id']),
                        'method' => 'sendMessage',
                        'type' => 'text',
                        'data_post' => json_encode([
                            'chat_id' => $chat['user_id'],
                            'text' => toTelegramHtml(trim($replyToVerifikator.FOOTER_MESSAGE_CUTI)),
                            'reply_parameters' => [
                                "message_id" => $resp['response']['messageId']
                            ]
                        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                    ];
                    $this->db->insert('t_cron_telegram', $cronWaVerifikator);
                } else {
                    $pada_tanggal = formatDateNamaBulan($resp['cuti']['tanggal_mulai']);
                    if($resp['cuti']['tanggal_mulai'] != $resp['cuti']['tanggal_akhir']){
                        $pada_tanggal .= " sampai ".formatDateNamaBulan($resp['cuti']['tanggal_akhir']);
                    }
                    
                    if($progress['current']){
                        $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().
                                ", pegawai atas nama: ".getNamaPegawaiFull($resp['cuti'])." telah mengajukan Permohonan ".
                                $resp['cuti']['nm_cuti']." selama ".$resp['cuti']['lama_cuti']." hari pada ".$pada_tanggal.
                                ". Permohonan Cuti ini telah disetujui sebelumnya oleh ".
                                $progress['current']['nama_jabatan'].
                                ". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                    } else {
                        $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().", pegawai atas nama: ".getNamaPegawaiFull($resp)." telah mengajukan Permohonan ".$resp['nm_cuti']." selama ".$resp['lama_cuti']." hari pada ".$pada_tanggal.". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                    }
                    
                    // $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().", pegawai atas nama: ".getNamaPegawaiFull($resp)." telah mengajukan Permohonan ".$resp['nm_cuti'].". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                    $cronTelegramNextVerifikator = null;
                    // if($progress['next']['nohp'] == NOMOR_HP_KABAN){
                    if($progress['next']['id_jabatan'] == "4018000JS01"){ // jika verifikator selanjutnya kaban
                        if($dataCuti['skpd'] == 4018000){
                            $cronTelegramNextVerifikator = [
                                'sendTo' => ($progress['next']['user_id_telegram']),
                                'method' => 'sendMessage',
                                'type' => 'text',
                                'data_post' => json_encode([
                                    'chat_id' => $chat['user_id'],
                                    'text' => toTelegramHtml(trim($replyToNextVerifikator.FOOTER_MESSAGE_CUTI)),
                                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                            ];
                            $this->db->insert('t_cron_telegram', $cronTelegramNextVerifikator);
                        }
                    }
                    // else {
                    //     $cronTelegramNextVerifikator = [
                    //         'sendTo' => ($progress['next']['user_id_telegram']),
                    //         'method' => 'sendMessage',
                    //         'type' => 'text',
                    //         'data_post' => json_encode([
                    //             'chat_id' => $chat['user_id'],
                    //             'text' => toTelegramHtml(trim($replyToNextVerifikator.FOOTER_MESSAGE_CUTI)),
                    //         ])
                    //     ];
                    // }
                    // if($cronTelegramNextVerifikator){
                    //     if($cronTelegramNextVerifikator['sendTo'] == USER_ID_TELEGRAM_KABAN){ // hardcode user id telegram kaban
                    //         if($dataCuti['skpd'] == 4018000){ // hanya pegawai bkpsdm
                    //             $this->db->insert('t_cron_telegram', $cronTelegramNextVerifikator);
                    //         }
                    //     } else {
                    //         $this->db->insert('t_cron_telegram', $cronTelegramNextVerifikator);
                    //     }
                    // }

                    // update t_pengajuan_cuti
                    if($progress['next']){
                        $this->db->where('id', $resp['cuti']['id'])
                                ->update('t_pengajuan_cuti', [
                                    'id_t_progress_cuti' => $progress['next']['id'],
                                    'status_pengajuan_cuti' => $progress['next']['keterangan']
                                ]);
                    }
                }

                if(!$progress['next'] || $progress['next']['id_m_user_verifikasi'] == $this->getDataKabanBkd()['id_m_user']){ // jika kaban yang verif atau selanjutnya kaban, input di usul DS
                    $dataCuti = $this->db->select('a.*, b.nm_cuti, b.nomor_cuti, d.gelar1, d.nama, d.gelar2, d.nipbaru_ws, e.nm_pangkat,
                            f.nama_jabatan, g.nm_unitkerja, a.id as id_t_pengajuan_cuti,
                            g.id_unitkerja, b.id_cuti, c.id as id_m_user, d.id_peg, d.handphone, d.nipbaru_ws')
                            ->from('t_pengajuan_cuti a')
                            ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                            ->join('m_user c', 'c.id = a.id_m_user')
                            ->join('db_pegawai.pegawai d', 'd.nipbaru_ws = c.username')
                            ->join('db_pegawai.pangkat e', 'd.pangkat = e.id_pangkat')
                            ->join('db_pegawai.jabatan f', 'd.jabatan = f.id_jabatanpeg', 'left')
                            ->join('db_pegawai.unitkerja g', 'd.skpd = g.id_unitkerja')
                            ->where('a.id', $resp['cuti']['id'])
                            ->get()->row_array();
                    $this->inputDokumenPendukungCuti($dataCuti);

                    $master = $this->db->select('*')
                            ->from('m_jenis_layanan')
                            ->where('integrated_id', $dataCuti['id_cuti'])
                            ->get()->row_array();

                    $nomor_surat = "";
                    if(FLAG_INPUT_MANUAL_NOMOR_SURAT_CUTI == 0){
                        $tahun = date('Y');
                        $counter = qounterNomorSurat($tahun);
                        $nomor_surat = $master['nomor_surat']."/BKPSDM/SK/".$counter."/".$tahun;
                        $resCuti['data']['nomor_surat'] = $nomor_surat;
                    }

                    $resCuti['data'] = $dataCuti;
                    // $resCuti['data']['ds'] = 1;
                    $resCuti['data']['nomor_surat'] = $nomor_surat;

                    $filename = 'CUTI_'.$resCuti['data']['nipbaru_ws'].'_'.date("Y", strtotime($resCuti['data']['tanggal_mulai']))."_".date("m", strtotime($resCuti['data']['tanggal_mulai'])).'_'.date("d", strtotime($resCuti['data']['tanggal_mulai'])).'.pdf';
                    $path_file = 'arsipcuti/'.$filename;

                    // $randomString = generateRandomString(30, 1, 't_file_ds'); 
                    // $contentQr = trim(base_url('verifPdf/'.str_replace( array( '\'', '"', ',' , ';', '<', '>' ), ' ', $randomString)));
                    // $resCuti['qr'] = generateQr($contentQr);

                    $mpdf = new \Mpdf\Mpdf([
                        'format' => 'Legal-P',
                    ]);

                    $html = $this->load->view('kepegawaian/V_SKPermohonanCuti', $resCuti, true);
                    $mpdf->WriteHTML($html);
                    $mpdf->showImageErrors = true;
                    $mpdf->Output($path_file, 'F');

                    // $fileBase64 = convertToBase64(($path_file));
                    // $signatureProperties = array();
                    // $signatureProperties = [
                    //     'signatureProperties' => [
                    //         'tampilan' => 'INVISIBLE',
                    //         'reason' => REASON_TTE
                    //     ]
                    // ];

                    $perihal = 'SURAT IZIN '.strtoupper($dataCuti['nm_cuti']).' PEGAWAI a.n. '.getNamaPegawaiFull($dataCuti);

                    if(FLAG_INPUT_MANUAL_NOMOR_SURAT_CUTI == 0){
                        $this->db->insert('t_nomor_surat', [
                            'perihal' => $perihal,
                            'counter' => $counter,
                            'nomor_surat' => $nomor_surat,
                            // 'created_by' => $kepala_bkpsdm['id_m_user'],
                            'tanggal_surat' => $dataCuti['created_date'],
                            'id_m_jenis_layanan' => $master['id']
                        ]);
                        $last_insert_nomor_surat = $this->db->insert_id();
                    }

                    $usulDs = $this->db->select('*')
                                    ->from('t_usul_ds')
                                    ->where('flag_active', 1)
                                    ->where('ref_id', $dataCuti['id_t_pengajuan_cuti'])
                                    ->where('table_ref', 't_pengajuan_cuti')
                                    ->get()->row_array();

                    if(!$usulDs){
                        $this->db->where('id', $dataCuti['id_t_pengajuan_cuti'])
                                ->update('t_pengajuan_cuti', [
                                    'url_sk' => $path_file,
                                    'meta_data' => json_encode($resCuti)
                                ]);

                        $usulCuti['table_ref'] = "t_pengajuan_cuti";
                        $usulCuti['ref_id'] = $dataCuti['id_t_pengajuan_cuti'];
                        $usulCuti['nama_kolom_ds'] = 'flag_ds_cuti';
                        $usulCuti['ds_code'] = "$";
                        $usulCuti['page'] = 1;
                        $usulCuti['flag_use_nomor_surat'] = 1;
                        $usulCuti['keterangan'] = $perihal;
                        $usulCuti['id_m_jenis_layanan'] = $master['id'];
                        $usulCuti['url_ds'] = $path_file;
                        $usulCuti['id_m_user'] = $dataCuti['id_m_user'];
                        $usulCuti['meta_view'] = 'kepegawaian/V_SKPermohonanCuti';
                        $usulCuti['files'][0]['url'] = $path_file;
                        $usulCuti['files'][0]['name'] = generateRandomString()."_".$filename;

                        $this->layanan->submitUploadFileUsulDs($usulCuti, 1);
                    }

                    // $existsRequestDs = $this->db->select('*')
                    //                             ->from('t_request_ds')
                    //                             ->where('table_ref', 't_penggajuan_cuti')
                    //                             ->where('ref_id', $dataCuti['id'])
                    //                             ->where('flag_active', 1)
                    //                             ->get()->row_array();
                                                
                    // if(!$existsRequestDs){
                    //     $this->db->insert('t_request_ds', [
                    //         'ref_id' => $dataCuti['id'],
                    //         'table_ref' => 't_pengajuan_cuti',
                    //         'id_m_jenis_ds' => 4,
                    //         'nama_jenis_ds' => 'PERMOHONAN CUTI',
                    //         'id_m_jenis_layanan' => $master['id'],
                    //         'request' => json_encode($signatureProperties),
                    //         'url_file' => $path_file,
                    //         'url_image_ds' => null,
                    //         'random_string' => $randomString,
                    //         'created_by' => $this->general_library->getId(),
                    //         'nama_kolom_flag' => 'flag_ds_cuti',
                    //         'nip' => $dataCuti['nipbaru_ws'],
                    //         'id_t_nomor_surat' => $last_insert_nomor_surat,
                    //         'meta_data' => json_encode($resCuti),
                    //         'meta_view' => 'kepegawaian/V_SKPermohonanCuti',
                    //         'perihal' => $perihal,
                    //         'id_m_jenis_layanan' => '3'
                    //     ]);

                    //     $request_tte = [
                    //         'id_ref' => [$dataCuti['id']],
                    //         'table_ref' => 't_pengajuan_cuti',
                    //         // 'nik' => $input_post['nik'],
                    //         // 'passphrase' => $input_post['passphrase'],
                    //         'signatureProperties' => [$signatureProperties],
                    //         'file' => [
                    //             $fileBase64
                    //         ]
                    //     ];
    
                    //     $this->db->where('id', $data['id_t_pengajuan_cuti'])
                    //             ->update('t_pengajuan_cuti', [
                    //                 'url_sk' => $path_file,
                    //                 'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                    //             ]);
                        
                    //     $this->db->insert('t_file_ds', [
                    //         'random_string' => $randomString,
                    //         'url' => $path_file,
                    //         'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                    //     ]);
                    // }
                }
            } else {
                $reply .= '*DITOLAK*';
                $this->db->where('id', $dataCuti['id'])
                        ->update('t_pengajuan_cuti', [
                            'status_pengajuan_cuti' => 'Ditolak oleh '.$progress['current']['nama_jabatan'],
                            'flag_ditolak' => 1
                        ]);

                $this->updateSisaCuti($dataCuti['id'], 'plus');
            }

            $reply .= ' oleh '.$progress['current']['nama_jabatan'].' pada '.formatDateNamaBulanWT($resp['response']['tanggal_verif']); // pilih dari progress untuk progress yang aktif
            // update progress cuti
            $this->db->where('id', $progress['current']['id'])
                    ->update('t_progress_cuti', $resp['response']);

            // send message to pegawai
            // $cronWaPegawai = [
            //     'sendTo' => convertPhoneNumber($resp['handphone']),
            //     'message' => trim($reply.FOOTER_MESSAGE_CUTI),
            //     'type' => 'text',
            //     'jenis_layanan' => 'Cuti'
            // ];
            
            if($dataCuti['user_id_telegram']){ // cek jika pegawai yang cuti sudah set id telegram
                $cronTelegramPegawai = [
                    'sendTo' => ($dataCuti['user_id_telegram']),
                    'method' => 'sendMessage',
                    'type' => 'text',
                    'data_post' => json_encode([
                        'chat_id' => $dataCuti['user_id'],
                        'text' => toTelegramHtml(trim($replyToNextVerifikator.FOOTER_MESSAGE_CUTI)),
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                ];
                $this->db->insert('t_cron_telegram', $cronTelegramPegawai);
            }

            if($flag_reply_thankyou == 1){
               // balasan ucapan terima kasih
                $replyToVerifikator = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]* \n\nTerima Kasih, balasan Anda sudah kami terima.";
                $cronTelegramVerifikator = [
                    'sendTo' => ($chat['user_id']),
                    'method' => 'sendMessage',
                    'type' => 'text',
                    'data_post' => json_encode([
                        'chat_id' => $chat['user_id'],
                        'text' => toTelegramHtml(trim($replyToVerifikator.FOOTER_MESSAGE_CUTI)),
                        'reply_parameters' => [
                            'message_id' => $chat['message_id']
                        ]
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                ];
                $this->db->insert('t_cron_telegram', $cronTelegramVerifikator);
            }
        }

        if($this->db->trans_status() == TRUE){
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }
    }

    public function updateSisaCuti($id_t_pengajuan_cuti, $operand){
        $dataCuti = null;
        $dataCutiRaw = $this->db->select('a.*, b.tahun, b.jumlah')
                            ->from('t_pengajuan_cuti a')
                            ->join('t_meta_cuti b', 'a.id = b.id_t_pengajuan_cuti')
                            ->where('a.id', $id_t_pengajuan_cuti)
                            ->get()->result_array();

        $sisaCuti = $this->db->select('*')
                            ->from('t_sisa_cuti')
                            ->where('id_m_user', $dataCutiRaw[0]['id_m_user'])
                            ->where('flag_active', 1)
                            ->get()->result_array();

        foreach($dataCutiRaw as $drw){
            $dataCuti[$drw['tahun']] = $drw;
        }

        foreach($sisaCuti as $sc){
            if(isset($dataCuti[$sc['tahun']])){
                if($operand == 'plus'){
                    $new_sisa = $sc['sisa'] + $dataCuti[$sc['tahun']]['jumlah'];
                } else {
                    $new_sisa = $sc['sisa'] - $dataCuti[$sc['tahun']]['jumlah'];
                }

                $this->db->where('id', $sc['id'])
                        ->update('t_sisa_cuti', [
                            'sisa' => $new_sisa
                        ]);
            }
        }
        
    }

    public function checkIfReplyCuti($chat){
        $cuti = null;
        $result = null;
        $result['wa'] = $this->db->select('*')
                        ->from('t_cron_wa')
                        ->where('chatId', $chat->replyId)
                        ->where('jenis_layanan', 'Cuti')
                        ->order_by('created_date', 'desc')
                        ->limit(1)
                        ->get()->row_array();
        if($result['wa']){
            $result['cuti'] = $this->db->select('a.*, c.handphone, c.gelar1, c.gelar2, c.nama, d.nm_cuti, a.tanggal_mulai, a.tanggal_akhir')
                            ->from('t_pengajuan_cuti a')
                            ->join('m_user b', 'a.id_m_user = b.id')
                            ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                            ->join('db_pegawai.cuti d', 'a.id_cuti = d.id_cuti')
                            ->where('a.id', $result['wa']['ref_id'])
                            ->where('a.flag_active', 1)
                            ->get()->row_array();

            $result['progress'] = $this->loadProgressCuti($result['wa']['ref_id']);
        }
        return $result;
    }

    public function checkIfReplyCutiNew($chat){
        $cuti = null;
        $result = null;
        $result['cuti'] = $this->db->select('a.*, c.handphone, c.gelar1, c.gelar2, c.nama, d.nm_cuti, a.tanggal_mulai, a.tanggal_akhir, e.messageId')
                        ->from('t_pengajuan_cuti a')
                        ->join('m_user b', 'a.id_m_user = b.id')
                        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                        ->join('db_pegawai.cuti d', 'a.id_cuti = d.id_cuti')
                        ->join('t_progress_cuti e', 'a.id = e.id_t_pengajuan_cuti')
                        ->where('e.id', $chat['id_state'])
                        ->where('a.flag_active', 1)
                        ->get()->row_array();

        $result['progress'] = $this->loadProgressCuti($result['cuti']['id']);
        return $result;
    }

    public function saveNohpVerifikatorCuti($id){
        $rs['code'] = 0;
        $rs['message'] = "";

        $data = $this->input->post();
        $this->db->where('id', $id)
                ->update('t_progress_cuti', [
                    'nohp' => $data['nohp']
                ]);

        return $rs;
    }

    public function resendMessage($id){
        $rs['code'] = 0;
        $rs['message'] = "";

        $this->db->trans_begin();

        $data = $this->db->select('a.*, b.id as id_t_cron_wa, b.message')
                        ->from('t_progress_cuti a')
                        ->join('t_cron_wa b', 'a.chatId = b.chatId')
                        ->join('t_pengajuan_cuti c', 'a.id_t_pengajuan_cuti = c.id')
                        ->where('a.id', $id)
                        ->get()->row_array();
        if($data){
            // $this->db->where('id', $data['id_t_cron_wa'])
            //         ->update('t_cron_wa', [
            //             'sendTo' => convertPhoneNumber($data['nohp']),
            //             'status' => null,
            //             'date_sending' => null,
            //             'date_sent' => null,
            //             'flag_sending' => 0,
            //             'flag_sent' => 0,
            //         ]);

            $this->db->where('id', $data['id'])
                    ->update('t_progress_cuti', [
                        'chatId' => null
                    ]);

            $this->db->insert('t_cron_wa', [
                'ref_id' => $data['id_t_pengajuan_cuti'],
                'type' => 'text',
                'sendTo' => convertPhoneNumber($data['nohp']),
                'message' => ($data['message']),
                'jenis_layanan' => 'Cuti',
                'table_state' => 't_progress_cuti',
                'column_state' => 'chatId',
                'id_state' => $data['id'],
            ]);

        } else {
            $dataCuti = $this->db->select('b.*, a.urutan, a.nohp, a.id as id_t_progress_cuti, e.nm_cuti, d.gelar1, d.nama, d.gelar2')
                                ->from('t_progress_cuti a')
                                ->join('t_pengajuan_cuti b', 'a.id_t_pengajuan_cuti = b.id')
                                ->join('m_user c', 'b.id_m_user = c.id')
                                ->join('db_pegawai.pegawai d', 'c.username = d.nipbaru_ws')
                                ->join('db_pegawai.cuti e', 'b.id_cuti = e.id_cuti')
                                ->where('a.flag_active', 1)
                                ->where('b.flag_active', 1)
                                ->where('c.flag_active', 1)
                                ->where('a.id', $id)
                                ->get()->row_array();

            if($dataCuti){
                $dataCutiSebelumnya = $this->db->select('a.*')
                                    ->from('t_progress_cuti a')
                                    ->where('a.id_t_pengajuan_cuti', $dataCuti['id'])
                                    ->where('a.urutan', $dataCuti['urutan']-1)
                                    ->where('a.flag_active', 1)
                                    ->get()->row_array();

                $pada_tanggal = formatDateNamaBulan($dataCuti['tanggal_mulai']);
                if($dataCuti['tanggal_mulai'] != $dataCuti['tanggal_akhir']){
                    $pada_tanggal = formatDateNamaBulan($dataCuti['tanggal_mulai'])." sampai ".formatDateNamaBulan($dataCuti['tanggal_akhir']);
                }

                $message = "*[PERMOHONAN CUTI - ".$dataCuti['random_string']."]*\n\nSelamat ".greeting().
                ", pegawai atas nama: ".getNamaPegawaiFull($dataCuti).
                " telah mengajukan Permohonan ".
                $dataCuti['nm_cuti']." selama ".$dataCuti['lama_cuti']." hari pada ".$pada_tanggal;

                if($dataCutiSebelumnya){
                    $message .= ". Permohonan Cuti ini telah disetujui sebelumnya oleh ".$dataCutiSebelumnya['nama_jabatan'];
                }

                $message = $message.". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";

                $cronWa = [
                    'ref_id' => $dataCuti['id'],
                    'type' => 'text',
                    'sendTo' => convertPhoneNumber($dataCuti['nohp']),
                    'message' => $message.FOOTER_MESSAGE_CUTI,
                    'jenis_layanan' => 'Cuti',
                    'table_state' => 't_progress_cuti',
                    'column_state' => 'chatId',
                    'id_state' => $dataCuti['id_t_progress_cuti'],  
                ];
                $this->db->insert('t_cron_wa', $cronWa);
            } else {
                $rs['code'] = 1;
                $rs['message'] = "Data Tidak Ditemukan";
            }
        }

        if($rs['code'] == 0){
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        return $rs;
    }

    public function loadProgressCuti($id){
        $result = null;
        $progress = $this->db->select('a.*, c.gelar1, c.nama, c.gelar2, c.jabatan, c.id_jabatan_tambahan, d.date_sending, d.date_sent')
                        ->from('t_progress_cuti a')
                        ->join('m_user b', 'a.id_m_user_verifikasi = b.id')
                        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                        ->join('t_cron_wa d', 'a.chatId = d.chatId', 'left')
                        ->where('a.flag_active', 1)
                        ->where('a.id_t_pengajuan_cuti', $id)
                        ->order_by('a.urutan', 'asc')
                        ->get()->result_array();
        if($progress){
            $i = 0;
            $flag_ditolak = 0;
            foreach($progress as $p){
                if($flag_ditolak == 1){
                    break;
                }
                $result[$i] = $p;
                // if($p['flag_verif'] == 0){
                //     $result[$i]['keterangan'] = 'Menunggu ';
                // }
                $result[$i]['keterangan'] = 'Verifikasi '.$p['nama_jabatan'];
                if($p['flag_diterima'] == 2){ //diterima
                    $result[$i]['keterangan'] = 'Ditolak oleh '.$p['nama_jabatan'];
                }
                if($i == count($progress)-1){
                    $result[$i]['keterangan'] = 'Digital Signature oleh '.$p['nama_jabatan'];
                }

                if($p['flag_verif'] == 1){
                    $result[$i]['keterangan'] .= ' pada '.formatDateNamaBulanWT($p['tanggal_verif']);
                }

                $result[$i]['bg-color'] = 'yellow';
                $result[$i]['font-color'] = 'black';
                $result[$i]['icon'] = 'fa-spin fa-spinner';
                if($p['flag_diterima'] == 1){ //diterima
                    $result[$i]['bg-color'] = 'green';
                    $result[$i]['font-color'] = 'white';
                    $result[$i]['icon'] = 'fa-check';
                } else if($p['flag_diterima'] == 2){ //ditolak
                    $flag_ditolak = 1;
                    $result[$i]['keterangan'] .= '<br>(Keterangan: "'.$p['keterangan_verif'].'")';
                    $result[$i]['bg-color'] = 'red';
                    $result[$i]['font-color'] = 'white';
                    $result[$i]['icon'] = 'fa-times';
                }

                $i++;
            }
        }

        return $result;
    }

    public function submitVerifOperatorCuti($status){
        $rs['code'] = 0;
        $rs['message'] = "Berhasil";

        $dataCuti = $this->session->userdata('data_verif_sisa_cuti');
        $dataVerif = $this->input->post();
        $metaData = json_decode($dataCuti['meta_data'], true);
        $tahunExce = null;
        $keteranganVerifCuti = $dataVerif['keterangan'];
        if($this->general_library->isProgrammer()){
            // dd($metaData);
        }
        unset($dataVerif['keterangan']);

        $this->db->trans_begin();

        $flag_continue_save = 1;
        $flag_sisa_cuti_tidak_cukup = 0;

        foreach($dataVerif as $kDv => $vDv){
            $expl = explode("_", $kDv);
            if(!isset($metaData['keterangan_cuti'][$expl[2]])){
                $rs['code'] = 1;
                $rs['message'] = "Terjadi Kesalahan";
            } else {
                if(floatval($vDv) < floatval($metaData['keterangan_cuti'][$expl[2]])){
                    $tahunExce[] = $expl[2];
                    $flag_continue_save = 0;
                    $flag_sisa_cuti_tidak_cukup = 1;
                }
            }

            $this->db->where('id_m_user', $dataCuti['id_m_user'])
                    ->where('tahun', $expl[2])
                    ->where('flag_active', 1)
                    ->update('t_sisa_cuti', [
                        'sisa' => floatval($vDv),
                        'updated_by' => $this->general_library->getId()
                    ]);

            $metaData['sisa_cuti'][$expl[2]] = $vDv;
        }

        $message = "[PERMOHONAN CUTI] \n\nSelamat ".greeting().", \nYth. ".getNamaPegawaiFull($dataCuti).", data Permohonan Cuti Anda telah ";

        $flag_continue_save = $status == 1 ? 1 : 0;

        if($flag_continue_save == 1){
            if($flag_sisa_cuti_tidak_cukup == 1){
                $strTahun = "";
                foreach($tahunExce as $te){
                    $strTahun .= $te.", "; 
                }

                $rs['code'] = 1;
                $rs['message'] = "Verifikasi tidak dapat dilanjutkan. Sisa Cuti Tahun ".trim($strTahun)." tidak mencukupi";
                // $this->db->trans_rollback();
                return $rs;
            }

            $metaData['id_m_user'] = $dataCuti['id_m_user'];

            $message .= "DISETUJUI oleh operator. Menunggu proses verifikasi selanjutnya. Terima Kasih."; 

            $this->db->where('id', $dataCuti['id'])
                    ->update('t_verif_sisa_cuti', [
                        'status_verifikasi' => 1,
                        'meta_data' => json_encode($metaData),
                        'updated_by' => $this->general_library->getId(),
                        'tanggal_verif' => date('Y-m-d H:i:s'),
                        'id_m_user_verif' => $this->general_library->getId()
                    ]);
            
            $metaData['created_date'] = $dataCuti['created_date'];
            $submitCuti = $this->submitPermohonanCuti($metaData, 0);
            if($submitCuti['code'] == 1){
                return $submitCuti;
                $this->db->trans_rollback();
            }
        } else {
            // $keterangan = "Sisa Cuti Tahun ".trim($strTahun)." tidak mencukupi";
            $keterangan = $keteranganVerifCuti;

            $message .= "DITOLAK oleh operator dengan keterangan: *".$keterangan."*. \nSilahkan melakukan pengajuan kembali. Terima Kasih."; 

            $this->db->where('id', $dataCuti['id'])
                    ->update('t_verif_sisa_cuti', [
                        'status_verifikasi' => 2,
                        'updated_by' => $this->general_library->getId(),
                        'keterangan' => $keterangan,
                        'tanggal_verif' => date('Y-m-d H:i:s'),
                        'id_m_user_verif' => $this->general_library->getId()
                    ]);
        }

        // $cronWa = [
        //     'sendTo' => convertPhoneNumber($dataCuti['handphone']),
        //     'message' => $message.FOOTER_MESSAGE_CUTI,
        //     'type' => 'text',
        //     // 'ref_id' => $insert_id,
        //     'jenis_layanan' => 'Cuti',
        //     // 'table_state' => 't_progress_cuti',
        //     // 'column_state' => 'chatId', 
        //     // 'id_state' => $last_id
        // ];
        // $this->db->insert('t_cron_wa', $cronWa);

        $userPemohonCuti = $this->db->select('*')
                                    ->from('m_user')
                                    ->where('id', $dataCuti['id_m_user'])
                                    ->get()->row_array();
        if($userPemohonCuti['user_id_telegram']){
            $this->db->insert('t_cron_telegram', [
                'type' => 'text',
                'method' => 'sendMessage',
                'sendTo' => $userPemohonCuti['user_id_telegram'],
                'data_post' => json_encode([
                    'chat_id' => $userPemohonCuti['user_id_telegram'],
                    'text' => $message.FOOTER_MESSAGE_CUTI,
                ]),
            ]);
        }

        if($rs['code'] == 0){
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }

        return $rs;
    }

    public function submitPermohonanCuti($dataInput = null, $flagVerifOperator = 1){
        if($flagVerifOperator == 1){ //jika flag after verif = 0, lakukan pengecekan
            $data = $this->input->post();
            $data['id_m_user'] = $this->general_library->getId();

            $pegawai = $this->kinerja->getAtasanPegawai(null, $data['id_m_user'], 1);
            $progressCuti = $this->buildProgressCuti($pegawai, 0, $data['id_m_user']);
            if(isset($progressCuti['code']) && $progressCuti['code'] == 1){
                return $progressCuti;
            }
        } else {
            $data = $dataInput;
        }
        $res['code'] = 0;
        $res['message'] = "Permohonan Cuti Berhasil";
        $res['data'] = null;
        $total_year = 3;
        $tahunIni = date('Y');
        $count = 0;
        $this->db->trans_begin();
        if($data['id_cuti'] == "00"){
            for($i = $total_year-1; $i >= 0; $i--){
                $tahun = $tahunIni - $i;
                if($data['sisa_cuti'][$tahun] < floatval($data['keterangan_cuti'][$tahun])){
                    $res['code'] = 1;
                    $res['message'] = "Keterangan Cuti tahun ".$tahun." melebihi Sisa Cuti";
                    break;
                } else {
                    $count += floatval($data['keterangan_cuti'][$tahun]);
                    if($count > floatval($data['lama_cuti'])){
                        $res['code'] = 1;
                        $res['message'] = "Akumulasi Keterangan Cuti melebihi jumlah Lama Cuti";
                        break;
                    } else if($tahun == $tahunIni && $count != floatval($data['lama_cuti'])){
                        $res['code'] = 1;
                        $res['message'] = "Akumulasi Keterangan Cuti kurang dari jumlah Lama Cuti";
                        break;
                    }
                }

                $new_sisa = $data['sisa_cuti'][$tahun] - floatval($data['keterangan_cuti'][$tahun]);
                $this->db->where('id_m_user', $data['id_m_user'])
                        ->where('tahun', $tahun)
                        ->update('t_sisa_cuti', ['sisa' => $new_sisa]);
            }
            if($res['code'] != 0){
                $this->db->trans_rollback();
                return $res;
            }
            // else {    
            // }
        }
        $res = $this->countJumlahHariCuti($data, $flagVerifOperator);
        // dd();
        if($res['code'] == 0){
            $dataPegawai = $this->db->select('a.*')
                            ->from('db_pegawai.pegawai a')
                            ->join('m_user b', 'a.nipbaru_ws = b.username')
                            ->where('b.id', $data['id_m_user'])
                            ->where('b.flag_active', 1)
                            ->get()->row_array();

            // if(($dataPegawai['statuspeg'] == 3 || $dataPegawai['statuspeg'] == 1) && $data['id_cuti'] == "00"){ // jika cpns atau pppk ambil cuti tahunan
            if(($dataPegawai['statuspeg'] == 1) && $data['id_cuti'] == "00"){ // jika cpns ambil cuti tahunan
                $diff = countDiffDateLengkap(date('Y-m-d'), $dataPegawai['tmtcpns'], ['tahun']);
                $expl = explode(" ", trim($diff));
                if($expl[0] < 1){
                    $res['code'] = 1;
                    $res['message'] = "Pengajuan Permohonan Cuti tidak dapat dilakukan karena belum 1 tahun sejak TMT CPNS/PPPK";
                    $this->db->trans_rollback();
                    return $res;
                }
            }   

            $filename = null;
            // if($data['id_cuti'] != "00" && $data['id_cuti'] != "10"){
                if($flagVerifOperator == 1){
                    if($_FILES['surat_pendukung']['type'] != "application/pdf"){
                        $res['code'] = 0;
                        $res['message'] = "Surat Pendukung yang diupload harus dalam format Pdf";
                    } else {
                        if($_FILES['surat_pendukung']){
                            $config['upload_path'] = './assets/dokumen_pendukung_cuti';
                            $config['allowed_types'] = '*';
                            $_FILES['surat_pendukung']['name'] = $dataPegawai['nipbaru_ws'].'_'.date('Ymdhis').'.pdf'; 
                            $this->load->library('upload',$config);
                            if($this->upload->do_upload('surat_pendukung')){
                                $upload = $this->upload->data();
                                $filename = $upload['file_name'];
                            } else {
                                $res['code'] = 1;
                                $res['message'] = "Data Gagal Disimpan.\n".$this->upload->display_errors();
                            }
                        }
                    }
                } else {
                    if(isset($dataInput['surat_pendukung']) &&
                        $dataInput['surat_pendukung'] && 
                        !file_exists('assets/dokumen_pendukung_cuti/'.$dataInput['surat_pendukung'])){
                            $res['code'] = 1;
                            $res['message'] = "Data tidak dapat disimpan karena tidak ada Dokumen Pendukung";
                    } else {
                        $filename = $dataInput['surat_pendukung'];
                    }
                }
            // }
            if($res['code'] == 0){
                $randomString = generateRandomString(10, 1, 't_pengajuan_cuti');
                $data['surat_pendukung'] = $filename;
                $data['created_by'] = $data['id_m_user'];
                $data['id_m_user'] = $data['id_m_user'];
                $data['tanggal_mulai'] = date('Y-m-d', strtotime($data['tanggal_mulai']));
                $data['tanggal_akhir'] = date('Y-m-d', strtotime($data['tanggal_akhir']));
                $data['lama_cuti'] = floatval($data['lama_cuti']);
                $data['random_string'] = $randomString;
                // if(isset($data['created_date'])){
                //     $data['created_date'] = $data['created_date'];
                // }
                $keterangan_cuti = $data['keterangan_cuti'];
                unset($data['keterangan_cuti']);
                unset($data['sisa_cuti']);

                // if($this->general_library->isProgrammer()){
                    $hariKerja = countHariKerjaDateToDate($data['tanggal_mulai'], $data['tanggal_akhir']);
                    $metaHariKerja = null;
                    $listHari = null;
                    $listBulan = null;
                    $listTahun = null;
                    foreach($hariKerja[3] as $hk){
                        $explode = explode("-", $hk);
                        $listTahun[] = $explode[0];
                        $listBulan[] = $explode[1];
                        $listHari[] = $explode[2];
                        $metaHariKerja[$hk] = $hk;
                    }

                    //cek jika ada dokumen pendukung lain di antara tanggal antara cuti
                    $dokpen = $this->db->select('a.*, b.nama_jenis_disiplin_kerja')
                                        ->from('t_dokumen_pendukung a')
                                        ->join('m_jenis_disiplin_kerja b', 'a.id_m_jenis_disiplin_kerja = b.id')
                                        ->where('a.flag_active', 1)
                                        ->where_in('tanggal', $listHari)
                                        ->where_in('bulan', $listBulan)
                                        ->where_in('tahun', $listTahun)
                                        ->where('id_m_user', $data['id_m_user'])
                                        ->where('status != ', 3)
                                        // ->limit(1)
                                        ->get()->result_array();
                    if($dokpen){
                        foreach($dokpen as $dk){
                            $bulan = $dk['bulan'];
                            if($dk['bulan'] < 10){
                                $bulan = "0".$dk['bulan'];
                            }

                            $tanggal = $dk['tanggal'];
                            if($dk['tanggal'] < 10){
                                $tanggal = "0".$dk['tanggal'];
                            }
                            if(isset($metaHariKerja[$dk['tahun'].'-'.$bulan.'-'.$tanggal])){
                                // dd($metaHariKerja[$dk['tahun'].'-'.$bulan.'-'.$tanggal]);
                                $res['code'] = 1;
                                $res['message'] = "Permohonan Cuti tidak dapat dilanjutkan dikarenakan Anda memiliki data Dokumen Pendukung Presensi '".$dk['nama_jenis_disiplin_kerja'].
                                                "' pada ".formatDateNamaBulan($dk['tahun'].'-'.$dk['bulan'].'-'.$dk['tanggal']);
                                $this->db->trans_rollback();
                                return $res;
                            }
                        }
                    }

                    // cek jika ada pengajuan cuti di antara tanggal cuti
                    $permohonanCuti = $this->db->select('*')
                                            ->from('t_pengajuan_cuti')
                                            ->where('id_m_user', $data['id_m_user'])
                                            ->where('flag_active', 1)
                                            ->where('tanggal_mulai >=', $data['tanggal_mulai'])
                                            ->where('tanggal_akhir <=', $data['tanggal_akhir'])
                                            ->where('flag_ditolak != ', 1)
                                            ->limit(1)
                                            ->get()->row_array();
                    if($permohonanCuti){
                        $res['code'] = 1;
                        $res['message'] = "Permohonan Cuti tidak dapat dilanjutkan dikarenakan Anda memiliki data Permohonan Cuti pada ".
                                            formatDateNamaBulan($permohonanCuti['tanggal_mulai']);
                        $this->db->trans_rollback();
                        return $res;
                    }

                    // cek jika masih ada data cuti yang belum selesai atau aktif
                    $permohonanCutiAktif = $this->db->select('*')
                                        ->from('t_pengajuan_cuti')
                                        ->where('id_m_user', $data['id_m_user'])
                                        ->where('flag_active', 1)
                                        ->where('flag_ditolak != ', 1)
                                        ->where('flag_ds_cuti', 0)
                                        ->limit(1)
                                        ->get()->row_array();

                    if($permohonanCutiAktif){
                        $res['code'] = 1;
                        $res['message'] = "Permohonan Cuti tidak dapat dilanjutkan dikarenakan Anda memiliki data Permohonan Cuti yang masih dalam tahap proses verifikasi atasan.";
                        $this->db->trans_rollback();
                        return $res;
                    }

                    // cek jika ada data cuti yang masih dalam tahap verif operator
                    $verifOperatorAktif = $this->db->select('*')
                                        ->from('t_verif_sisa_cuti')
                                        ->where('id_m_user', $data['id_m_user'])
                                        ->where('status_verifikasi', 0)
                                        ->where('flag_active', 1)
                                        ->limit(1)
                                        ->get()->row_array();

                    if($verifOperatorAktif){
                        $res['code'] = 1;
                        $res['message'] = "Permohonan Cuti tidak dapat dilanjutkan dikarenakan Anda memiliki data Permohonan Cuti yang masih dalam tahap proses verifikasi operator.";
                        $this->db->trans_rollback();
                        return $res;
                    }
                // }
                
                if($flagVerifOperator == 1){
                    $this->db->trans_rollback();
                    $meta_data = ($this->input->post());
                    $meta_data['surat_pendukung'] = $filename;
                    
                    $this->db->insert('t_verif_sisa_cuti', [
                        'id_cuti' => $data['id_cuti'],
                        'id_m_user' => $data['id_m_user'],
                        'meta_data' => json_encode($meta_data),
                        'created_by' => $this->general_library->getId()
                    ]);

                    $res['code'] = 0;
                    $res['message'] = "Permohonan Cuti berhasil disimpan. Selanjutnya menunggu verifikasi operator.";                    
                    $this->db->trans_commit();

                    return $res;
                }

                $this->db->insert('t_pengajuan_cuti', $data);
                $insert_id = $this->db->insert_id();
                $total_year = 3;
                $tahunIni = date('Y');
                for($i = $total_year-1; $i >= 0; $i--){
                    $tahun = $tahunIni - $i;
                    $this->db->insert('t_meta_cuti',
                        [
                            'id_t_pengajuan_cuti' => $insert_id,
                            'tahun' => $tahun,
                            'jumlah' => $keterangan_cuti[$tahun],
                            'created_by' => $data['id_m_user']
                        ]
                    );
                }

                // $atasan = $this->db->select('a.*')
                //                 ->from('db_pegawai.pegawai a')
                //                 ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                //                 ->where('c.kepalaskpd', 1)
                //                 ->where('a.skpd', $this->general_library->getIdUnitKerjaPegawai())
                //                 ->get()->row_array();

                $id_m_user = $data['id_m_user'];
                // $id_m_user = 555;
                
                $pegawai = $this->kinerja->getAtasanPegawai(null, $id_m_user, 1);
                $progressCuti = $this->buildProgressCuti($pegawai, $insert_id, $id_m_user);
                // dd(json_encode($progressCuti));
                // kirim pesan yang bisa langsung direply untuk persetujuan
                // simpan dpe messageId untuk reply
                if($progressCuti){
                    if((isset($progressCuti['code']) && $progressCuti['code'] == 1)){
                        $res = $progressCuti;
                        return $res;
                    }

                    foreach($progressCuti as $pc){
                        $this->db->insert('t_progress_cuti', $pc);
                        if($pc['urutan'] == '1'){
                            $last_id = $this->db->insert_id();
                            $this->db->where('id', $insert_id)
                            ->update('t_pengajuan_cuti', [
                                'status_pengajuan_cuti' => 'Verifikasi '.$pc['nama_jabatan'],
                                'id_t_progress_cuti' => $last_id
                            ]);

                            $master = $this->db->select('*')
                                            ->from('db_pegawai.cuti')
                                            ->where('id_cuti', $data['id_cuti'])
                                            ->get()->row_array();

                            $pada_tanggal = formatDateNamaBulan($data['tanggal_mulai']);
                            if($data['tanggal_mulai'] != $data['tanggal_akhir']){
                                $pada_tanggal .= " sampai ".formatDateNamaBulan($data['tanggal_akhir']);
                            }
                            $message = "[PERMOHONAN CUTI - ".$randomString."]\n\nSelamat ".greeting().", pegawai atas nama: ".getNamaPegawaiFull($dataPegawai)." telah mengajukan Permohonan ".$master['nm_cuti']." selama ".$data['lama_cuti']." hari pada ".$pada_tanggal.". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                            // $sendTo = convertPhoneNumber($progressCuti[0]['nohp']);
                            // // $this->maxchatlibrary->sendText($sendTo, $message, 0, 0);
                            // $cronWa = [
                            //     'sendTo' => $sendTo,
                            //     'message' => $message.FOOTER_MESSAGE_CUTI,
                            //     'type' => 'text',
                            //     'ref_id' => $insert_id,
                            //     'jenis_layanan' => 'Cuti',
                            //     'table_state' => 't_progress_cuti',
                            //     'column_state' => 'chatId', 
                            //     'id_state' => $last_id
                            // ];
                            // $this->db->insert('t_cron_wa', $cronWa);
                            if(isset($progressCuti[0]['user_id_telegram']) && $progressCuti[0]['user_id_telegram']){
                                $this->db->insert('t_cron_telegram', [
                                    'type' => 'text',
                                    'method' => 'sendMessage',
                                    'sendTo' => $progressCuti[0]['user_id_telegram'],
                                    'data_post' => json_encode([
                                        'chat_id' => $progressCuti[0]['user_id_telegram'],
                                        'text' => toTelegramHtml(trim($message.FOOTER_MESSAGE_CUTI))
                                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                                    'table_state' => 't_progress_cuti',
                                    'id_state' => $last_id,
                                    'column_state' => 'messageId'
                                ]);
                            }
                        }
                    }
                } else {
                    $res['code'] = 1;
                    $res['message'] = "Terjadi Kesalahan, Data Atasan tidak ditemukan.";
                }
            } else {
                $this->db->trans_rollback();
                return $res;
            }
        } else {
            return $res;
        }
        if($res['code'] == 0){
            $this->db->trans_commit();
        } else {
            $this->db->trans_rollback();
        }
        return $res;
    }

    public function flagFixProgress($progress, $nip){
        $dataCuti = $this->db->select('c.*, a.gelar1, a.gelar2, a.nama')
                            ->from('db_pegawai.pegawai a')
                            ->join('m_user b', 'a.nipbaru_ws = b.username')
                            ->join('t_pengajuan_cuti c', 'c.id_m_user = b.id')
                            ->where('a.nipbaru_ws', $nip)
                            ->where('c.flag_active', 1)
                            ->where('c.flag_ds_cuti', 0)
                            ->where('c.flag_ditolak', 0)
                            ->order_by('c.created_date', 'desc')
                            ->limit(1)
                            ->get()->row_array();
        if($dataCuti){
            $this->db->where('id', $dataCuti['id'])
                    ->update('t_pengajuan_cuti', [
                        'status_pengajuan_cuti' => "Verifikasi ".$progress[0]['nama_jabatan']
                    ]);

            $this->db->where('id_t_pengajuan_cuti', $dataCuti['id'])
                    ->update('t_progress_cuti', [
                        'flag_active' => 0
                    ]);
            
            $newProgress = null;
            $i = 0;
            foreach($progress as $pr){
                $newProgress[$i]['id_t_pengajuan_cuti'] = $dataCuti['id'];
                $newProgress[$i]['id_m_user_verifikasi'] = $pr['id_m_user_verifikasi'];
                $newProgress[$i]['nama_jabatan'] = $pr['nama_jabatan'];
                $newProgress[$i]['nohp'] = $pr['nohp'];
                $newProgress[$i]['urutan'] = $pr['urutan'];
                $i++;
            }

            if($newProgress){
                $this->db->insert_batch('t_progress_cuti', $newProgress);

                // cari progress urutan 1 untuk update id_t_progress_cuti di t_pengajuan_cuti
                $newProgressFirst = $this->db->select('*')
                                            ->from('t_progress_cuti')
                                            ->where('id_t_pengajuan_cuti', $dataCuti['id'])
                                            ->where('flag_active', 1)
                                            ->where('urutan', 1)
                                            ->get()->row_array();
                if($newProgressFirst){
                    $this->db->where('id', $dataCuti['id'])
                            ->update('t_pengajuan_cuti', [
                                'id_t_progress_cuti' => $newProgressFirst['id'],
                                'updated_by' => $this->general_library->getId()
                            ]);
                }

                echo "done";
                // dd($newProgress);
            }
        } else {
            echo "data cuti tidak ditemukan";
        }
    }

    public function buildProgressCuti($pegawai, $insert_id, $id_m_user){
        $result = [];
        $kepalabkpsdm = $this->db->select('a.*, b.id as id_m_user, c.nama_jabatan, c.id_jabatanpeg, b.user_id_telegram')
                                ->from('db_pegawai.pegawai a')
                                ->join('m_user b', 'a.nipbaru_Ws = b.username')
                                ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                                ->where('c.kepalaskpd', 1)
                                ->where('a.skpd', '4018000')
                                ->where('b.flag_active', 1)
                                ->get()->row_array();

        $thisuser = $this->db->select('a.*, b.id as id_m_user, d.id_unitkerja, d.id_unitkerjamaster, d.nm_unitkerja, c.nama_jabatan, a.handphone,
                                d.nip_kepalaskpd_hardcode, d.flag_sekolah_negeri, e.nama_bidang, f.nama_sub_bidang, c.eselon, b.user_id_telegram')
                                ->from('db_pegawai.pegawai a')
                                ->join('m_user b', 'a.nipbaru_Ws = b.username', 'left')
                                ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                                ->join('db_pegawai.unitkerja d', 'a.skpd = d.id_unitkerja', 'left')
                                ->join('m_bidang e', 'b.id_m_bidang = e.id', 'left')
                                ->join('m_sub_bidang f', 'b.id_m_sub_bidang = f.id', 'left')
                                ->where('b.id', $id_m_user)
                                ->get()->row_array();
        $progress = null;
        if(isset($pegawai['atasan']) &&
            $pegawai['atasan']['id_unitkerja'] == '4018000' &&
            stringStartWith('Kepala', $thisuser['nama_jabatan'])){ // jika kabid di bkpsdm
                unset($pegawai['atasan']);
                unset($pegawai['kepala']);
                unset($pegawai['kadis']);
                unset($pegawai['sek']);
        } else if(isset($pegawai['kepala']) && $pegawai['kepala']['id_unitkerja'] == '4018000'){ // jika pegawai bkpsdm
            if($thisuser['nama_bidang'] && $thisuser['nama_bidang'] != "Sekretariat"){
                unset($pegawai['kepala']);
                unset($pegawai['sek']);
            }
        } else {
            // if($pegawai['atasan']['id'] == $thisuser['id_m_user']){ //jika atasan sama dengan id userloggedin, hapus atasan
            //     unset($pegawai['atasan']);
            // }
            // if(!$pegawai['atasan']){
            //     return [
            //         'code' => 1,
            //         'message' => "Data Atasan belum terdata. Silahkan menghubungi Administrator. Terima Kasih."
            //     ];
            // }
            if(($pegawai['kadis']) && $pegawai['kepala'] && $pegawai['kepala']['id'] == $pegawai['kadis']['id']){
                //jika atasan sama dengan kepala sama dengan kadis
                unset($pegawai['atasan']);
                unset($pegawai['kepala']);
            } else if($pegawai['atasan'] && $pegawai['atasan']['id'] == $pegawai['kepala']['id']){
                //jika atasan dan sama dengan kepala, hapus atasan
                unset($pegawai['atasan']);
            } else if($pegawai['kadis'] && $pegawai['atasan'] && $pegawai['atasan']['id'] == $pegawai['kadis']['id']){
                //jika atasan dan sama dengan kadis, hapus atasan
                unset($pegawai['atasan']);
            } else if($pegawai['sek'] && $pegawai['atasan'] && $pegawai['atasan']['id'] == $pegawai['sek']['id']){
                //jika atasan dan sama dengan sek, hapus atasan
                unset($pegawai['atasan']);
            }
        }


        // if($this->general_library->isProgrammer()){
        //     dd($thisuser);
        // }

        if($thisuser['eselon'] == "II A" || $thisuser['eselon'] == "II B"){
            unset($pegawai['sek']);
        }

        if(isset($pegawai['atasan']) && $pegawai['atasan']['id'] == 380){ // jika setda pak micler hapus, karena sudah pensiun
            unset($pegawai['atasan']);
        }
           
        if(in_array($thisuser['id_unitkerjamaster'], LIST_UNIT_KERJA_MASTER_SEKOLAH) ||
        stringStartWith("Puskesmas", $thisuser['nm_unitkerja']) || 
        stringStartWith("Rumah Sakit", $thisuser['nm_unitkerja']) || 
        stringStartWith("Kelurahan", $thisuser['nm_unitkerja']) 
        ){
            $tmp = $pegawai['kepala'];
            $pegawai['kepala'] = $pegawai['sek'];
            $pegawai['sek'] = $tmp;
            // dd($pegawai);
        }

        $new_progress = null;
        if($pegawai){
            foreach($pegawai as $peg){
                if($peg && $peg['id'] != $thisuser['id_m_user'] && $peg['id'] != $kepalabkpsdm['id_m_user']){
                    $new_progress[] = $peg;
                }
            }
            
            $i = 0;
            if($new_progress){
                foreach($new_progress as $np){
                    $result[$i]['id_m_user_verifikasi'] = $np['id'];
                    $result[$i]['nama_jabatan'] = isset($np['nama_jabatan_tambahan']) && $np['nama_jabatan_tambahan'] ? $np['nama_jabatan_tambahan'] : $np['nama_jabatan'];
                    $result[$i]['nohp'] = $np['handphone'];
                    $result[$i]['user_id_telegram'] = $np['user_id_telegram'];
                    $result[$i]['id_jabatan'] = isset($np['id_jabatanpeg']) ? $np['id_jabatanpeg'] : null;
                    $i++;
                }
            }
        }
        if(in_array($thisuser['id_unitkerjamaster'], LIST_UNIT_KERJA_MASTER_SEKOLAH) &&
            $thisuser['nip_kepalaskpd_hardcode'] != $thisuser['nipbaru_ws']){
            // jika pegawai sekolah dan bukan kepsek dan result[0] bukan kepsek, return false agar diisi dulu kepala sekolahnya 
            if($thisuser['id_unitkerjamaster'] == 8000000 && (!stringStartWith("Kepala Taman", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plt. Kepala Taman", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plh. Kepala Taman", $result[0]['nama_jabatan']) &&
                !stringStartWith("Kepala Sekolah", $result[0]['nama_jabatan']) &&
                !stringStartWith("Kepala Taman", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plt. Kepala Sekolah", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plh. Kepala Sekolah", $result[0]['nama_jabatan']) &&
                !stringStartWith("Kepala Bidang", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plt. Kepala Bidang", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plh. Kepala Bidang", $result[0]['nama_jabatan'])) &&
                $thisuser['flag_sekolah_negeri'] == 1){ // TK 
                return [
                    'code' => 1,
                    'message' => "Kepala Sekolah belum terdata di sistem. Silahkan menghubungi Administrator. Terima Kasih."
                ];
            } else if($thisuser['id_unitkerjamaster'] != 8000000 &&
                (!stringStartWith("Kepala Sekolah", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plt. Kepala Sekolah", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plh. Kepala Sekolah", $result[0]['nama_jabatan']) &&
                !stringStartWith("Kepala Bidang", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plt. Kepala Bidang", $result[0]['nama_jabatan']) &&
                !stringStartWith("Plh. Kepala Bidang", $result[0]['nama_jabatan'])) &&
                $thisuser['flag_sekolah_negeri'] == 1){ // SD, SMP, SMA 
                return [
                    'code' => 1,
                    'message' => "Kepala Sekolah belum terdata di sistem. Silahkan menghubungi Administrator. Terima Kasih."
                ];
            }
            // if($this->general_library->isProgrammer()){
            //     dd($pegawai);
            // }
        }
        
        return $this->pelengkapDataProgressCuti($result, $insert_id, $kepalabkpsdm);
    }

    public function pelengkapDataProgressCuti($list, $insert_id, $kepalabkpsdm){
        $result = null;
        $urutan = 1;
        $i = 0;
        foreach($list as $l){
            // dd($l);
            $result[$i] = $l;
            $result[$i]['created_by'] = $this->general_library->getId();
            $result[$i]['id_t_pengajuan_cuti'] = $insert_id;
            $result[$i]['id_jabatan'] = $l['id_jabatan'];
            $result[$i]['urutan'] = $urutan++;
            $i++;
        }

        $last = $i++;
        $result[$last]['id_m_user_verifikasi'] = $kepalabkpsdm['id_m_user'];
        $result[$last]['nama_jabatan'] = $kepalabkpsdm['nama_jabatan'];
        $result[$last]['id_t_pengajuan_cuti'] = $insert_id;
        $result[$last]['nohp'] = $kepalabkpsdm['handphone'];
        $result[$last]['id_jabatan'] = $kepalabkpsdm['id_jabatanpeg'];
        $result[$last]['created_by'] = $this->general_library->getId();
        $result[$last]['urutan'] = $urutan++;

        return $result;
    }

    public function deleteOperatorPermohonanCuti($id){
        $this->db->where('id', $id)
                ->update('t_verif_sisa_cuti', [
                    'flag_active' => 0,
                    'updated_by' => $this->general_library->getId()
                ]);
    }

    public function deletePermohonanCuti($id, $flag_delete_record = 1, $flag_sk_terbit = 0){
        $res['code'] = 0;
        $res['message'] = 'OK';
        $res['data'] = null; 
        
        $this->db->trans_begin();

        $data = $this->db->select('*')
                        ->from('t_pengajuan_cuti')
                        ->where('id', $id)
                        ->get()->row_array();

        $meta_cuti = null;
        $list_meta_cuti = $this->db->select('*')
                            ->from('t_meta_cuti')
                            ->where('id_t_pengajuan_cuti', $id)
                            ->get()->result_array();
                            
        $list_tahun_meta_cuti = null;
        // if($list_meta_cuti){
            foreach($list_meta_cuti as $lmc){
                $meta_cuti[$lmc['tahun']] = $lmc;
                $list_tahun_meta_cuti[] = $lmc['tahun'];
            }
        // }
        $sisa_cuti = $this->db->select('*')
                            ->from('t_sisa_cuti')
                            ->where('id_m_user', $data['id_m_user'])
                            ->where_in('tahun', $list_tahun_meta_cuti)
                            ->where('flag_active', 1)
                            ->get()->result_array();
        // if($sisa_cuti){
            foreach($sisa_cuti as $sc){
                $this->db->where('id', $sc['id'])
                        ->update('t_sisa_cuti', [
                            'sisa' => floatval($sc['sisa']) + floatval($meta_cuti[$sc['tahun']]['jumlah']),
                            'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                        ]);
            }
        // }

        if($flag_delete_record == 1){
            $this->db->where('id', $id)
                ->update('t_pengajuan_cuti', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
        }

        // $this->db->where('id_t_pengajuan_cuti', $id)
        //         ->update('t_meta_cuti', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);

        // jika SK sudah terbit, hapus data cuti di profil, di dokumen pendukung
        if($flag_sk_terbit == 1){
            $file_permohonan_delete_cuti = null;
            if($_FILES['file_delete_cuti']){
                $config['upload_path'] = './assets/dokumen_pendukung_cuti/delete_request';
                $config['allowed_types'] = '*';
                $_FILES['file_delete_cuti']['name'] = "request_delete_".date('ymdhis')."_".$_FILES['file_delete_cuti']['name']; 
                $this->load->library('upload',$config);
                if($this->upload->do_upload('file_delete_cuti')){
                    $upload = $this->upload->data();
                    $file_permohonan_delete_cuti = $upload['file_name'];
                } else {
                    $res['code'] = 1;
                    $res['message'] = "Data Gagal Disimpan.\n".$this->upload->display_errors();
                }
            }
            
            $inputPost = $this->input->post();
            $this->db->insert('t_delete_pengajuan_cuti', [
                'keterangan' => $inputPost['keterangan'],
                'url_file' => $file_permohonan_delete_cuti,
                'created_by' => $this->general_library->getId(),
                'id_t_pengajuan_cuti' => $data['id']
            ]);

            $expl = explode("-", $data['tanggal_mulai']);
            $dokpen = $this->db->select('*')
                            ->from('t_dokumen_pendukung')
                            ->where('id_m_user', $data['id_m_user'])
                            ->where('tanggal', floatval($expl[2]))
                            ->where('bulan', floatval($expl[1]))
                            ->where('tahun', floatval($expl[0]))
                            ->where('flag_active', 1)
                            ->get()->row_array();
            if($dokpen){
                $this->db->where('random_string', $dokpen['random_string'])
                        ->where('flag_active', 1)
                        ->where('id_m_user', $data['id_m_user'])
                        ->update('t_dokumen_pendukung', [
                            'flag_active' => 0,
                            'updated_by' => $this->general_library->getId(),
                            'updated_date' => date('Y-m-d H:i:s')
                        ]);
            }

            $pegCuti = $this->db->select('a.*')
                            ->from('db_pegawai.pegcuti a')
                            ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                            ->join('m_user c', 'b.nipbaru_ws = c.username')
                            ->where('c.flag_active', 1)
                            ->where('c.id', $data['id_m_user'])
                            ->where('a.tglmulai', $data['tanggal_mulai'])
                            ->where('a.flag_active', 1)
                            ->get()->row_array();
            if($pegCuti){
                $this->db->where('id', $pegCuti['id'])
                        ->update('db_pegawai.pegcuti', [
                            'flag_active' => 0,
                            'updated_by' => $this->general_library->getId(),
                            'updated_date' => date('Y-m-d H:i:s')
                        ]);
            }
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
        return $res;
    }

    public function loadRiwayatPermohonanCuti(){
        $operatorVerif = $this->db->select('a.*, b.nm_cuti')
                                    ->from('t_verif_sisa_cuti a')
                                    ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                                    ->where('a.id_m_user', $this->general_library->getId())
                                    ->where('a.flag_active', 1)
                                    ->where('a.status_verifikasi !=', 1)
                                    ->order_by('a.created_date', 'desc')
                                    ->group_by('a.id')
                                    ->get()->result_array();

        $result = null;
        $riwayat = $this->db->select('a.*, a.status_pengajuan_cuti, c.nm_cuti, d.id as id_progress_cuti, e.id_t_nomor_surat, 
            e.flag_active as flag_active_usul_ds, f.id as id_t_dokumen_pendukung')
                    ->from('t_pengajuan_cuti a')
                    // ->join('m_status_pengajuan_cuti b', 'a.id_m_status_pengajuan_cuti = b.id')
                    ->join('db_pegawai.cuti c', 'a.id_cuti = c.id_cuti')
                    ->join('t_progress_cuti d', 'd.id_t_pengajuan_cuti = a.id AND d.flag_verif = 1', 'left')
                    ->join('t_usul_ds e', 'a.id = e.ref_id AND e.table_ref = "t_pengajuan_cuti"', 'left')
                    ->join('t_dokumen_pendukung f', 'a.random_string = f.random_string AND f.status = 2 AND f.flag_active = 1', 'left')
                    ->where('a.id_m_user', $this->general_library->getId())
                    ->where('a.flag_active', 1)
                    // ->where('e.flag_active', 1)
                    ->order_by('created_date', 'desc')
                    ->group_by('a.id')
                    ->get()->result_array();
        
        $list_id = null;

        if($operatorVerif){
            // if($this->general_library->getId() == 119){
            //     dd($operatorVerif);
            // }
            foreach($operatorVerif as $ov){
                $dt = json_decode($ov['meta_data'], true);
                $lamaCuti = explode(" ", $dt['lama_cuti']);
                $newOv['id'] = $ov['id'];
                $newOv['nm_cuti'] = $ov['nm_cuti'];
                $newOv['tanggal_mulai'] = $dt['tanggal_mulai'];
                $newOv['tanggal_akhir'] = $dt['tanggal_akhir'];
                $newOv['lama_cuti'] = $lamaCuti[0];
                $newOv['created_date'] = $ov['created_date'];
                $newOv['status_pengajuan_cuti'] = $ov['keterangan'] ? $ov['keterangan'] : "Menunggu Verifikasi Operator";
                $newOv['flag_operator_verif'] = 1;
                $newOv['status_verifikasi_operator'] = $ov['status_verifikasi'];
                $result[] = $newOv;
            }    
        }

        if($riwayat){
            foreach($riwayat as $rw){
                $list_id[] = $rw['id'];
                $result[$rw['id']] = $rw;
            }
        }

        $meta = null;
        if($list_id){
            $meta = $this->db->select('a.*')
                        ->from('t_meta_cuti a')
                        ->where_in('a.id_t_pengajuan_cuti', $list_id)
                        ->where('flag_active', 1)
                        ->order_by('tahun', 'desc')
                        ->get()->result_array();
            if($meta){
                foreach($meta as $m){
                    if(isset($result[$m['id_t_pengajuan_cuti']])){
                        $result[$m['id_t_pengajuan_cuti']]['detail'][$m['tahun']] = $m;
                    }
                }
            }
        }

        if($result){
            usort($result, function($a, $b) {
                return ($b['created_date'] > $a['created_date']);
            });

            $temp = $result;
            $result = null;
            foreach($temp as $t){
                $result[$t['id']] = $t;
            }
        }

        return $result;
    }

    public function countJumlahHariCuti($data, $flagVerifOperator = 0){
		$res['code'] = 0;
		$res['message'] = 'Permohonan Cuti Berhasil';
		$res['data'] = null;
        // cek jika cuti tahunan atau cuti besar
        if($data['id_cuti'] == "00" || $data['id_cuti'] == "10"){
            $hari_libur = $this->db->select('*')
                                ->from('t_hari_libur')
                                ->where('flag_active', 1)
                                ->where('flag_hari_libur_nasional', 1)
                                ->where('bulan', date('m'))
                                ->where('tahun', date('Y'))
                                ->order_by('tanggal')
                                ->get()->result_array();
            if($hari_libur){
                foreach($hari_libur as $hl){
                    if(date('Y-m-d') == $hl['tanggal']){
                        if($flagVerifOperator == 1){
                            $res['code'] = 1;
                            $res['message'] = 'Permohonan Cuti hanya dapat diajukan pada hari kerja';
                            return $res;
                        }
                    }
                }
            }

            $date = date('Y-m-d H:i:s');
            $expl = explode(" ", $date);
            $dateOnly = $expl[0];
            $timeOnly = $expl[1];
            $maxJam = 1;

            $jam_kerja = $this->db->select('*')
                ->from('t_jam_kerja')
                ->where('id_m_jenis_skpd', 1)
                ->where('flag_event', 0)
                ->where('flag_active', 1)
                ->order_by('created_date')
                ->get()->row_array();

            if(getNamaHari($dateOnly) == "Sabtu" || getNamaHari($dateOnly) == "Minggu"){
                if($flagVerifOperator == 1){
                    $res['code'] = 1;
                    $res['message'] = 'Permohonan Cuti hanya dapat diajukan pada hari kerja';
                    return $res;
                }
            } else {
                $jamPulang = $jam_kerja['wfo_pulang'];
                if(getNamaHari($dateOnly) == "Jumat"){
                    $jamPulang = $jam_kerja['wfoj_pulang'];
                }

                $diff = strtotime($jamPulang) - strtotime($timeOnly);
                if($diff < ($maxJam * (3600 - 59))){
                    if($flagVerifOperator == 1){
                        $prog = $this->session->userdata('programmer_session');
                        if($prog && $prog['user_logged_in'] != null){

                        } else {
                            $res['code'] = 1;
                            $res['message'] = "Waktu maksimal pengajuan Permohonan Cuti adalah ".$maxJam." jam sebelum waktu pulang";
                            return $res;
                        }
                        
                    }
                }
            }

            $startDate = strtotime($data['tanggal_mulai']);
            $endDate = strtotime($data['tanggal_akhir']);
            $today = strtotime(date('d-m-Y'));
            $prog = $this->session->userdata('programmer_session');
            if($prog && $prog['user_logged_in'] != null){
                $res['data'] = countHariKerjaDateToDate($data['tanggal_mulai'], $data['tanggal_akhir']);
            } else {
                if($endDate < $startDate){
                    $res['code'] = 1;
                    $res['message'] = 'Tanggal Akhir tidak boleh melebihi Tanggal Mulai';
                } else if($data['id_cuti'] == 0 && $startDate < $today){
                    $res['code'] = 1;
                    $res['message'] = 'Tanggal Mulai tidak boleh kurang dari hari ini';
                } else if($startDate == $today){
                    $res['code'] = 1;
                    $res['message'] = 'Tanggal Mulai tidak boleh sama dengan tanggal hari ini';
                } else {
                    $res['data'] = countHariKerjaDateToDate($data['tanggal_mulai'], $data['tanggal_akhir']);
                }
            }
        }

		return $res;
	}

    public function loadDetailCutiVerifOperator($id){
        return $this->db->select('a.*, c.gelar1, c.gelar2, c.nama, d.nama_jabatan, e.nm_pangkat, c.nipbaru_ws, f.nm_unitkerja, g.nm_cuti, c.handphone,
                h.nama as nama_verifikator, b.id as id_m_user')
                ->from('t_verif_sisa_cuti a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->join('db_pegawai.jabatan d', 'c.jabatan = d.id_jabatanpeg')
                ->join('db_pegawai.pangkat e', 'c.pangkat = e.id_pangkat')
                ->join('db_pegawai.unitkerja f', 'c.skpd = f.id_unitkerja')
                ->join('db_pegawai.cuti g', 'a.id_cuti = g.id_cuti')
                ->join('m_user h', 'a.id_m_user_verif = h.id', 'left')
                ->where('b.flag_active', 1)
                ->where('a.flag_active', 1)
                ->where('a.id', $id)
                ->get()->row_array();
    }

    public function searchOperatorPermohonanCuti(){
        $data = $this->input->post();

        $this->db->select('a.*, c.gelar1, c.gelar2, c.nama, d.nama_jabatan, e.nm_pangkat, c.nipbaru_ws, f.nm_unitkerja, g.nm_cuti')
                ->from('t_verif_sisa_cuti a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->join('db_pegawai.jabatan d', 'c.jabatan = d.id_jabatanpeg')
                ->join('db_pegawai.pangkat e', 'c.pangkat = e.id_pangkat')
                ->join('db_pegawai.unitkerja f', 'c.skpd = f.id_unitkerja')
                ->join('db_pegawai.cuti g', 'a.id_cuti = g.id_cuti')
                ->where('b.flag_active', 1)
                ->where('a.flag_active', 1)
                ->where('MONTH(a.created_date)', $data['bulan'])
                ->where('YEAR(a.created_date)', $data['tahun'])
                ->order_by('a.status_verifikasi', 'asc')
                ->order_by('a.created_date', 'asc');

        if(!isset($data['id_unitkerja']) && $data['id_unitkerja'] != 0){
            $this->db->where('c.skpd', $data['id_unitkerja']);
        }

        return $this->db->get()->result_array();

    }

    public function searchPermohonanCuti(){
        $data = $this->input->post();
        if(!isset($data['id_unitkerja'])){
            // $data['id_unitkerja'] = $this->general_library->getIdUnitKerjaPegawai();
            $data['id_unitkerja'] = 0;
        }

        // if(!$this->general_library->isKepalaBkpsdm() 
        // || !$this->general_library->isAdminAplikasi() 
        // || !$this->general_library->isHakAkses('verifikasi_permohonan_cuti') 
        // || !$this->general_library->isProgrammer()){
    	// 	$data['unitkerja'] = $this->general->getGroupUnitKerja($this->general_library->getIdUnitKerjaPegawai());
        // }

        $this->db->select('a.*, c.nm_cuti, e.gelar1, e.nama, e.gelar2, e.nipbaru_ws, f.nm_unitkerja, a.status_pengajuan_cuti, h.id_m_user_verifikasi')
                ->from('t_pengajuan_cuti a')
                ->join('db_pegawai.cuti c', 'a.id_cuti = c.id_cuti')
                ->join('m_user d', 'a.id_m_user = d.id')
                ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
                ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
                ->join('t_progress_cuti g', 'a.id = g.id_t_pengajuan_cuti', 'left')
                ->join('t_progress_cuti h', 'a.id_t_progress_cuti = h.id', 'left')
                ->where('a.flag_active', 1)
                ->where('MONTH(a.created_date)', $data['bulan'])
                ->where('YEAR(a.created_date)', $data['tahun'])
                ->group_by('a.id')
                ->order_by('created_date', 'asc');

        if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
            $this->db->where('e.skpd', $data['id_unitkerja']);
        }

        if(!$this->general_library->isProgrammer() &&
        !$this->general_library->isKepalaBkpsdm() &&
        !$this->general_library->isHakAkses('admin_pengajuan_cuti')){ 
            // jika bukan programmer ato bukan kaban atau bukan admin pengajuan cuti, cari yang hanya bisa diverifikasi
            $this->db->where('g.id_m_user_verifikasi', $this->general_library->getId());
        }

        $result = $this->db->get()->result_array();
        // dd($result);
        
        usort($result, function($a, $b) {
            if ($a['id_m_user_verifikasi'] != $this->general_library->getId()) {
                return 1;
            } elseif ($a['id_m_user_verifikasi'] == $this->general_library->getId()) {
                return -1;
            }
            return 0;
        });
        // if(isset($data['id_m_status_pengajuan_cuti']) && $data['id_m_status_pengajuan_cuti'] != "0"){
        //     $this->db->where('a.id_m_status_pengajuan_cuti', $data['id_m_status_pengajuan_cuti']);
        // }

        // if($this->general_library->isKepalaPd() && !$this->general_library->isKepalaBkpsdm()){
        //     $this->db->where('e.skpd', $this->general_library->getUnitKerjaPegawai());
        // }

        if($this->general_library->isProgrammer() ||
        $this->general_library->isHakAkses('admin_pengajuan_cuti')){ // jika programmer atau admin cuti, kirim semua data
            return $result;
        }

        if($result){
            $temp = $result;
            $result = null;
            $result['list_bisa_verif'] = null;
            $result['list_tidak_bisa_verif'] = null;

            foreach($temp as $t){
                if($t['id_m_user_verifikasi'] == $this->general_library->getId()){
                    $result['list_bisa_verif'][] = $t;
                } else {
                    $result['list_tidak_bisa_verif'][] = $t;
                }
            }
        }

        return $result;
    }

    public function authVerifEncryptCuti($enc_string){
        $res['code'] = 0;
        $res['message'] = "ok";
        $res['data'] = null;
        $res['kepalapd'] = false;
        $res['kepalabkpsdm'] = false;
        $res['id_unitkerja'] = null;
        $decrypt = simpleDecrypt($enc_string);
        $explode = explode("-", $decrypt);
        // dd($decrypt);
        if(count($explode) <= 1){
            $res['code'] = 1;
            $res['message'] = 'Link yang Anda gunakan tidak valid';
        } else {
            $res['data'] = $this->loadDetailCutiVerif($explode[1]);
            if(!$res['data']){
                $res['code'] = 1;
                $res['message'] = 'Link yang Anda gunakan tidak valid';
            } else {
                $user = $this->db->select('a.*, c.kepalaskpd')
                                ->from('db_pegawai.pegawai a')
                                ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                                ->where('a.nipbaru_ws', $explode[0])
                                ->get()->row_array();
                if((($user['skpd'] == $res['data']['id_unitkerja']) || ($user['skpd'] == ID_UNITKERJA_BKPSDM)) && $user['kepalaskpd'] == 1){
                    //jika kepala PD atau kepala BKPSDM maka valid
                    if($user['skpd'] == $res['data']['id_unitkerja'] && $user['kepalaskpd'] == 1){
                        $res['kepalapd'] = true;
                    }

                    if($user['skpd'] == ID_UNITKERJA_BKPSDM && $user['kepalaskpd'] == 1){
                        $res['kepalabkpsdm'] = true;
                    }

                    $res['id_unitkerja'] = $user['skpd'];
                } else {
                    $res['code'] = 1;
                    $res['message'] = 'Link yang Anda gunakan tidak valid';
                }
            }
        }
        
        return $res;
    }

    public function loadDetailCutiVerif($id){
        $result['detail'] = null;
        $meta = null;
        $result = $this->db->select('a.*, c.nm_cuti, e.gelar1, e.nama, e.gelar2, e.nipbaru_ws, f.nm_unitkerja,
                g.nama_jabatan, h.nm_pangkat, d.id as id_m_user, g.eselon, f.id_unitkerja, i.id_m_user_verifikasi')
                ->from('t_pengajuan_cuti a')
                ->join('db_pegawai.cuti c', 'a.id_cuti = c.id_cuti', 'left')
                ->join('m_user d', 'a.id_m_user = d.id', 'left')
                ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws', 'left')
                ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja', 'left')
                ->join('db_pegawai.jabatan g', 'e.jabatan = g.id_jabatanpeg', 'left')
                ->join('db_pegawai.pangkat h', 'e.pangkat = h.id_pangkat', 'left')
                ->join('t_progress_cuti i', 'a.id_t_progress_cuti = i.id', 'left')
                ->where('a.flag_active', 1)
                ->where('a.id', $id)
                ->get()->row_array();

        if($result){
            $meta = $this->db->select('a.*')
                        ->from('t_meta_cuti a')
                        ->where('a.id_t_pengajuan_cuti', $result['id'])
                        // ->where('flag_active', 1)
                        ->order_by('tahun', 'desc')
                        ->get()->result_array();
        }

        if($meta){
            $result['detail'] = $meta;
        }

        return $result;
    }

    public function getDetailCuti(){
        $data = $this->db->select('a.*, b.nm_cuti, d.handphone, b.nomor_cuti, d.gelar1, d.nama, d.gelar2, d.nipbaru_ws, e.nm_pangkat,
                        f.nama_jabatan, g.nm_unitkerja, g.id_unitkerja')
                        ->from('t_pengajuan_cuti a')
                        ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                        ->join('m_user c', 'c.id = a.id_m_user')
                        ->join('db_pegawai.pegawai d', 'd.nipbaru_ws = c.username')
                        ->join('db_pegawai.pangkat e', 'd.pangkat = e.id_pangkat')
                        ->join('db_pegawai.jabatan f', 'd.jabatan = f.id_jabatanpeg')
                        ->join('db_pegawai.unitkerja g', 'd.skpd = g.id_unitkerja')
                        ->where('a.id', 7)
                        ->get()->row_array();
        return $data;
    }

    public function saveVerifikasiPermohonanCuti($status, $id, $kepalapd = 0, $kepalabkpsdm = 0){
        $this->db->trans_begin();

        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        $res['status'] = null;
        $data_verif = $this->input->post();
        
        $data = $this->db->select('a.*, b.nm_cuti, d.handphone, b.nomor_cuti, d.gelar1, d.nama, d.gelar2, d.nipbaru_ws, e.nm_pangkat,
                        f.nama_jabatan, g.nm_unitkerja, g.id_unitkerja, a.tanggal_mulai, a.tanggal_akhir')
                        ->from('t_pengajuan_cuti a')
                        ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                        ->join('m_user c', 'c.id = a.id_m_user')
                        ->join('db_pegawai.pegawai d', 'd.nipbaru_ws = c.username', 'left')
                        ->join('db_pegawai.pangkat e', 'd.pangkat = e.id_pangkat', 'left')
                        ->join('db_pegawai.jabatan f', 'd.jabatan = f.id_jabatanpeg', 'left')
                        ->join('db_pegawai.unitkerja g', 'd.skpd = g.id_unitkerja', 'left')
                        ->where('a.id', $id)
                        ->get()->row_array();

        $res['data'] = $data;
        $res['progress'] = $this->getProgressCutiAktif($id);

        if($res['progress']){
            $update_data_pengajuan = null;
            // if($res['progress']['current']['jabatan'] == ID_JABATAN_KABAN_BKPSDM){
            // if($res['progress']['current']['jabatan'] == $this->getDataKabanBkd()['id_jabatanpeg']){
            //     $res['code'] = 1;
            //     $res['message'] = "Silahkan melakukan Digital Signature untuk Verifikasi Permohonan Cuti berikut.";
            // } else 
            if($res['progress']['current']['id_m_user_verifikasi'] == $this->general_library->getId()){
                // if(formatDateOnly(date("Y-m-d")) > formatDateOnly($data['tanggal_mulai'])){
                //     $res['code'] = 1;
                //     $res['message'] = "Verifikasi tidak dapat dilakukan karena sudah melebihi tanggal mulai cuti.";
                //     return $res;
                // }
                $reply = "*[PERMOHONAN CUTI - ".$data['random_string']."]*\n\nSelamat ".greeting().", \nYth. ".getNamaPegawaiFull($data).", permohonan ".$data['nm_cuti']." Anda telah ";
                if($status == 1){ // jika diterima
                    $reply .= "*DISETUJUI*";
                    if($res['progress']['next']){
                        $update_data_pengajuan = [
                            'status_pengajuan_cuti' => $res['progress']['next']['keterangan'],
                            'id_t_progress_cuti' => $res['progress']['next']['id']
                        ];
                    }
                    // jika masih ada next verifikator
                    if($res['progress']['next']){
                        $pada_tanggal = formatDateNamaBulan($data['tanggal_mulai']);
                        if($data['tanggal_mulai'] != $data['tanggal_akhir']){
                            $pada_tanggal .= " sampai ".formatDateNamaBulan($data['tanggal_akhir']);
                        }
                        if($res['progress']['current']){
                            $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$data['random_string']."]*\n\nSelamat ".
                            greeting().", pegawai atas nama: ".
                            getNamaPegawaiFull($data).
                            " telah mengajukan Permohonan ".
                            $data['nm_cuti']." selama ".$data['lama_cuti'].
                            " hari pada ".$pada_tanggal." dan telah diverifikasi oleh "
                            .$res['progress']['current']['nama_jabatan'].
                            ". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                        } else {
                            $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$data['random_string']."]*\n\nSelamat ".greeting().", pegawai atas nama: ".getNamaPegawaiFull($data)." telah mengajukan Permohonan ".$data['nm_cuti']." selama ".$data['lama_cuti']." hari pada ".$pada_tanggal.". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                        }
                        // $replyToNextVerifikator = "*[PERMOHONAN CUTI - ".$data['random_string']."]*\n\nSelamat ".greeting().", pegawai atas nama: ".getNamaPegawaiFull($data)." telah mengajukan Permohonan ".$data['nm_cuti'].". \n\nBalas dengan cara mereply pesan ini, kemudian ketik YA untuk menyetujui atau TIDAK untuk menolak.";
                        if($res['progress']['next']['jabatan'] == ID_JABATAN_KABAN_BKPSDM){ // jika next kaban, buat nods SK Cuti
                            $path_file = 'arsipcuti/nods/CUTI_'.$res['data']['nipbaru_ws'].'_'.date("Y", strtotime($res['data']['created_date'])).'_'.date("m", strtotime($res['data']['created_date'])).'_'.date("d", strtotime($res['data']['created_date'])).'.pdf';
                            $update['url_sk_temp'] = $path_file;
                            // dd($path_file);
                            $mpdf = new \Mpdf\Mpdf([
                                'format' => 'Legal-P',
                                // 'debug' => true
                            ]);
                            $html = $this->load->view('kepegawaian/V_SKPermohonanCuti', $res, true);
                            $mpdf->WriteHTML($html);
                            $mpdf->showImageErrors = true;
                            $mpdf->Output($path_file, 'F');
                            $this->db->where('id', $data['id'])
                                        ->update('t_pengajuan_cuti', $update);
                        }

                        $cronWaNextVerifikator = [
                            'sendTo' => convertPhoneNumber($res['progress']['next']['nohp']),
                            'message' => trim($replyToNextVerifikator.FOOTER_MESSAGE_CUTI),
                            'type' => 'text',
                            'ref_id' => $data['id'],
                            'jenis_layanan' => 'Cuti',
                            'table_state' => 't_progress_cuti',
                            'column_state' => 'chatId',
                            'id_state' => $res['progress']['next']['id']
                        ];
                        if($cronWaNextVerifikator){
                            if($res['progress']['next']['nohp'] == NOMOR_HP_KABAN){
                                if($data['id_unitkerja'] == 4018000){
                                    $this->db->insert('t_cron_wa', $cronWaNextVerifikator);
                                }
                            }
                        } else {
                            $this->db->insert('t_cron_wa', $cronWaNextVerifikator);
                        }
                    }

                    if(!$res['progress']['next'] || $res['progress']['next']['id_m_user_verifikasi'] == $this->getDataKabanBkd()['id_m_user']){ // jika kaban yang verif atau selanjutnya kaban, input di usul DS
                        $dataCuti = $this->db->select('a.*, b.nm_cuti, b.nomor_cuti, d.gelar1, d.nama, d.gelar2, d.nipbaru_ws, e.nm_pangkat,
                                f.nama_jabatan, g.nm_unitkerja, a.id as id_t_pengajuan_cuti,
                                g.id_unitkerja, b.id_cuti, c.id as id_m_user, d.id_peg, d.handphone, d.nipbaru_ws')
                                ->from('t_pengajuan_cuti a')
                                ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                                ->join('m_user c', 'c.id = a.id_m_user')
                                ->join('db_pegawai.pegawai d', 'd.nipbaru_ws = c.username')
                                ->join('db_pegawai.pangkat e', 'd.pangkat = e.id_pangkat')
                                ->join('db_pegawai.jabatan f', 'd.jabatan = f.id_jabatanpeg', 'left')
                                ->join('db_pegawai.unitkerja g', 'd.skpd = g.id_unitkerja')
                                ->where('a.id', $data['id'])
                                ->get()->row_array();
                        $this->inputDokumenPendukungCuti($dataCuti);
    
                        $master = $this->db->select('*')
                                ->from('m_jenis_layanan')
                                ->where('integrated_id', $dataCuti['id_cuti'])
                                ->get()->row_array();
    
                        $nomor_surat = "";
                        if(FLAG_INPUT_MANUAL_NOMOR_SURAT_CUTI == 0){
                            $tahun = date('Y');
                            $counter = qounterNomorSurat($tahun);
                            $nomor_surat = $master['nomor_surat']."/BKPSDM/SK/".$counter."/".$tahun;
                            $resCuti['data']['nomor_surat'] = $nomor_surat;
                        }
    
                        $resCuti['data'] = $dataCuti;
                        // $resCuti['data']['ds'] = 1;
                        $resCuti['data']['nomor_surat'] = $nomor_surat;
    
                        $filename = 'CUTI_'.$resCuti['data']['nipbaru_ws'].'_'.date("Y", strtotime($resCuti['data']['tanggal_mulai']))."_".date("m", strtotime($resCuti['data']['tanggal_mulai'])).'_'.date("d", strtotime($resCuti['data']['tanggal_mulai'])).'.pdf';
                        $path_file = 'arsipcuti/'.$filename;
    
                        // $randomString = generateRandomString(30, 1, 't_file_ds'); 
                        // $contentQr = trim(base_url('verifPdf/'.str_replace( array( '\'', '"', ',' , ';', '<', '>' ), ' ', $randomString)));
                        // $resCuti['qr'] = generateQr($contentQr);
    
                        $mpdf = new \Mpdf\Mpdf([
                            'format' => 'Legal-P',
                        ]);
    
                        $html = $this->load->view('kepegawaian/V_SKPermohonanCuti', $resCuti, true);
                        $mpdf->WriteHTML($html);
                        $mpdf->showImageErrors = true;
                        $mpdf->Output($path_file, 'F');
    
                        $perihal = 'SURAT IZIN '.strtoupper($dataCuti['nm_cuti']).' PEGAWAI a.n. '.getNamaPegawaiFull($dataCuti);
    
                        if(FLAG_INPUT_MANUAL_NOMOR_SURAT_CUTI == 0){
                            $this->db->insert('t_nomor_surat', [
                                'perihal' => $perihal,
                                'counter' => $counter,
                                'nomor_surat' => $nomor_surat,
                                // 'created_by' => $kepala_bkpsdm['id_m_user'],
                                'tanggal_surat' => $dataCuti['created_date'],
                                'id_m_jenis_layanan' => $master['id']
                            ]);
                            $last_insert_nomor_surat = $this->db->insert_id();
                        }
                        
                        $usulDs = $this->db->select('*')
                                        ->from('t_usul_ds')
                                        ->where('flag_active', 1)
                                        ->where('ref_id', $dataCuti['id_t_pengajuan_cuti'])
                                        ->where('table_ref', 't_pengajuan_cuti')
                                        ->get()->row_array();
                        
                        if(!$usulDs){
                            $this->db->where('id', $dataCuti['id_t_pengajuan_cuti'])
                                    ->update('t_pengajuan_cuti', [
                                        'url_sk' => $path_file,
                                        'meta_data' => json_encode($resCuti)
                                    ]);
    
                            $usulCuti['table_ref'] = "t_pengajuan_cuti";
                            $usulCuti['ref_id'] = $dataCuti['id_t_pengajuan_cuti'];
                            $usulCuti['nama_kolom_ds'] = 'flag_ds_cuti';
                            $usulCuti['ds_code'] = "$";
                            $usulCuti['page'] = 1;
                            $usulCuti['flag_use_nomor_surat'] = 1;
                            $usulCuti['keterangan'] = $perihal;
                            $usulCuti['id_m_jenis_layanan'] = $master['id'];
                            $usulCuti['url_ds'] = $path_file;
                            $usulCuti['id_m_user'] = $dataCuti['id_m_user'];
                            $usulCuti['meta_view'] = 'kepegawaian/V_SKPermohonanCuti';
                            $usulCuti['files'][0]['url'] = $path_file;
                            $usulCuti['files'][0]['name'] = generateRandomString()."_".$filename;
    
                            $this->layanan->submitUploadFileUsulDs($usulCuti, 1);
                        }
                    }
                } else if($status == 0){ // jika ditolak
                    $reply .= "*DITOLAK*";
                    $update_data_pengajuan = [
                        'status_pengajuan_cuti' => 'Ditolak oleh'.$res['progress']['current']['nama_jabatan'],
                        'flag_ditolak' => 1
                    ];
                    $this->updateSisaCuti($data['id'], 'plus');
                }
                $reply .= ' oleh '.$res['progress']['current']['nama_jabatan'].' pada '.formatDateNamaBulanWT(date('Y-m-d H:i:s')); // pilih dari progress untuk progress yang aktif
                if($res['code'] == 0){
                    if($update_data_pengajuan){
                        $this->db->where('id', $data['id'])
                                ->update('t_pengajuan_cuti', $update_data_pengajuan);
                    }

                    $cronWaPegawai = [
                        'sendTo' => convertPhoneNumber($data['handphone']),
                        'message' => trim($reply.FOOTER_MESSAGE_CUTI),
                        'type' => 'text',
                        'ref_id' => $data['id'],
                        'jenis_layanan' => 'Cuti'
                    ];
                    $this->db->insert('t_cron_wa', $cronWaPegawai);

                    $this->db->where('id', $res['progress']['current']['id'])
                                ->update('t_progress_cuti', [
                                    'flag_verif' => 1,
                                    'flag_diterima' => $status,
                                    'tanggal_verif' => date('Y-m-d H:i:s'),
                                    'keterangan_verif' => trim($data_verif['keterangan_verif'])
                                ]);
                }
            } else {
                $res['code'] == 1;
                $res['message'] == 'Maaf, Anda tidak dapat melakukan verifikasi pada tahap ini'; 
                $res['data'] == null;
            }
        } else {
            $res['code'] == 1;
            $res['message'] == 'Terjadi Kesalahan';
            $res['data'] == null;
        }



        if($res['code'] == 1){
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function inputDokumenPendukungCuti($data){
        // if($this->general_library->getId() == 107){
            $hariKerja = countHariKerjaDateToDate($data['tanggal_mulai'], $data['tanggal_akhir']);
            if($hariKerja){
                $dokumen_pendukung = null;
                $i = 0;
                foreach($hariKerja[3] as $h){
                    $explode = explode("-", $h);
                    $dokumen_pendukung[$i] = [
                        'id_m_user' => $data['id_m_user'],
                        'id_m_jenis_disiplin_kerja' => 17,
                        'tanggal' => $explode[2],
                        'bulan' => $explode[1],
                        'tahun' => $explode[0],
                        'keterangan' => 'Cuti',
                        'random_string' => $data['random_string'],
                        'pengurangan' => 0,
                        'status' => 2,
                        'keterangan_verif' => '',
                        'tanggal_verif' => date('Y-m-d H:i:s'),
                        'id_m_user_verif' => 1,
                        'flag_outside' => 1,
                        'url_outside' => null,
                        'created_by' => 1,
                    ];
                    $i++;
                }
                if($dokumen_pendukung){
                    $this->db->insert_batch('t_dokumen_pendukung', $dokumen_pendukung);
                }
            }
        // }
        // dd($data);
    }

    public function batalVerifikasiPermohonanCuti($id, $kepalapd = 0, $kepalabkpsdm = 0){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $flag_kurang_jatah_cuti = 0;

        $result = $this->db->select('a.*, b.nm_cuti, d.handphone, b.nomor_cuti, d.gelar1, d.nama, d.gelar2, d.nipbaru_ws, e.nm_pangkat,
                        f.nama_jabatan, g.nm_unitkerja, g.id_unitkerja, c.id as id_m_user')
                        ->from('t_pengajuan_cuti a')
                        ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                        ->join('m_user c', 'c.id = a.id_m_user')
                        ->join('db_pegawai.pegawai d', 'd.nipbaru_ws = c.username')
                        ->join('db_pegawai.pangkat e', 'd.pangkat = e.id_pangkat')
                        ->join('db_pegawai.jabatan f', 'd.jabatan = f.id_jabatanpeg')
                        ->join('db_pegawai.unitkerja g', 'd.skpd = g.id_unitkerja')
                        ->where('a.id', $id)
                        ->get()->row_array();
                        
        $message_to_pegawai = "[PERMOHONAN CUTI - ".$result['random_string']."]\n\nSelamat ".greeting().", Yth. ".getNamaPegawaiFull($result)."\nVerifikasi Permohonan Pengajuan ".$result['nm_cuti']." Anda telah dibatalkan oleh ";

        // $result = $this->db->select('*')
        //                 ->from('t_pengajuan_cuti')
        //                 ->where('id', $id)
        //                 ->get()->row_array();

        if($this->general_library->isKepalaBkpsdm() || $kepalabkpsdm == 1){
            if($result['id_m_status_pengajuan_cuti'] == 4 || $result['id_m_status_pengajuan_cuti'] == 5){
                $update['id_m_status_pengajuan_cuti'] = 2;
                $update['id_m_user_verifikasi_kepala_bkpsdm'] = null;
                $update['tanggal_verifikasi_kepala_bkpsdm'] = null;
                $update['keterangan_verifikasi_kepala_bkpsdm'] = "Pembatalan Verifikasi";
                $message_to_pegawai .= "*Kepala BKPSDM*";
                if($result['id_m_status_pengajuan_cuti'] == 5){
                    $flag_kurang_jatah_cuti = 1;
                }
            } else {
                $res['code'] = 1;
                $res['message'] = 'Pembatalan Verifikasi tidak dapat dilakukan pada tahap ini';
            }
        } else if($this->general_library->isKepalaPd() || $kepalapd == 1){
            if($result['id_m_status_pengajuan_cuti'] == 2 || $result['id_m_status_pengajuan_cuti'] == 3){
                $update['id_m_status_pengajuan_cuti'] = 1;
                $update['id_m_user_verifikasi_atasan'] = null;
                $update['tanggal_verifikasi_atasan'] = null;
                $update['keterangan_verifikasi_atasan'] = "Pembatalan Verifikasi";
                $message_to_pegawai .= "*Kepala PD Anda*";
                if($result['id_m_status_pengajuan_cuti'] == 5){
                    $flag_kurang_jatah_cuti = 1;
                }
            } else {
                $res['code'] = 1;
                $res['message'] = 'Pembatalan Verifikasi tidak dapat dilakukan pada tahap ini';
            }
        }

        if($res['code'] == 0){
            if($flag_kurang_jatah_cuti == 1){
                $list_meta_cuti = null;
                $meta_cuti = $this->db->select('*')
                                ->from('t_meta_cuti')
                                ->where('id_t_pengajuan_cuti', $id)
                                ->get()->result_array();

                $list_sisa_cuti = null;
                $sisa_cuti = $this->db->select('*')
                                ->from('t_sisa_cuti')
                                ->where('id_m_user', $result['id_m_user'])
                                ->get()->result_array();

                foreach($sisa_cuti as $sc){
                    $list_sisa_cuti[$sc['tahun']] = $sc;
                }

                foreach($meta_cuti as $mc){
                    $new_sisa_cuti = floatval($list_sisa_cuti[$mc['tahun']]['sisa']) - floatval($mc['jumlah']);
                    $this->db->where('id', $list_sisa_cuti[$mc['tahun']]['id'])
                                ->update('t_sisa_cuti', [
                                    'sisa' => $new_sisa_cuti
                                ]);
                }
            }

            $this->db->where('id', $id)
                    ->update('t_pengajuan_cuti', $update);

            // $this->maxchatlibrary->sendText($result['handphone'], $message_to_pegawai.FOOTER_MESSAGE_CUTI, 0, 0);
            $cronWa = [
                'sendTo' => convertPhoneNumber($result['handphone']),
                'message' => $message_to_pegawai.FOOTER_MESSAGE_CUTI,
                'type' => 'text'
            ];
            $this->general->saveToCronWa($cronWa);
        }

        return $res;
    }

    public function sendZipSkCuti($zipName, $paramName){
        $exists = $this->db->select('*')
                        ->from('m_parameter')
                        ->where('parameter_name', $paramName)
                        ->where('flag_active', 1)
                        ->get()->row_array();
        if($exists){
            if(file_exists($exists['parameter_value'])){
                unlink($exists['parameter_value']);
            }

            $this->db->where('id', $exists['id'])
                    ->update('m_parameter', [
                        'flag_sent' => 0,
                        'parameter_value' => $zipName,
                        'updated_by' => $this->general_library->getId()
                    ]);
        }
    }

    public function dsBulk($params){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        // $params['list_checked'] = [10, 13];
        // dd('asd');
        
        $list_checked_data = null;
        $this->db->trans_begin();

        $batchId = generateRandomString(10, 1, 't_request_ds'); 
        $list_data = $this->db->select('*')
                            ->from('t_request_ds')
                            ->where_in('id', $params['list_checked'])
                            ->where('flag_active', 1)
                            ->get()->result_array();
        if(!$list_data){
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan. Data tidak ditemukan.';
            return $res;
        } else {
            $selected = $list_data[0];
            $selectedId = $list_data[0]['id'];

            $request = json_decode($selected['request'], true);
            $request['signatureProperties']['imageBase64'] = $selected['url_image_ds'];

            $base64File = null;
            $base64File = base64_encode(file_get_contents(base_url().$selected['url_file']));
            $jsonRequest['file'] = null;
            $jsonRequest['file'][] = $base64File;
            // dd($base64File);

            $jsonRequest['signatureProperties'][] = $request['signatureProperties'];
            $jsonRequest['nik'] = $params['nik'];
            $jsonRequest['passphrase'] = $params['passphrase'];
            // dd(json_encode($jsonRequest));

            $oneData = $this->ttelib->signPdfNikPass($jsonRequest);
            $response = json_decode($oneData, true);
            // dd(json_encode($response));


            if($response == null || !isset($response['file'])){ // jika gagal
                $res['code'] = 1;
                $res['message'] = $oneData;
                $res['data'] = null;
            } else { // jika berhasil                    
                $this->db->where('id', $selected['ref_id'])
                        ->update($selected['table_ref'], [
                            $selected['nama_kolom_flag'] => 1
                        ]);

                $this->db->where_in('id', $params['list_checked'])
                        ->update('t_request_ds', [
                            'batchId' => $batchId,
                            'flag_selected' => 1,
                            'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                        ]);

                $this->db->insert('t_file_ds', [
                    'random_string' => $selected['random_string'],
                    'url' => $selected['url_file'],
                    'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                ]);

                if($selected['table_ref'] == 't_usul_ds_detail'){
                    // $this->layanan->proceedNextVerifikatorUsulDs($selected['ref_id'], 0, null);
                    $this->db->insert('t_cron_async', [
                        'url' => 'api/C_Api/proceedNextVerifikatorUsulDs',
                        'ref_id' => $selected['ref_id'],
                        'table_ref' => 't_usul_ds_detail',
                        'param' => json_encode([
                                        'id' => $selected['ref_id'],
                                        'flag_progress' => 0,
                                        'selectedData' => $selected
                                    ]),
                        'created_by' => $this->general_library->getId()
                    ]);
                }

                $cronRequest[$selectedId] = [];

                $this->db->insert('t_cron_request_ds', [
                    'credential' => json_encode([
                        'nik' => $params['nik'],
                        'passphrase' => $params['passphrase'],
                    ]),
                    'batchId' => $batchId,
                    'request' => $selected['request'],
                    'response' => $oneData,
                    'flag_send' => 1,
                    'date_send' => date('Y-m-d H:i:s'),
                    'flag_sent' => 1,
                    'date_sent' => date('Y-m-d H:i:s'),
                    'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0,
                    'id_t_request_ds' => $selectedId
                ]);

                foreach($list_data as $ld){
                    if($ld['id'] != $selectedId){
                        $this->db->insert('t_cron_request_ds', [
                            'credential' => json_encode([
                                'nik' => $params['nik'],
                                'passphrase' => $params['passphrase'],
                            ]),
                            'batchId' => $batchId,
                            'request' => $ld['request'],
                            'flag_send' => 0,
                            'date_send' => null,
                            'flag_sent' => 0,
                            'date_sent' => null,
                            'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0,
                            'id_t_request_ds' => $ld['id']
                        ]);

                        $this->db->insert('t_file_ds', [
                            'random_string' => $ld['random_string'],
                            'url' => $ld['url_file'],
                            'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
                        ]);
                    }
                }

                base64ToFile($response['file'][0], $selected['url_file']); //simpan ke file
                
                if($selected['id_m_jenis_ds'] == 4){ // jika cuti, kirim SK cuti ke pegawai ybs
                    $this->tteCuti($selected['id']);
                }

                base64ToFile($response['file'][0], $selected['url_file']); //simpan ke file

                $res['code'] = 0;
                $res['message'] = "Berhasil";
                $res['data'] = null;
            }
        }    

        if($this->db->trans_status() == FALSE || $res['code'] != 0){
            $this->db->trans_rollback();
            $res['code'] = 4;
            // $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            if($res['code'] == 0){
                $this->db->trans_commit();
            } else {
                $res['code'] = 5;
                $res['message'] = $res['message'] ? $res['message'] : 'Terjadi Kesalahan';
                $res['data'] = null;
            }
        }

        return $res;
    }

    public function tteCuti($id){
        $selected = $this->db->select('*')
                            ->from('t_request_ds')
                            ->where_in('id', $id)
                            ->where('flag_active', 1)
                            ->get()->row_array();

        $pegawai = $this->db->select('a.*, d.nm_cuti, c.tanggal_mulai, d.id_cuti, c.lama_cuti, c.tanggal_mulai, c.tanggal_akhir, b.id as id_m_user')
                            ->from('db_pegawai.pegawai a')
                            ->join('m_user b', 'a.nipbaru_ws = b.username')
                            ->join('t_pengajuan_cuti c', 'b.id = c.id_m_user')
                            ->join('db_pegawai.cuti d', 'c.id_cuti = d.id_cuti')
                            ->where('a.nipbaru_ws', $selected['nip'])
                            ->where('c.id', $selected['ref_id'])
                            ->get()->row_array();

        $caption = "[SK PENGAJUAN ".strtoupper($pegawai["nm_cuti"])."]\n\n"."Selamat ".greeting().", Yth. ".getNamaPegawaiFull($pegawai).",\nBerikut kami lampirkan SK ".$pegawai["nm_cuti"]." Anda. Terima kasih.".FOOTER_MESSAGE_CUTI;
        $cronWa = [
            'sendTo' => convertPhoneNumber($pegawai['handphone']),
            'message' => $caption,
            'filename' => "CUTI_".strtoupper($pegawai["nipbaru_ws"]).'_'.$pegawai['tanggal_mulai'].'.pdf',
            'fileurl' => $selected['url_file'],
            'type' => 'document',
            'jenis_layanan' => 'Cuti'
        ];
        // $this->general->saveToCronWa($cronWa);
        $this->db->insert('t_cron_wa', $cronWa); // insert cron WA untuk krim file

        $explode_url = explode("arsipcuti/", $selected['url_file']);

        $this->db->insert('db_pegawai.pegcuti', [
            'id_pegawai' => $pegawai['id_peg'],
            'jeniscuti' => $pegawai['id_cuti'],
            'lamacuti' => $pegawai['lama_cuti'],
            'tglmulai' => $pegawai['tanggal_mulai'],
            'tglselesai' => $pegawai['tanggal_akhir'],
            'nosttpp' => "",
            'tglsttpp' => date('Y-m-d'),
            'gambarsk' => $explode_url[1],
            'status' => 2
        ]); // input di arsip cuti

        
        $kepala_bkpsdm = $this->db->select('a.*, d.id as id_m_user')
                    ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                    ->join('m_user d', 'a.nipbaru_ws = d.username')
                    ->where('c.kepalaskpd', 1)
                    ->where('a.skpd', ID_UNITKERJA_BKPSDM)
                    ->get()->row_array();

        $dokumen_pendukung = null;
        $hariKerja = countHariKerjaDateToDate($pegawai['tanggal_mulai'], $pegawai['tanggal_akhir']);
        if($hariKerja){
            $i = 0;
            foreach($hariKerja[3] as $h){
                $explode = explode("-", $h);
                $dokumen_pendukung[$i] = [
                    'id_m_user' => $pegawai['id_m_user'],
                    'id_m_jenis_disiplin_kerja' => 17,
                    'tanggal' => $explode[2],
                    'bulan' => $explode[1],
                    'tahun' => $explode[0],
                    'keterangan' => 'Cuti',
                    'pengurangan' => 0,
                    'status' => 2,
                    'keterangan_verif' => '',
                    'tanggal_verif' => date('Y-m-d H:i:s'),
                    'id_m_user_verif' => $kepala_bkpsdm['id_m_user'],
                    'flag_outside' => 1,
                    'url_outside' => $selected['url_file'],
                    'created_by' => $kepala_bkpsdm['id_m_user']
                ];
                $i++;
            }
        }

        if($dokumen_pendukung){
            // input di dokumen pendukung
            $this->db->insert_batch('t_dokumen_pendukung', $dokumen_pendukung);
        }
    }

    public function loadBatchDs(){
        $res = null;

        $data = $this->db->select('id, id_t_pengajuan_cuti, flag_send, flag_sent, date_send, date_sent, random_string')
                        ->from('t_cron_tte_bulk_ds')
                        ->where('flag_active', 1)
                        ->order_by('created_date', 'asc')
                        ->get()->result_array();

        if($data){
            foreach($data as $d){
                $res[$d['random_string']][] = $d;
                $res[$d['random_string']]['random_string'] = $d['random_string'];
                
                //hitung total
                if(isset($res[$d['random_string']]['total'])){
                    $res[$d['random_string']]['total']++;
                } else {
                    $res[$d['random_string']]['total'] = 1;
                }

                //hitung berapa yang selesai
                if($d['flag_sent'] == 1){
                    if(isset($res[$d['random_string']]['done'])){
                        $res[$d['random_string']]['done']++;
                    } else {
                        $res[$d['random_string']]['done'] = 1;
                    }
                } else {
                    if(!isset($res[$d['random_string']]['done'])){
                        $res[$d['random_string']]['done'] = 0;
                    }
                }
            }
        }

        return $res;
    }

    public function cronDsBulkTte(){
        $data = $this->db->select('a.*, b.url_sk')
                        ->from('t_cron_tte_bulk_ds a')
                        ->join('t_pengajuan_cuti b', 'a.id_t_pengajuan_cuti = b.id')
                        ->where('a.flag_active', 1)
                        ->where('a.flag_sent', 0)
                        // ->where('a.flag_send', 0)
                        // ->where('b.url_sk IS NULL')
                        ->limit(5)
                        ->get()->result_array();
                        // dd($data);
        if($data){
            foreach($data as $d){
                if($d['url_sk'] != null){
                    $this->db->where('id', $d['id'])
                            ->update('t_cron_tte_bulk_ds', [
                                'flag_sent' => 1,
                                'date_sent' => date('Y-m-d H:i:s'),
                                'flag_send' => 1,
                                'date_send' => date('Y-m-d H:i:s')
                            ]);
                } else {
                    $credential = json_decode($d['credential'], true);
                    $data_input['nik'] = $credential['nik'];
                    $data_input['passphrase'] = $credential['passphrase'];
                    
                    $send = $this->dsCuti($d['id_t_pengajuan_cuti'], 1, $data_input);
                    $this->db->where('id', $d['id'])
                            ->update('t_cron_tte_bulk_ds',
                            [
                                // 'request' => $send? $send['data']['request'] : null, 
                                'response' => json_encode($send),
                                'flag_send' => 1,
                                'date_send' => date('Y-m-d H:i:s') 
                            ]);
                }
            }
        }
    }

    public function dsCuti($id, $flag_from_bulk = 0, $data_input = null){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        $input_post = $this->input->post();
        if($flag_from_bulk == 1){
            $input_post = $data_input;
        }

        $request = null;

        $this->db->trans_begin();

            $data = $this->db->select('a.*, b.nm_cuti, b.nomor_cuti, d.gelar1, d.nama, d.gelar2, d.nipbaru_ws, e.nm_pangkat, f.nama_jabatan, g.nm_unitkerja,
                g.id_unitkerja, b.id_cuti, c.id as id_m_user, d.id_peg, d.handphone, d.nipbaru_ws')
                ->from('t_pengajuan_cuti a')
                ->join('db_pegawai.cuti b', 'a.id_cuti = b.id_cuti')
                ->join('m_user c', 'c.id = a.id_m_user')
                ->join('db_pegawai.pegawai d', 'd.nipbaru_ws = c.username')
                ->join('db_pegawai.pangkat e', 'd.pangkat = e.id_pangkat')
                ->join('db_pegawai.jabatan f', 'd.jabatan = f.id_jabatanpeg', 'left')
                ->join('db_pegawai.unitkerja g', 'd.skpd = g.id_unitkerja')
                ->where('a.id', $id)
                ->get()->row_array();

            $explode = explode("-", $data['created_date']);
            $tahun = $explode[0];
            $counter = 1;
            $master = $this->db->select('*')
                            ->from('m_jenis_layanan')
                            ->where('integrated_id', $data['id_cuti'])
                            ->get()->row_array();

            $last_data = $this->db->select('*')
                            ->from('t_nomor_surat')
                            ->where('YEAR(tanggal_surat)', $tahun)
                            ->order_by('created_date', 'desc')
                            ->limit(1)
                            ->get()->row_array();
            if($last_data){
                $counter = floatval($last_data['counter'])+1;
            }
            $counter = $counter.'.'.$master['id'];

            // $nomor_surat = $master['nomor_surat']."/BKPSDM/SK/".$counter."/".$tahun;

            $res['data'] = $data;
            $res['data']['ds'] = 1;
            // $res['data']['nomor_surat'] = $nomor_surat;

            $filename = 'CUTI_'.$res['data']['nipbaru_ws'].'_'.date("Y", strtotime($res['data']['created_date']))."_".date("m", strtotime($res['data']['created_date'])).'_'.date("d", strtotime($res['data']['created_date'])).'_signed.pdf';
            $path_file = 'arsipcuti/'.$filename;

            // $encUrl = simpleEncrypt($path_file);
            $randomString = generateRandomString(30, 1, 't_file_ds'); 
            $contentQr = trim(base_url('verifPdf/'.str_replace( array( '\'', '"', ',' , ';', '<', '>' ), ' ', $randomString)));
            // dd($contentQr);
    		$res['qr'] = generateQr($contentQr);

            // dd($path_file);
            $mpdf = new \Mpdf\Mpdf([
                'format' => 'Legal-P',
                // 'debug' => true
            ]);
            $html = $this->load->view('kepegawaian/V_SKPermohonanCuti', $res, true);
            $mpdf->WriteHTML($html);
            $mpdf->showImageErrors = true;
            $mpdf->Output($path_file, 'F');

            $fileBase64 = convertToBase64(($path_file));
            $signatureProperties = array();
            $signatureProperties = [
                'tampilan' => 'INVISIBLE',
                'reason' => REASON_TTE
            ];

            $request_tte = [
                'id_ref' => [$data['id']],
                'table_ref' => 't_pengajuan_cuti',
                'nik' => $input_post['nik'],
                'passphrase' => $input_post['passphrase'],
                'signatureProperties' => [$signatureProperties],
                'file' => [
                    $fileBase64
                ]
            ];

            $request_sign = json_decode($this->ttelib->signPdfNikPass($request_tte), true);

            $request = json_encode($request_tte);
            $response = json_encode($request_sign);

            if(isset($request_sign['file'])){
                unlink($path_file);
                base64ToFile($request_sign['file'][0], $path_file);
                if(!file_exists($path_file)){
                    $res['code'] = 1;
                    $res['message'] = "Terjadi Kesalahan saat menyimpan PDF.";
                    $res['data'] = null;
                    $this->db->trans_rollback();
                    return $res;
                } else {
                    if($flag_from_bulk == 1){
                        $this->db->where('id_t_pengajuan_cuti', $data['id'])
                                ->update('t_cron_tte_bulk_ds', [
                                    'flag_sent' => 1,
                                    'date_sent' => date('Y-m-d H:i:s')
                                ]);
                    }
                }
                // readfile($path_file);
                // dd($request_sign['file'][0]);
            } else {
                $error_message = isset($request_sign['error']) ? $request_sign['error'] : $request_sign;
                $res['code'] = 1;
                $res['message'] = "Terjadi Kesalahan saat Sign Pdf, error: ".$error_message;
                $res['data'] = null;
                $this->db->trans_rollback();
                return $res;
            }
            // dd(json_decode($request_sign));

            $path_file = $path_file;
            $caption = "*[SK PENGAJUAN ".strtoupper($data["nm_cuti"])."]*\n\n"."Selamat ".greeting().", Yth. ".getNamaPegawaiFull($data).",\nBerikut kami lampirkan SK ".$data["nm_cuti"]." Anda. Terima kasih.".FOOTER_MESSAGE_CUTI;
            // $this->maxchatlibrary->sendDocument(convertPhoneNumber($data['handphone']), @$path_file, $filename, $caption);
            $cronWa = [
                'sendTo' => convertPhoneNumber($data['handphone']),
                'message' => $caption,
                'filename' => $filename,
                'fileurl' => $path_file,
                'type' => 'document',
                'jenis_layanan' => 'Cuti'
            ];
            // $this->general->saveToCronWa($cronWa);
            $this->db->insert('t_cron_wa', $cronWa);

            $this->db->insert('t_file_ds', [
                'url' => $path_file,
                'random_string' => $randomString,
                'created_by' => $this->general_library->getId() ? $this->general_library->getId() : 0
            ]);

            $this->db->where('id', $id)
                    ->update('t_pengajuan_cuti', [
                                'url_sk' => $path_file
                    ]);

            
            $kepala_bkpsdm = $this->db->select('a.*, d.id as id_m_user')
                                    ->from('db_pegawai.pegawai a')
                                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                                    ->join('m_user d', 'a.nipbaru_ws = d.username')
                                    ->where('c.kepalaskpd', 1)
                                    ->where('a.skpd', ID_UNITKERJA_BKPSDM)
                                    ->get()->row_array();

            //simpan di dokumen pendukung agar tersinkron dengan rekap absen
            $dokumen_pendukung = null;
            $hariKerja = countHariKerjaDateToDate($data['tanggal_mulai'], $data['tanggal_akhir']);
            if($hariKerja){
                $i = 0;
                foreach($hariKerja[3] as $h){
                    $explode = explode("-", $h);
                    $dokumen_pendukung[$i] = [
                        'id_m_user' => $data['id_m_user'],
                        'id_m_jenis_disiplin_kerja' => 17,
                        'tanggal' => $explode[2],
                        'bulan' => $explode[1],
                        'tahun' => $explode[0],
                        'keterangan' => 'Cuti',
                        'pengurangan' => 0,
                        'status' => 2,
                        'keterangan_verif' => '',
                        'tanggal_verif' => date('Y-m-d H:i:s'),
                        'id_m_user_verif' => $kepala_bkpsdm['id_m_user'],
                        'flag_outside' => 1,
                        'url_outside' => $path_file,
                        'created_by' => $kepala_bkpsdm['id_m_user']
                    ];
                    $i++;
                }
            }

            if($dokumen_pendukung){
                $this->db->insert_batch('t_dokumen_pendukung', $dokumen_pendukung);
            }

            $this->db->insert('t_nomor_surat', [
                'perihal' => 'SURAT IZIN '.strtoupper($data['nm_cuti']).' PEGAWAI a.n. '.getNamaPegawaiFull($data),
                'counter' => $counter,
                'nomor_surat' => $nomor_surat,
                'created_by' => $kepala_bkpsdm['id_m_user'],
                'tanggal_surat' => $data['created_date'],
                'id_m_jenis_layanan' => $master['id']
            ]);

            $this->db->insert('db_pegawai.pegcuti', [
                'id_pegawai' => $data['id_peg'],
                'jeniscuti' => $data['id_cuti'],
                'lamacuti' => $data['lama_cuti'],
                'tglmulai' => $data['tanggal_mulai'],
                'tglselesai' => $data['tanggal_akhir'],
                'nosttpp' => $nomor_surat,
                'tglsttpp' => date('Y-m-d'),
                'gambarsk' => $filename,
                'status' => 2
            ]);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            if($res['code'] == 0){
                $this->db->trans_commit();
            } else {
                $res['code'] = 1;
                $res['message'] = 'Terjadi Kesalahan';
                $res['data'] = null;
            }
        }

        if($flag_from_bulk == 1){
            $res['data']['request'] = $request;
            $res['data']['response'] = $response;
        }

        return $res;
    }

    public function loadDataDsPengajuanCuti(){
        return $this->db->select('a.*, c.gelar1, c.gelar2, c.nama, c.nipbaru_ws, a.created_date as tanggal_pengajuan, c.nipbaru_ws as nip, d.nm_unitkerja, 
                    d.keterangan as jenis_ds')
                    ->from('t_pengajuan_cuti a')
                    ->join('m_user b', 'a.id_m_user = b.id')
                    ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                    ->join('db_pegawai.unitkerja d', 'd.id_unitkerja = c.skpd')
                    ->join('t_progress_cuti e', 'a.id_t_progress_cuti = e.id')
                    ->join('m_user f', 'e.id_m_user_verifikasi = f.id')
                    ->join('db_pegawai.pegawai g', 'f.username = g.nipbaru_ws')
                    ->join('m_jenis_ds d', 'd.id = 4')
                    ->where('g.jabatan', ID_JABATAN_KABAN_BKPSDM)
                    ->where('a.url_sk', null)
                    ->where('a.flag_active', 1)
                    ->where('a.batchId IS NULL')
                    ->order_by('a.created_date', 'asc')
                    ->get()->result_array();
    }

    public function loadDataForDs($data){
        $result = null;
        // if($data['jenis_layanan'] == 4){
        //     $result = $this->loadDataDsPengajuanCuti();
        // } else {
            $this->db->select('a.*, a.created_date as tanggal_pengajuan, b.gelar1, b.gelar2, b.nipbaru_ws, b.nama, c.nm_unitkerja, a.nama_jenis_ds as jenis_ds,
                            a.id_m_jenis_layanan, d.nama_layanan, e.flag_done as flag_done_usul_ds_detail')
                            ->from('t_request_ds a')
                            ->join('db_pegawai.pegawai b', 'a.nip = b.nipbaru_ws')
                            ->join('db_pegawai.unitkerja c', 'b.skpd = c.id_unitkerja')
                            ->join('m_jenis_layanan d', 'a.id_m_jenis_layanan = d.id', 'left')
                            ->join('t_usul_ds_detail e', 'a.ref_id = e.id AND a.table_ref = "t_usul_ds_detail"', 'left')
                            ->where('a.flag_selected', 0)
                            ->where('a.flag_active', 1)
                            // ->where('(a.id_t_nomor_surat != 0 OR id_m_jenis_layanan = 104 OR id_m_jenis_layanan = 5 OR table_ref = "t_usul_detail")')
                            ->group_by('a.id')
                            // ->where('id_m_jenis_ds', $data['jenis_layanan'])
                            ->order_by('a.created_date', 'asc');
                            // ->get()->result_array();
            if($data['jenis_layanan'] != 0){
                $this->db->where('id_m_jenis_layanan', $data['jenis_layanan']);
            } else {
                // $this->db->where('id_m_jenis_ds !=', 4);
            }
            $rs = $this->db->get()->result_array();
        // }

        if($rs){
            foreach($rs as $r){
                if($r['id_t_nomor_surat'] != 0 || $r['id_t_nomor_surat']){
                    $result[] = $r;
                } else if($r['id_m_jenis_layanan'] == 104 || $r['id_m_jenis_layanan'] == 5){
                    $result[] = $r;
                } else if($r['table_ref'] == 't_usul_ds_detail'){
                    if($r['flag_done_usul_ds_detail'] != 1){
                        $result[] = $r;
                    }
                }
            }
        }

        return $result;
    }

    public function saveNomorSurat(){
        $data = $this->input->post();
        $explode = explode("-", $data['tanggal_surat']);
        $tahun = $explode[0];
        $counter = 1;
        $master = $this->db->select('*')
                        ->from('m_jenis_layanan')
                        ->where('id', $data['id_m_jenis_layanan'])
                        ->get()->row_array();

        // $last_data = $this->db->select('*')
        //                     ->from('t_nomor_surat')
        //                     ->where('YEAR(tanggal_surat)', $tahun)
        //                     ->order_by('created_date', 'desc')
        //                     ->limit(1)
        //                     ->get()->row_array();
        // if($last_data){
        //     $counter = floatval($last_data['counter'])+1;
        // }
        // $counter = $counter.".".$master['id'];
        $counter = qounterNomorSurat($tahun);

        $data['counter'] = $counter;
        $data['nomor_surat'] = $master['nomor_surat']."/BKPSDM/SK/".$counter."/".$tahun;
        $data['created_by'] = $this->general_library->getId();

        $this->db->insert('t_nomor_surat', $data);
    }

    public function getLastFormatNomorSurat(){

    }

    public function deleteNomorSuratManualSkCuti($id){
        $res['code'] = 0;
        $res['message'] = '';

        $this->db->trans_begin();

        $request_ds = $this->db->select('a.*')
                        ->from('t_request_ds a')
                        ->join('m_jenis_layanan b', 'a.id_m_jenis_layanan = b.id')
                        ->where('a.id', $id)
                        ->where('a.flag_active', 1)
                        ->get()->row_array();

        //buat file baru dengan nomor surat manual
        $meta_data = json_decode($request_ds['meta_data'], true);
        $meta_data['data']['nomor_surat'] = null;
        unset($meta_data['data']['nomor_surat']);

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'Legal-P',
            // 'debug' => true
        ]);

        $html = $this->load->view($request_ds['meta_view'], $meta_data, true);
        $mpdf->WriteHTML($html);
        $mpdf->showImageErrors = true;
        $mpdf->Output($request_ds['url_file'], 'F');

        $this->db->where('id', $id)
                ->update('t_request_ds', [
                    'id_t_nomor_surat' => null,
                    'updated_by' => $this->general_library->getId()
                ]);

        $this->db->where('id', $request_ds['id_t_nomor_surat'])
                ->update('t_nomor_surat', [
                    'flag_active' => 0,
                    'updated_by' => $this->general_library->getId()
                ]);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function deleteNomorSuratManual($id, $tableName = "t_checklist_pensiun"){
        $res['code'] = 0;
        $res['message'] = '';

        $this->db->trans_begin();

        $usulDs = $this->db->select('a.*, c.meta_data, d.url')
                        ->from('t_usul_ds a')
                        ->join('m_jenis_layanan b', 'a.id_m_jenis_layanan = b.id')
                        ->join($tableName.' c', 'a.ref_id = c.id AND a.table_ref = "'.$tableName.'" AND a.flag_active = 1')
                        ->join('t_usul_ds_detail d', 'a.id = d.id_t_usul_ds')
                        ->where('a.id', $id)
                        ->where('a.flag_active', 1)
                        ->get()->row_array();

        //buat file baru dengan nomor surat manual
        $meta_data = json_decode($usulDs['meta_data'], true);
        $meta_data['data']['nomor_surat'] = null;
        unset($meta_data['data']['nomor_surat']);

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'Legal-P',
            // 'debug' => true
        ]);

        $html = $this->load->view($usulDs['meta_view'], $meta_data, true);
        $mpdf->WriteHTML($html);
        $mpdf->showImageErrors = true;
        $mpdf->Output($usulDs['url'], 'F');

        copy($usulDs['url'], $usulDs['url_ds']);

        $this->db->where('id', $id)
                ->update('t_usul_ds', [
                    'id_t_nomor_surat' => null,
                    'updated_by' => $this->general_library->getId()
                ]);

        $this->db->where('id', $usulDs['id_t_nomor_surat'])
                ->update('t_nomor_surat', [
                    'flag_active' => 0,
                    'updated_by' => $this->general_library->getId()
                ]);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function saveNomorSuratManual($id, $tableName = "t_checklist_pensiun", $flagGenerateNomorSurat = 0){
        $res['code'] = 0;
        $res['message'] = '';

        $this->db->trans_begin();

        $data = $this->input->post();
        $explode_data = explode("/", $data['nomor_surat']);
        $tahun = $explode_data[count($explode_data)-1];

        $dataNomorSurat = null;
        $exists = null;

        $usulDs = $this->db->select('a.*, b.url as url_file, c.meta_data, a.id_m_jenis_layanan')
                        ->from('t_usul_ds a')
                        ->join('t_usul_ds_detail b', 'a.id = b.id_t_usul_ds')
                        ->join($tableName.' c', 'a.ref_id = c.id AND a.table_ref = "'.$tableName.'" AND a.flag_active = 1')
                        // ->join('m_jenis_layanan b', 'a.id_m_jenis_layanan = b.id')
                        ->where('a.id', $id)
                        ->where('a.flag_active', 1)
                        ->get()->row_array();

        if($flagGenerateNomorSurat == 1){
            $exists = null;
        } else {
            $exists = $this->db->select('*')
                        ->from('t_nomor_surat')
                        ->where('(counter = "'.$data['counter_nomor_surat'].'" OR nomor_surat = "'.$data['nomor_surat'].'")')
                        ->where('flag_active', 1)
                        ->where('YEAR(tanggal_surat)', $tahun)
                        ->get()->row_array();
        }

        if($exists){
            if($exists['id'] == $usulDs['id_t_nomor_surat']){
                $res['code'] = 1;
                $res['message'] = 'Nomor Surat tidak berubah';
            } else {
                $res['code'] = 1;
                $res['message'] = 'Nomor Surat atau Counter Nomor Surat telah digunakan';
            }
        } else if(!$usulDs){
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
        } else {
            //get generated nomor surat
            $dataNomorSurat = getNomorSuratSiladen([
                'jenis_layanan' => $usulDs['id_m_jenis_layanan'],
                'tahun' => $tahun,
                'perihal' => $usulDs['keterangan']
            ], 0);

            if($dataNomorSurat['code'] != 0){
                $res['code'] = $dataNomorSurat['code'];
                $res['message'] = $dataNomorSurat['message'];
                $this->db->trans_rollback();
                return $res;
            }
            
            //insert nomor surat
            $data_input['counter'] = $dataNomorSurat['data']['counter'];
            $data_input['nomor_surat'] = $dataNomorSurat['data']['nomor_surat'];
            $data_input['id_m_jenis_layanan'] = $usulDs['id_m_jenis_layanan'];
            $data_input['perihal'] = $usulDs['keterangan'];
            $data_input['tanggal_surat'] = formatDateOnlyForEdit($usulDs['created_date']);
            $data_input['created_by'] = $this->general_library->getId();

            $this->db->insert('t_nomor_surat', $data_input);
            $last_insert = $this->db->insert_id();

            //buat file baru dengan nomor surat manual
            $meta_data = json_decode($usulDs['meta_data'], true);
            $meta_data['data']['nomor_surat'] = $data_input['nomor_surat'];

            $mpdf = new \Mpdf\Mpdf([
                'format' => 'Legal-P',
                // 'debug' => true
            ]);

            // jika ada file dengan nama sama, hapus terlebih dahulu agar tertimpa file yang lama
            if(file_exists($usulDs['url_file'])){
                unlink($usulDs['url_file']);
            }

            $explUrlFile = explode("/", $usulDs['url_file']);

            if(!file_exists('arsipusulds/'.$explUrlFile[1])){
                mkdir('arsipusulds/'.$explUrlFile[1], 0777);
            }

            if(!file_exists('arsipusulds/'.$explUrlFile[1].'/'.$explUrlFile[2])){
                mkdir('arsipusulds/'.$explUrlFile[1].'/'.$explUrlFile[2], 0777);
            }

            $html = $this->load->view($usulDs['meta_view'], $meta_data, true);
            $mpdf->WriteHTML($html);
            $mpdf->showImageErrors = true;
            $mpdf->Output($usulDs['url_file'], 'F');

            copy($usulDs['url_file'], $usulDs['url_ds']);


            $this->db->where('id', $id)
                    ->update('t_usul_ds', [
                        'id_t_nomor_surat' => $last_insert,
                        'updated_by' => $this->general_library->getId()
                    ]);
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function saveNomorSuratManualSkCuti($id){
        $res['code'] = 0;
        $res['message'] = '';

        $this->db->trans_begin();

        $data = $this->input->post();
        $explode_data = explode("/", $data['nomor_surat']);
        $tahun = $explode_data[count($explode_data)-1];

        $exists = $this->db->select('*')
                        ->from('t_nomor_surat')
                        ->where('(counter = "'.$data['counter_nomor_surat'].'" OR nomor_surat = "'.$data['nomor_surat'].'")')
                        ->where('flag_active', 1)
                        ->where('YEAR(tanggal_surat)', $tahun)
                        ->get()->row_array();

        $usulDs = $this->db->select('a.*, b.url as url_file, c.meta_data')
                        ->from('t_usul_ds a')
                        ->join('t_usul_ds_detail b', 'a.id = b.id_t_usul_ds')
                        ->join('t_pengajuan_cuti c', 'a.ref_id = c.id AND a.table_ref = "t_pengajuan_cuti" AND a.flag_active = 1')
                        // ->join('m_jenis_layanan b', 'a.id_m_jenis_layanan = b.id')
                        ->where('a.id', $id)
                        ->where('a.flag_active', 1)
                        ->get()->row_array();
        
        if($exists){
            if($exists['id'] == $usulDs['id_t_nomor_surat']){
                $res['code'] = 1;
                $res['message'] = 'Nomor Surat tidak berubah';
            } else {
                $res['code'] = 1;
                $res['message'] = 'Nomor Surat atau Counter Nomor Surat telah digunakan';
            }
        } else {
            //insert nomor surat manual
            $data_input['counter'] = $data['counter_nomor_surat'];
            $data_input['nomor_surat'] = $data['nomor_surat'];
            $data_input['id_m_jenis_layanan'] = $usulDs['id_m_jenis_layanan'];
            $data_input['perihal'] = $usulDs['keterangan'];
            $data_input['tanggal_surat'] = formatDateOnlyForEdit($usulDs['created_date']);
            $data_input['created_by'] = $this->general_library->getId();

            $this->db->insert('t_nomor_surat', $data_input);
            $last_insert = $this->db->insert_id();

            //buat file baru dengan nomor surat manual
            $meta_data = json_decode($usulDs['meta_data'], true);
            $meta_data['data']['nomor_surat'] = $data_input['nomor_surat'];

            $mpdf = new \Mpdf\Mpdf([
                'format' => 'Legal-P',
                // 'debug' => true
            ]);

            // jika ada file dengan nama sama, hapus terlebih dahulu agar tertimpa file yang lama
            if(file_exists($usulDs['url_file'])){
                unlink($usulDs['url_file']);
            }

            $html = $this->load->view($usulDs['meta_view'], $meta_data, true);
            $mpdf->WriteHTML($html);
            $mpdf->showImageErrors = true;
            $mpdf->Output($usulDs['url_file'], 'F');

            copy($usulDs['url_file'], $usulDs['url_ds']);


            $this->db->where('id', $id)
                    ->update('t_usul_ds', [
                        'id_t_nomor_surat' => $last_insert,
                        'updated_by' => $this->general_library->getId()
                    ]);
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function saveNomorSuratManualSkCutiBu($id){
        $res['code'] = 0;
        $res['message'] = '';

        $this->db->trans_begin();

        $data = $this->input->post();
        $explode_data = explode("/", $data['nomor_surat']);
        $tahun = $explode_data[count($explode_data)-1];

        $exists = $this->db->select('*')
                        ->from('t_nomor_surat')
                        ->where('(counter = "'.$data['counter_nomor_surat'].'" OR nomor_surat = "'.$data['nomor_surat'].'")')
                        ->where('flag_active', 1)
                        ->where('YEAR(tanggal_surat)', $tahun)
                        ->get()->row_array();

        $request_ds = $this->db->select('a.*')
                        ->from('t_request_ds a')
                        // ->join('m_jenis_layanan b', 'a.id_m_jenis_layanan = b.id')
                        ->where('a.id', $id)
                        ->where('a.flag_active', 1)
                        ->get()->row_array();
        
        if($exists){
            if($exists['id'] == $request_ds['id_t_nomor_surat']){
                $res['code'] = 1;
                $res['message'] = 'Nomor Surat tidak berubah';
            } else {
                $res['code'] = 1;
                $res['message'] = 'Nomor Surat atau Counter Nomor Surat telah digunakan';
            }
        } else {
            //insert nomor surat manual
            $data_input['counter'] = $data['counter_nomor_surat'];
            $data_input['nomor_surat'] = $data['nomor_surat'];
            $data_input['id_m_jenis_layanan'] = $request_ds['id_m_jenis_layanan'];
            $data_input['perihal'] = $request_ds['perihal'];
            $data_input['tanggal_surat'] = formatDateOnlyForEdit($request_ds['created_date']);
            $data_input['created_by'] = $this->general_library->getId();

            $this->db->insert('t_nomor_surat', $data_input);
            $last_insert = $this->db->insert_id();

            //buat file baru dengan nomor surat manual
            $meta_data = json_decode($request_ds['meta_data'], true);
            $meta_data['data']['nomor_surat'] = $data_input['nomor_surat'];

            $mpdf = new \Mpdf\Mpdf([
                'format' => 'Legal-P',
                // 'debug' => true
            ]);

            // jika ada file dengan nama sama, hapus terlebih dahulu agar tertimpa file yang lama
            if(file_exists($request_ds['url_file'])){
                unlink($request_ds['url_file']);
            }

            $html = $this->load->view($request_ds['meta_view'], $meta_data, true);
            $mpdf->WriteHTML($html);
            $mpdf->showImageErrors = true;
            $mpdf->Output($request_ds['url_file'], 'F');

            $this->db->where('id', $id)
                    ->update('t_request_ds', [
                        'id_t_nomor_surat' => $last_insert,
                        'updated_by' => $this->general_library->getId()
                    ]);
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function loadNomorSurat(){
        return $this->db->select('a.*, c.gelar1, c.nama, c.gelar2')
                        ->from('t_nomor_surat a')
                        ->join('m_user b', 'a.created_by = b.id')
                        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                        ->where('a.flag_active', 1)
                        ->order_by('a.tanggal_surat', 'desc')
                        ->order_by('a.created_date', 'desc')
                        ->get()->result_array();
    }

    public function loadListFileInputManualNomorSurat(){
        return $this->db->select('a.*, b.nomor_surat, c.id as id_t_cron_request_ds')
                    ->from('t_request_ds a')
                    ->join('t_nomor_surat b', 'a.id_t_nomor_surat = b.id', 'left')
                    ->join('t_cron_request_ds c', 'a.id = c.id_t_request_ds', 'left')
                    ->where('a.flag_active', 1)
                    ->order_by('a.created_date', 'desc')
                    ->group_by('a.id')
                    ->get()->result_array();
    }

    public function loadListFileInputManualNomorSuratById($id){
        return $this->db->select('a.*, b.nomor_surat, c.id as id_t_cron_request_ds, b.counter')
                    ->from('t_request_ds a')
                    ->join('t_nomor_surat b', 'a.id_t_nomor_surat = b.id', 'left')
                    ->join('t_cron_request_ds c', 'a.id = c.id_t_request_ds', 'left')
                    ->where('a.flag_active', 1)
                    ->where('a.id', $id)
                    ->get()->row_array();
    }

    public function loadDetailCutiForPenomoranSkCuti($id){
        return $this->db->select('a.*, b.nomor_surat, b.counter, d.flag_ds_cuti, d.flag_ds_manual, d.id as id_t_pengajuan_cuti,
                    d.flag_ds_cuti, d.flag_ds_manual, d.url_sk, d.url_sk_manual, a.id as id_t_usul_ds, e.url_done, b.created_date as tanggal_input_nomor_surat,
                    f.nama as inputer_nomor_surat')
                    ->from('t_usul_ds a')
                    ->join('t_nomor_surat b', 'a.id_t_nomor_surat = b.id', 'left')
                    // ->join('t_cron_request_ds c', 'a.id = c.id_t_request_ds', 'left')
                    ->join('t_pengajuan_cuti d', 'a.ref_id = d.id AND a.table_ref = "t_pengajuan_cuti" AND a.flag_active = 1')
                    ->join('t_usul_ds_detail e', 'a.id = e.id_t_usul_ds')
                    ->join('m_user f', 'b.created_by = f.id', 'left')
                    ->where('a.flag_active', 1)
                    ->where('a.ref_id', $id)
                    // ->where('a.table_ref', 't_pengajuan_cuti')
                    ->get()->row_array();
    }

    public function deleteFileDsManual($id){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
       
        $this->db->trans_begin();

        // $data = $this->db->select('a.*, c.gelar1, c.nama, c.gelar2, c.nipbaru_ws, c.id_peg, c.handphone, d.nm_cuti, e.id_t_nomor_surat, f.nomor_surat')
        //                     ->from('t_pengajuan_cuti a')
        //                     ->join('m_user b', 'a.id_m_user = b.id')
        //                     ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
        //                     ->join('db_pegawai.cuti d', 'a.id_cuti = d.id_cuti')
        //                     ->join('t_request_ds e', 'a.id = e.ref_id AND table_ref = "t_pengajuan_cuti"')
        //                     ->join('t_nomor_surat f', 'e.id_t_nomor_surat = f.id')
        //                     ->where('a.id', $id)
        //                     ->where('a.flag_active', 1)
        //                     ->get()->row_array();

        $data = $this->db->select('a.*, b.nomor_surat, b.counter, d.*, c.url, c.url_done, c.flag_done as flag_done_detail, c.flag_status,
                            c.id as id_t_usul_ds_detail, d.id as id_t_pengajuan_cuti, f.nipbaru_ws, g.id as id_t_request_ds, f.id_peg, h.nm_cuti,
                            g.flag_selected, a.id as id_t_usul_ds')
                            ->from('t_usul_ds a')
                            ->join('t_nomor_surat b', 'a.id_t_nomor_surat = b.id', 'left')
                            ->join('t_usul_ds_detail c', 'a.id = c.id_t_usul_ds')
                            ->join('t_pengajuan_cuti d', 'a.ref_id = d.id AND a.table_ref = "t_pengajuan_cuti"')
                            ->join('m_user e', 'd.created_by = e.id')
                            ->join('db_pegawai.pegawai f', 'e.username = f.nipbaru_ws')
                            ->join('t_request_ds g', 'c.id = g.ref_id AND g.table_ref = "t_usul_ds_detail" AND g.flag_active = 1', 'left')
                            ->join('db_pegawai.cuti h', 'd.id_cuti = h.id_cuti')
                            ->where('a.flag_active', 1)
                            ->where('a.id', $id)
                            ->get()->row_array();

        if($data){
            $this->db->where('random_string', $data['random_string'])
                    ->update('t_dokumen_pendukung', [
                        'flag_active' => 0,
                        'updated_by' => $this->general_library->getId()
                    ]);

            $this->db->where('id', $data['id_t_pengajuan_cuti'])
                    ->update('t_pengajuan_cuti', [
                        'url_sk_manual' => null,
                        'flag_ds_cuti' => 0,
                        'flag_ds_manual' => 0,
                        'updated_by' => $this->general_library->getId()
                    ]);

            $this->db->where('nosttpp', $data['nomor_surat'])
                    ->update('db_pegawai.pegcuti', [
                        'flag_active' => 0,
                        'updated_by' => $this->general_library->getId()
                    ]);

            // $this->db->where('id', $data['id_t_progress_cuti'])
            //         ->update('t_progress_cuti', [
            //                 'flag_diterima' => 0,
            //                 'flag_verif' => 0,
            //                 'tanggal_verif' => null,
            //                 'updated_by' => $this->general_library->getId()
            //         ]);

            $this->db->where('id', $data['id_t_usul_ds'])
                    ->update('t_usul_ds', [
                        'flag_done' => 0,
                        'keterangan' => "",
                        'updated_by' => $this->general_library->getId(),
                    ]);

            if($data['id_t_request_ds'] && $data['flag_selected'] == 1){
                $this->db->where('id', $data['id_t_request_ds'])
                        ->update('t_request_ds', [
                            'flag_selected' => 0
                        ]);
            }

            $this->db->where('id', $data['id_t_usul_ds_detail'])
                    ->update('t_usul_ds_detail', [
                        'updated_by' => $this->general_library->getId(),
                        'flag_done' => 0,
                        'flag_status' => 0,
                        'url_done' => null,
                        'keterangan' => ""
                    ]);
                    
            if($data['id_last_active_progress']){
                $this->db->where('id', $data['id_last_active_progress'])
                        ->update('t_usul_ds_detail_progress', [
                            'flag_ds_now' => 0,
                            'flag_selected' => 0,
                        ]);
            }

        } else {
            $rs['code'] = 1;
            // $rs['message'] = 'File yang diupload tidak ditemukan';
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

    public function saveUploadFileDsPenomoranSkCuti($id){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
       
        $this->db->trans_begin();

        // $data = $this->db->select('a.*, c.gelar1, c.nama, c.gelar2, c.nipbaru_ws, c.id_peg, c.handphone, d.nm_cuti, e.id_t_nomor_surat,
        //                     f.nomor_surat, e.id as id_t_request_ds')
        //                     ->from('t_pengajuan_cuti a')
        //                     ->join('m_user b', 'a.id_m_user = b.id')
        //                     ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
        //                     ->join('db_pegawai.cuti d', 'a.id_cuti = d.id_cuti')
        //                     ->join('t_request_ds e', 'a.id = e.ref_id AND table_ref = "t_pengajuan_cuti" AND e.flag_active = 1')
        //                     ->join('t_nomor_surat f', 'e.id_t_nomor_surat = f.id', 'left')
        //                     ->where('a.id', $id)
        //                     ->where('a.flag_active', 1)
        //                     ->get()->row_array();

        $data = $this->db->select('a.*, b.nomor_surat, b.counter, d.*, c.url, c.url_done, c.flag_done as flag_done_detail, c.flag_status,
                            c.id as id_t_usul_ds_detail, d.id as id_t_pengajuan_cuti, f.nipbaru_ws, g.id as id_t_request_ds, f.id_peg, h.nm_cuti,
                            g.flag_selected, a.id as id_t_usul_ds, f.gelar1, f.nama, f.gelar2, f.handphone, e.user_id_telegram')
                            ->from('t_usul_ds a')
                            ->join('t_nomor_surat b', 'a.id_t_nomor_surat = b.id', 'left')
                            ->join('t_usul_ds_detail c', 'a.id = c.id_t_usul_ds')
                            ->join('t_pengajuan_cuti d', 'a.ref_id = d.id AND a.table_ref = "t_pengajuan_cuti"')
                            ->join('m_user e', 'd.created_by = e.id')
                            ->join('db_pegawai.pegawai f', 'e.username = f.nipbaru_ws')
                            ->join('t_request_ds g', 'c.id = g.ref_id AND g.table_ref = "t_usul_ds_detail" AND g.flag_active = 1', 'left')
                            ->join('db_pegawai.cuti h', 'd.id_cuti = h.id_cuti')
                            ->where('a.flag_active', 1)
                            ->where('a.id', $id)
                            ->get()->row_array();

        if($data && $data['id_t_nomor_surat'] == null){
            $res['code'] = 1;
            $res['message'] = "SK Belum memiliki Nomor Surat. Harap mengisi Nomor Surat terlebih dahulu.";
            return $res;
        } else if($data && $data['id_t_request_ds'] && $data['flag_selected'] == 1){
            $res['code'] = 1;
            $res['message'] = "File sementara / sudah dilakukan Digital Signature oleh Kepala BKPSDM. Proses tidak dapat dilanjutkan.";
            return $res;
        } else if($data && $data['flag_done'] == 1){
            $res['code'] = 1;
            $res['message'] = "Tidak dapat mengupload file karena proses DS sudah selesai";
            return $res;
        }

        if($_FILES && $data){
            $allowed_extension = ['pdf'];
            $file_array = explode(".", $_FILES["file_ds_manual"]["name"]);
            $file_extension = end($file_array);

            // $filename = 'CUTI_DSM_'.$data['nipbaru_ws'].'_'.date("Y", strtotime($data['tanggal_mulai']))."_".date("m", strtotime($data['tanggal_mulai'])).'_'.date("d", strtotime($data['tanggal_mulai'])).'_'.generateRandomString().'.pdf';
            $filename = 'CUTI_DSM_'.$data['nipbaru_ws'].'_'.date("Y", strtotime($data['tanggal_mulai']))."_".date("m", strtotime($data['tanggal_mulai'])).'_'.date("d", strtotime($data['tanggal_mulai'])).'.pdf';
            if(file_exists('arsipcuti/'.$filename)){
                unlink('arsipcuti/'.$filename);
            }

            if(in_array($file_extension, $allowed_extension)){
                $config['upload_path'] = 'arsipcuti/';
                $config['allowed_types'] = '*';
                $config['file_name'] = ($filename);
                $this->load->library('upload', $config);
                // if(file_exists($config['upload_path'])."/".$file_name){
                //     move_uploaded_file('overwrited_file', ($config['upload_path']."/".$file_name));
                //     unlink(($config['upload_path'])."/".$file_name);
                // }
                $uploadfile = $this->upload->do_upload('file_ds_manual');
                
                $filepath = 'arsipcuti/'.$filename;
                if($uploadfile){

                    if($data['id_t_request_ds']){
                        $this->db->where('id', $data['id_t_request_ds'])
                            ->update('t_request_ds', [
                                'flag_selected' => 1,
                                'updated_by' => $this->general_library->getId()
                            ]);
                    }

                    $bulan = getNamaBulan(date('m'));
                    $tahun = date('Y');

                    if(!file_exists("arsipusulds/".$tahun)){
                    	mkdir("arsipusulds/".$tahun, 0777);
                    }

                    if(!file_exists("arsipusulds/".$tahun."/".$bulan)){
                    	mkdir("arsipusulds/".$tahun."/".$bulan, 0777);
                    }

                    copy($filepath, "arsipusulds/".$tahun."/".$bulan."/".$filename);

                    $this->db->where('id', $data['id_t_pengajuan_cuti'])
                            ->update('t_pengajuan_cuti', [
                                'url_sk_manual' => $filepath,
                                'flag_ds_cuti' => 1,
                                'flag_ds_manual' => 1,
                                'updated_by' => $this->general_library->getId(),
                            ]);

                    $this->db->where('id', $data['id_t_usul_ds_detail'])
                            ->update('t_usul_ds_detail', [
                                'updated_by' => $this->general_library->getId(),
                                'flag_done' => 1,
                                'flag_status' => 1,
                                'url_done' => "arsipusulds/".$tahun."/".$bulan."/".$filename,
                                'flag_ds_manual' => 1,
                                // 'keterangan' => "File DS telah diupload secara manual"
                            ]);
                    
                    $this->db->where('id', $data['id_t_usul_ds'])
                            ->update('t_usul_ds', [
                                'flag_done' => 1,
                                // 'keterangan' => "File DS telah diupload secara manual",
                                'flag_ds_manual' => 1,
                                'updated_by' => $this->general_library->getId(),
                            ]);

                    $usulDsProgres = $this->db->select('*')
                                        ->from('t_usul_ds_detail_progress')
                                        ->where('id_t_usul_ds_detail', $data['id_t_usul_ds_detail'])
                                        ->where('flag_active', 1)
                                        ->where('flag_ds_now', 0)
                                        ->get()->row_array();

                    if($usulDsProgres){
                        $this->db->where('id_t_usul_ds_detail', $data['id_t_usul_ds_detail'])
                                ->update('t_usul_ds_detail_progress', [
                                    'flag_ds_now' => 1,
                                    'flag_selected' => 1,
                                ]);
                    
                        $this->db->where('id', $data['id'])
                                ->update('t_usul_ds', [
                                    'id_last_active_progress' => $usulDsProgres['id']
                                ]);
                    }

                    $kepala_bkpsdm = $this->db->select('a.*, d.id as id_m_user')
                            ->from('db_pegawai.pegawai a')
                            ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                            ->join('m_user d', 'a.nipbaru_ws = d.username')
                            ->where('c.kepalaskpd', 1)
                            ->where('a.skpd', ID_UNITKERJA_BKPSDM)
                            ->get()->row_array();

                    // cek jika sudah ada dokpen
                    $existsDokPen = $this->db->select('*')
                                            ->from('t_dokumen_pendukung')
                                            ->where('flag_active', 1)
                                            ->where('random_string', $data['random_string'])
                                            ->get()->row_array();

                    if($existsDokPen){ // kalau ada dokpen, update
                        $this->db->where('random_string', $data['random_string'])
                                ->update('t_dokumen_pendukung', [
                                    'updated_by' => $this->general_library->getId(),
                                    'id_m_user_verif' => $this->general_library->getId(),
                                    'url_outside' => $filepath,
                                ]);
                    } else { // kalau belum ada, input
                        $dokumen_pendukung = null;
                        $hariKerja = countHariKerjaDateToDate($data['tanggal_mulai'], $data['tanggal_akhir']);
                        if($hariKerja){
                            $i = 0;
                            foreach($hariKerja[3] as $h){
                                $explode = explode("-", $h);
                                $dokumen_pendukung[$i] = [
                                    'id_m_user' => $data['id_m_user'],
                                    'id_m_jenis_disiplin_kerja' => 17,
                                    'tanggal' => $explode[2],
                                    'bulan' => $explode[1],
                                    'tahun' => $explode[0],
                                    'keterangan' => 'Cuti',
                                    'pengurangan' => 0,
                                    'status' => 2,
                                    'keterangan_verif' => '',
                                    'tanggal_verif' => date('Y-m-d H:i:s'),
                                    // 'id_m_user_verif' => $kepala_bkpsdm['id_m_user'],
                                    'id_m_user_verif' => $this->general_library->getId(),
                                    'flag_outside' => 1,
                                    'url_outside' => $filepath,
                                    // 'created_by' => $kepala_bkpsdm['id_m_user'],
                                    'created_by' => $this->general_library->getId(),
                                    'random_string' => $data['random_string']
                                ];
                                $i++;
                            }
                        }
                        
                        if($dokumen_pendukung){
                            $this->db->insert_batch('t_dokumen_pendukung', $dokumen_pendukung);
                        }
                    }

                    // upload pegcuti
                    $this->db->insert('db_pegawai.pegcuti', [
                        'id_pegawai' => $data['id_peg'],
                        'jeniscuti' => $data['id_cuti'],
                        'lamacuti' => $data['lama_cuti'],
                        'tglmulai' => $data['tanggal_mulai'],
                        'tglselesai' => $data['tanggal_akhir'],
                        'nosttpp' => $data['nomor_surat'],
                        'tglsttpp' => $data['created_date'],
                        'gambarsk' => $filename,
                        'status' => 2,
                        'created_by' => $this->general_library->getId()
                    ]);

                    //update t_progress_cuti
                    $this->db->where('id', $data['id_t_progress_cuti'])
                            ->update('t_progress_cuti', [
                                'flag_diterima' => 1,
                                'flag_verif' => 1,
                                'tanggal_verif' => date('Y-m-d H:i:s'),
                                'updated_by' => $this->general_library->getId()
                            ]);

                    //send WA dokumen ke pegawai
                    // $caption = "*[SK PENGAJUAN ".strtoupper($data["nm_cuti"])." - ".$data['random_string']."]*\n\n"."Selamat ".greeting().", Yth. ".getNamaPegawaiFull($data).",\nBerikut kami lampirkan SK ".$data["nm_cuti"]." Anda. Terima kasih.".FOOTER_MESSAGE_CUTI;
                    // $cronWa = [
                    //     'sendTo' => convertPhoneNumber($data['handphone']),
                    //     'message' => $caption,
                    //     'filename' => $filename,
                    //     'fileurl' => $filepath,
                    //     'type' => 'document',
                    //     'jenis_layanan' => 'Cuti'
                    // ];
                    // $this->db->insert('t_cron_wa', $cronWa);

                    // send telegram jika user_id_telegram != null
                    if($data['user_id_telegram']){
                        $caption = "*[SK PENGAJUAN ".strtoupper($data["nm_cuti"])." - ".$data['random_string']."]*\n\n"."Selamat ".greeting().", Yth. ".getNamaPegawaiFull($data).",\nBerikut kami lampirkan SK ".$data["nm_cuti"]." Anda. Terima kasih.".FOOTER_MESSAGE_CUTI;
                        $this->db->insert('t_cron_telegram', [
                            'sendTo' => ($data['user_id_telegram']),
                            'method' => 'sendDocument',
                            'type' => 'file',
                            'data_post' => json_encode([
                                'chat_id' => $data['user_id_telegram'],
                                'caption' => toTelegramHtml(trim($caption)),
                                'document' => $filepath
                            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                        ]);
                    }

                    
                } else {
                    $rs['code'] = 1;
                    $rs['message'] = 'Gagal upload file';
                }
            }
        } else {
            $rs['code'] = 1;
            // $rs['message'] = 'File yang diupload tidak ditemukan';
        }

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            // $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

    public function updateJabatan($id_peg){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
       
        $this->db->trans_begin();
        
            $getJabatan = $this->db->select('a.statusjabatan,a.id_unitkerja,a.tmtjabatan,a.id_jabatan,a.jenisjabatan')
            ->from('db_pegawai.pegjabatan a')
            ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
            ->where('a.id_pegawai', $id_peg)
            ->where_in('a.flag_active', [1])
            // ->where('a.statusjabatan !=', 2)
            ->where_not_in('a.statusjabatan', [2,3,4])
            ->where('a.status', 2)
            // ->where('a.flag_active', 1)
            ->order_by('tmtjabatan', 'desc')
            // ->order_by('a.id', 'desc')
            ->limit(1)
            ->get()->row_array();
            if($getJabatan) {
            if($getJabatan['id_unitkerja']){
                $dataUpdate["skpd"] =  $getJabatan['id_unitkerja'];
            }
                $dataUpdate["tmtjabatan"] =  $getJabatan['tmtjabatan'];
                $dataUpdate["jabatan"] =   $getJabatan['id_jabatan'];
                $dataUpdate["jenisjabpeg"] =  $getJabatan['jenisjabatan'];
                $dataUpdate["statusjabatan"] =  $getJabatan['statusjabatan'];
                $this->db->where('id_peg', $id_peg)
                        ->update('db_pegawai.pegawai', $dataUpdate);
            }
    
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

    public function updatePangkat($id_peg){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        
       
        $this->db->trans_begin();
        
            $getPangkat = $this->db->select('a.*,b.*,c.nipbaru_ws')
            ->from('db_pegawai.pegpangkat a')
            ->join('db_pegawai.pangkat b', 'b.id_pangkat = a.pangkat')
            ->join('db_pegawai.pegawai c', 'a.id_pegawai = c.id_peg')
            ->where('a.id_pegawai', $id_peg)
            ->where_in('a.flag_active', [1,2])
            ->where('a.status', 2)
            ->where('a.flag_active', 1)
            ->order_by('a.tmtpangkat', 'desc')
            ->limit(1)
            ->get()->row_array();
            // dd($getPangkat);
        
            if($getPangkat) {
                
                // dd(date('Y-m-d'));
                // dd($getPangkat['tmtpangkat']);
                $date_now = date("Y-m-d"); // this format is string comparable

                if ($date_now >= $getPangkat['tmtpangkat']) {
                    $dataUpdate["tmtpangkat"] =  $getPangkat['tmtpangkat'];
                    $dataUpdate["pangkat"] =   $getPangkat['pangkat'];
                    $this->db->where('id_peg', $id_peg)
                            ->update('db_pegawai.pegawai', $dataUpdate);
                }

            $cekHarcodePangkat = $this->db->select('*')
            ->from('t_hardcode_nominatif a')
            ->where('a.nip',$getPangkat['nipbaru_ws'])
            ->where('a.id_pangkat != ',0)
            ->where('a.flag_active', 1)
            ->where('a.flag_add', 1)
            ->where('a.bulan', date('m'))
            ->where('a.tahun', date('Y'))
            ->where('a.id_pangkat !=', 0)
            ->limit(1)
            ->get()->row_array();

            if($cekHarcodePangkat){
            $dataUpdate2["pangkat"] =   $cekHarcodePangkat['id_pangkat'];
            $this->db->where('id_peg', $id_peg)
            ->update('db_pegawai.pegawai', $dataUpdate2); 
            }
               
            }


    
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

    public function updatePendidikan($id_peg){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        
       
        $this->db->trans_begin();
        
            $getPendidikan = $this->db->select('b.id_tktpendidikan')
            ->from('db_pegawai.pegpendidikan a')
            ->join('db_pegawai.tktpendidikanb b', 'b.id_tktpendidikanb = a.tktpendidikan')
            ->where('a.id_pegawai', $id_peg)
            ->where_in('a.flag_active', [1,2])
            ->where('a.status', 2)
            ->order_by('a.tahunlulus', 'desc')
            ->limit(1)
            ->get()->row_array();
        
            if($getPendidikan) {
                    $dataUpdate["pendidikan"] =  $getPendidikan['id_tktpendidikan'];
                    $this->db->where('id_peg', $id_peg)
                            ->update('db_pegawai.pegawai', $dataUpdate);
            }
    
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

    public function updateBerkala($id_peg){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        
       
        $this->db->trans_begin();
        
            $getBerkala = $this->db->select('*')
            ->from('db_pegawai.peggajiberkala a')
            ->where('a.id_pegawai', $id_peg)
            ->where_in('a.flag_active', [1,2])
            ->where('a.status', 2)
            ->where('a.flag_active', 1)
            ->order_by('a.tmtgajiberkala', 'desc')
            ->limit(1)
            ->get()->row_array();
        
            if($getBerkala) {
  
                $dataUpdate["tmtgjberkala"] =  $getBerkala['tmtgajiberkala'];
                $this->db->where('id_peg', $id_peg)
                        ->update('db_pegawai.pegawai', $dataUpdate);
            }
    
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

    function getListJabatanSiasn($id = null){
        $jenis = 'JFU';
        if($id != null){
            $jabatan = $this->db->select('*')
                                ->from('db_pegawai.jabatan')
                                ->where('id_jabatanpeg', $id)
                                ->get()->row_array();
            if($jabatan){
                $jenis = $jabatan['jenis_jabatan'];
            }
        }
        
        if($jenis == 'Struktural'){
            return $this->db->select('*, nama_jabatan as nama')
                            ->from('db_siasn.m_ref_jabatan_struktural')
                            ->get()->result_array();
        } else if($jenis == 'JFT'){
            return $this->db->select('*')
                            ->from('db_siasn.m_ref_jabatan_fungsional')
                            ->get()->result_array();
        } else if($jenis == 'JFU'){
            return $this->db->select('*')
                            ->from('db_siasn.m_ref_jabatan_pelaksana')
                            ->get()->result_array();
        }
    }

    function getSelectJabatanEdit(){
        $this->db->select('*')
            ->from('db_pegawai.jabatan a')
            ->group_start()
            ->where('a.jenis_jabatan', 'JFU')
            // ->where("FIND_IN_SET(a.jenis_jabatan,'JFU,Struktural')!=",0)
            ->where_in('a.jenis_jabatan', ['JFU','Struktural'])
            // ->where('a.id_unitkerja', '4018000')
            ->group_end()
              ->where('a.flag_active', 1)
            ->or_where('a.jenis_jabatan', 'JFT');
        return $this->db->get()->result_array();
    }

    function getSelectJabatanEditJFT(){
        $this->db->select('*')
            ->from('db_pegawai.jabatan a')
            ->where('a.flag_active', 1)
            ->where('a.jenis_jabatan', 'JFT');
        return $this->db->get()->result_array();
    }

    function getSelectJabatanEditStruktural($id_unitkerja){
        $this->db->select('*')
            ->from('db_pegawai.jabatan a')
            ->where('a.jenis_jabatan', 'Struktural')
            ->where('a.flag_active', 1)
            ->where('a.id_unitkerja', $id_unitkerja);
        return $this->db->get()->result_array();
    }
    
    
    function getSelectJabatanEditPelaksana($id_unitkerja){
        $this->db->select('*')
            ->from('db_pegawai.jabatan a')
            ->where('a.jenis_jabatan', 'JFU')
            ->where('a.flag_active', 1)
            ->where('a.id_unitkerja', $id_unitkerja);
        return $this->db->get()->result_array();
    }

    public function getDokumenForKarisKarsu($table,$id_dokumen,$jenissk)
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->from($table);

        if($table == "db_pegawai.pegarsip"){
            $this->db->where('id_dokumen', $id_dokumen);
        }

        if($table == "db_pegawai.pegberkaspns"){
            $this->db->where('jenissk', $jenissk);
        }

        if($table == "db_pegawai.pegskp"){
            $currentYear = date('Y'); 
            $previous1Year = $currentYear - 1;
            $this->db->where('tahun', $previous1Year); 
        }
    
    
        $query = $this->db->get()->row_array();
    
        return $query;  

    }

    public function getDokumenForKarisKarsuAdmin($table,$id_dokumen,$jenissk,$id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        // ->where('status', 2)
        ->from($table);

        if($table == "db_pegawai.pegarsip"){
            $this->db->where('id_dokumen', $id_dokumen);
        }

        if($table == "db_pegawai.pegberkaspns"){
            $this->db->where('jenissk', $jenissk);
        }

        if($table == "db_pegawai.pegskp"){
            $currentYear = date('Y'); 
            $previous1Year = $currentYear - 1;
            $this->db->where('tahun', $previous1Year); 
        }
    
    
        $query = $this->db->get()->row_array();
    
        return $query;

    }

    public function searchPenomoranSkCuti($data){
        // $this->db->select('a.*, c.gelar1, c.nama, c.gelar2, c.nipbaru_ws, d.id_t_nomor_surat, e.nomor_surat,
        //         (
        //             SELECT aa.tanggal_verif
        //             FROM t_progress_cuti aa
        //             WHERE aa.id_t_pengajuan_cuti = a.id
        //             AND aa.flag_active = 1
        //             AND aa.flag_verif = 1
        //             ORDER BY aa.urutan DESC
        //             LIMIT 1
        //         ) as tanggal_verif
        //         ')
            $this->db->select('a.*, c.gelar1, c.nama, c.gelar2, c.nipbaru_ws, d.id_t_nomor_surat, e.nomor_surat, f.tanggal_verif')
                ->from('t_pengajuan_cuti a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->join('t_usul_ds d', 'a.id = d.ref_id AND table_ref = "t_pengajuan_cuti" AND d.flag_active = 1', 'left')
                ->join('t_nomor_surat e', 'd.id_t_nomor_surat = e.id', 'left')
                ->join('t_progress_cuti f', 'a.id = f.id_t_pengajuan_cuti AND f.flag_verif = 1 AND f.flag_active = 1')
                // ->where('MONTH(a.created_date)', $data['bulan'])
                // ->where('YEAR(a.created_date)', $data['tahun'])
                // ->where('MONTH(f.tanggal_verif)', $data['bulan'])
                // ->where('YEAR(f.tanggal_verif)', $data['tahun'])
                ->where('a.meta_data IS NOT NULL')
                // ->where('d.id_m_jenis_layanan', 3)
                ->where('a.flag_active', 1)
                ->where('d.flag_active', 1)
                ->group_by('a.id')
                ->order_by('f.urutan', 'desc')
                ->order_by('a.flag_ds_cuti', 'asc')
                ->order_by('a.created_date', 'asc');

        if($data['id_unitkerja'] != 0){
            $this->db->where('c.skpd', $data['id_unitkerja']);
        }

        $result = $this->db->get()->result_array();

        $tanggal_verif = array_column($result, 'tanggal_verif');
        array_multisort($tanggal_verif, SORT_ASC, $result);

        $rs = null;
        if($data['status'] == 'semua'){
            $rs = $result;
        } else if($data['status'] == 'belum_input_nomor_surat'){
            foreach($result as $r){
                if(!$r['id_t_nomor_surat'] && $r['flag_ds_cuti'] == 0){
                    $rs[] = $r;
                }
            }
        } else if($data['status'] == 'belum_upload_file_ds'){
            foreach($result as $r){
                if($r['id_t_nomor_surat'] && $r['flag_ds_cuti'] == 0){
                    $rs[] = $r;
                }
            }
        } else if($data['status'] == 'selesai'){
            foreach($result as $r){
                if($r['flag_ds_cuti'] == 1){
                    $rs[] = $r;
                }
            }
        }

        return $rs;
    }

    public function insertUsulLayananKarisKarsu($id_m_layanan){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        $this->db->trans_begin();
            // $dataUsul['id_m_user']      = $this->general_library->getId();
            // $dataUsul['created_by']      = $this->general_library->getId();
            // $dataUsul['id_m_layanan']      = 1;
            // $this->db->insert('db_efort.t_layanan', $dataUsul);
            // $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

            $cek =  $this->db->select('*')
            ->from('t_layanan a')
            ->where('a.id_m_user', $this->general_library->getId())
            ->where('a.flag_active', 1)
            ->where('a.id_m_layanan', $id_m_layanan)
            ->where('a.status', 0)
            ->get()->result_array();
        
            if($cek){
                $res = array('msg' => 'Masih ada usul layanan yang belum disetujui', 'success' => false);
            } else {
                $dataUsul['id_m_user']      = $this->general_library->getId();
                $dataUsul['created_by']      = $this->general_library->getId();
                $dataUsul['id_m_layanan']      = $id_m_layanan;
                $this->db->insert('db_efort.t_layanan', $dataUsul);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }



        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
        }
        return $res;

       
    }

    public function insertUsulLayananPensiun(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        $this->db->trans_begin();
        

   
        
            $cek =  $this->db->select('*')
            ->from('t_pensiun a')
            ->where('a.id_m_user', $this->general_library->getId())
            ->where('a.flag_active', 1)
            ->where('a.status', 0)
            ->get()->result_array();
        
            if($cek){
                $res = array('msg' => 'Masih ada usul layanan yang belum disetujui', 'success' => false);
            } else {
                $dataUsul['id_m_user']      = $this->general_library->getId();
                $dataUsul['created_by']      = $this->general_library->getId();
                $dataUsul['jenis_pensiun']      = $this->input->post('jenis_pensiun');
                $this->db->insert('db_efort.t_pensiun', $dataUsul);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

   
          
        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
        }
        return $res;

       
    }

    function getRiwayatKarisKarsu(){
        $this->db->select('*')
                       ->from('t_layanan a')
                       ->where('a.id_m_user', $this->general_library->getId())
                       ->where('a.flag_active', 1)
                       ->where('a.id_m_layanan', 1)
                       ->order_by('a.id','desc');
                       $query = $this->db->get()->result_array();
                       return $query;
   }

   function getRiwayatPerbaikanData(){
    $this->db->select('*')
                   ->from('t_layanan a')
                   ->where('a.id_m_user', $this->general_library->getId())
                   ->where('a.flag_active', 1)
                   ->where('a.id_m_layanan', 10)
                   ->order_by('a.id','desc');
                   $query = $this->db->get()->result_array();
                   return $query;
}

       function loadListRiwayatPensiun($jenis_pensiun){
        $this->db->select('*')
                       ->from('t_pensiun a')
                       ->where('a.id_m_user', $this->general_library->getId())
                       ->where('a.flag_active', 1)
                       ->where('a.jenis_pensiun', $jenis_pensiun)
                       ->order_by('a.id','desc');
    
                       $query = $this->db->get()->result_array();
                       return $query;
   }

   public function searchPengajuanKarisKarsu(){
    $data = $this->input->post();
    $this->db->select('*, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan')
            ->from('t_karis_karsu a')
            ->join('m_user d', 'a.id_m_user = d.id')
            ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
            ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
            ->where('a.flag_active', 1)
            ->order_by('a.created_date', 'desc');

    if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
        $this->db->where('e.skpd', $data['id_unitkerja']);
    }

    if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
        $this->db->where('a.status', $data['status_pengajuan']);
    }

    return $this->db->get()->result_array();
}

public function searchPengajuanPensiun(){
    $data = $this->input->post();
    $this->db->select('g.nama as verifikator, a.*, d.*,e.*,f.*, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan')
            ->from('t_pensiun a')
            ->join('m_user d', 'a.id_m_user = d.id')
            ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
            ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
            ->join('m_user g', 'a.id_m_user_verif = g.id','left')
            ->where('a.flag_active', 1)
            ->order_by('a.created_date', 'desc');

    if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
        $this->db->where('e.skpd', $data['id_unitkerja']);
    }

    if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
        $this->db->where('a.status', $data['status_pengajuan']);
    }

    return $this->db->get()->result_array();
}

function getPengajuanLayananKarisKarsu($id){
    // $this->db->select('*')
    //                 ->from('t_karis_karsu a')
    //                 ->where('a.id', $id)
    //                 ->where('a.flag_active', 1);
    // return $this->db->get()->result_array();
    return $this->db->select('c.*, c.id as id_pengajuan,b.nama,
    b.gelar1,b.gelar2,b.id_peg, b.nik, i.nm_agama, b.handphone,
    h.nm_unitkerja,g.nama_jabatan,f.nm_pangkat,b.nama as nama_pegawai, b.tptlahir, b.tgllahir,
    a.username as nip, b.statuspeg, b.fotopeg, b.nipbaru_ws, b.tmtpangkat, b.tmtjabatan,
    a.id as id_m_user, b.jk, b.alamat, j.id_unitkerjamaster,j.nm_unitkerjamaster')
    ->from('m_user a')
    ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
    ->join('t_karis_karsu c', 'a.id = c.id_m_user')
    // ->join('db_siladen.t_perbaikan_data_pegawai d', 'c.id_usul = d.id_usul')
   
    ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
    ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
    ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
    ->join('db_pegawai.agama i', 'b.agama = id_agama')
    ->join('db_pegawai.unitkerjamaster j', 'h.id_unitkerjamaster = j.id_unitkerjamaster')
    ->where('c.id', $id)
    ->get()->result_array();
}

function getPengajuanLayananPensiun($id){
    // $this->db->select('*')
    //                 ->from('t_karis_karsu a')
    //                 ->where('a.id', $id)
    //                 ->where('a.flag_active', 1);
    // return $this->db->get()->result_array();
    return $this->db->select('b.email,k.nm_statuspeg,c.*, c.id as id_pengajuan,
    b.gelar1,b.gelar2,b.id_peg, b.nik, i.nm_agama, b.handphone,
    h.nm_unitkerja,g.nama_jabatan,f.nm_pangkat,b.nama as nama_pegawai, b.tptlahir, b.tgllahir,
    a.username as nip, b.statuspeg, b.fotopeg, b.nipbaru_ws, b.tmtpangkat, b.tmtjabatan,
    a.id as id_m_user, b.jk, b.alamat, j.id_unitkerjamaster,j.nm_unitkerjamaster')
    ->from('m_user a')
    ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
    ->join('t_pensiun c', 'a.id = c.id_m_user')
    // ->join('db_siladen.t_perbaikan_data_pegawai d', 'c.id_usul = d.id_usul')
    ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
    ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
    ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
    ->join('db_pegawai.agama i', 'b.agama = id_agama')
    ->join('db_pegawai.unitkerjamaster j', 'h.id_unitkerjamaster = j.id_unitkerjamaster')
    ->join('db_pegawai.statuspeg k', 'b.statuspeg = k.id_statuspeg')
    ->where('c.id', $id)
    ->get()->result_array();
}

public function getFileForKarisKarsu()
    {      
        $id_peg = $this->input->post('id_peg');
        if($this->input->post('file') == "skcpns"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 1)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skpns"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 2)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "laporan_perkawinan"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 52)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "daftar_keluarga"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 58)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "akte_nikah"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 24)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pas_foto"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 53)
                ->where('a.status', 2)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        }   else {
         return [''];
        }
        
        
    }


    public function submitVerifikasiPengajuanKarisKarsu(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        
        $this->db->trans_begin();
        $id_pengajuan = $datapost['id_pengajuan'];

       

        $data["status"] = $datapost["status"];
        $data["keterangan"] = $datapost['keterangan'];
        $this->db->where('id', $id_pengajuan)
                ->update('t_layanan', $data);
        
        $dataPengajuan = $this->db->select('*, c.id as id_pengajuan, c.created_date as tanggal_usul')
                ->from('m_user a')
                ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                ->join('t_layanan c', 'a.id = c.id_m_user')
                ->where('c.id', $id_pengajuan)
                ->get()->result_array();

                if($dataPengajuan[0]['status'] == 1){
                    $status = "ACC";
                    $statusForMessage = "disetujui";
                } else if($dataPengajuan[0]['status'] == 2){
                    $status = "Ditolak";
                    $statusForMessage = "ditolak";
                }

        $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN KARIS/KARSU]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Karis/Karsu anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
        $jenislayanan = "karis karsu";

        $cronWaNextVerifikator = [
                    'sendTo' => convertPhoneNumber($dataPengajuan[0]['handphone']),
                    'message' => trim($message.FOOTER_MESSAGE_CUTI),
                    'type' => 'text',
                    'jenis_layanan' =>  $jenislayanan,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_cron_wa', $cronWaNextVerifikator);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function submitVerifikasiPengajuanPensiun(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        
        $this->db->trans_begin();
        $id_pengajuan = $datapost['id_pengajuan'];

        $dataPengajuan = $this->db->select('*, c.id as id_pengajuan, c.created_date as tanggal_usul')
        ->from('m_user a')
        ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
        ->join('t_pensiun c', 'a.id = c.id_m_user')
        ->where('c.id', $id_pengajuan)
        ->get()->result_array();
        dd($dataPengajuan[0]['jenis_pensiun']);


        $data["status"] = $datapost["status"];
        $data["keterangan"] = $datapost['keterangan'];
        $data["id_m_user_verif"] = $this->general_library->getId();
        $this->db->where('id', $id_pengajuan)
                ->update('t_pensiun', $data);

       
        // kirim wa pensiun
       if($dataPengajuan[0]['jenis_pensiun'] == 2){
            $jenispensiun = "JANDA/DUDA";
            } else if($dataPengajuan[0]['jenis_pensiun'] == 3){
            $jenispensiun = "ATAS PERMINTAAN SENDIRI";
            } else if($dataPengajuan[0]['jenis_pensiun'] == 4){
            $jenispensiun = "SAKIT/UZUR";
            } else if($dataPengajuan[0]['jenis_pensiun'] == 5){
            $jenispensiun = "TEWAS	";
        }

        $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PENSIUN ".$jenispensiun."]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nUsul Layanan Pe anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
        $jenislayanan = "Pensiun";

        $cronWaNextVerifikator = [
                    'sendTo' => convertPhoneNumber($dataPengajuan[0]['handphone']),
                    'message' => trim($message.FOOTER_MESSAGE_CUTI),
                    'type' => 'text',
                    'jenis_layanan' =>  $jenislayanan,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_cron_wa', $cronWaNextVerifikator);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }


    public function batalVerifikasiPengajuanKarisKarsu(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $id_usul = $datapost['id_batal'];
        $data["status"] = 0; 
        $data["keterangan"] = "";
        $this->db->where('id', $id_usul)
                ->update('t_layanan', $data);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function batalVerifikasiPengajuanPensiun(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $id_usul = $datapost['id_batal'];
        $data["status"] = 0; 
        $data["keterangan"] = "";
        $this->db->where('id', $id_usul)
                ->update('t_pensiun', $data);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function getDokumenLayanan($jenis_layanan)
    {
        $this->db->select('*,CONCAT(b.nama_dokumen," / ", b.keterangan) AS dokumen,
        (SELECT count(b.id) 
        FROM db_pegawai.pegberkaspns b
        WHERE b.id_pegawai = "'.$this->general_library->getIdPegSimpeg().'"
        AND b.flag_active = 1 and b.status = 2 AND jenissk = 1) as skcpns')
        ->where('a.jenis_layanan', $jenis_layanan)
        ->where('a.flag_active', 1)
        // ->where('b.flag_active', 1)
        // ->where('b.id_pegawai', $this->general_library->getIdPegSimpeg())   
        // ->join('db_pegawai.pegarsip b', 'a.dokumen_persyaratan = b.id_dokumen','left')  
        ->join('m_dokumen b', 'a.dokumen_persyaratan = b.id_dokumen')     

        ->from('m_syarat_layanan as a');
        $query = $this->db->get()->result_array();
        return $query;  

    }

    public function getFileLayanan()
    {      
        $id_peg = $this->general_library->getIdPegSimpeg();
        $id_dokumen = $this->input->post('id_dokumen');
        if($id_dokumen == "2"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 1)
                ->where('a.status', 2)
                ->order_by('a.id', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($id_dokumen == "3"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 2)
                ->where('a.status', 2)
                ->order_by('a.id', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($id_dokumen == "4"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpangkat as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->order_by('a.tmtpangkat', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($id_dokumen == "18"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.id_dokumen', $id_dokumen)
                ->where('a.flag_active', 1)
                ->where('a.status', 2)
                ->limit(1);
                return $this->db->get()->result_array();
        } else {
         return [''];
        }
        
        
    }

    public function loadListProfilTalenta($id_peg,$jenis_pengisian){
        // $this->db->select('f.flag_active as fa,a.*,b.*,e.nama_jabatan,e.eselon as es_jabatan,(SELECT d.nama_jabatan from db_pegawai.jabatan as d
        // where a.jabatan = d.id_jabatanpeg limit 1) as jabatan_sekarang,
        // (SELECT y.nama_jabatan from db_pegawai.jabatan as y
        // where f.jabatan_target = y.id_jabatanpeg limit 1) as jabatan_target,')
        $this->db->select('a.*,b.*,e.nama_jabatan,e.eselon as es_jabatan,(SELECT d.nama_jabatan from db_pegawai.jabatan as d
        where a.jabatan = d.id_jabatanpeg limit 1) as jabatan_sekarang')
                       ->from('db_pegawai.pegawai a')
                       ->join('db_simata.t_penilaian b', 'a.id_peg = b.id_peg','left')
                    //    ->join('db_simata.t_jabatan_target f', 'f.id_peg = b.id_peg', 'left')
                       ->join('db_pegawai.jabatan e', 'a.jabatan = e.id_jabatanpeg','left')
                       ->where('a.id_peg', $id_peg)
                       ->where('b.jenjang_jabatan', $jenis_pengisian);
       return $this->db->get()->result_array();
   }

   public function setPenilaianManajemenTalentaPerPegawai($id_pegawai,$jenis_pengisian,$id){
    // dd("tes");
    $this->db->select('*, a.id_peg as id_pegawai, c.nama_jabatan as jabatan_sekarang,
    (select pertimbangan_pimpinan from db_simata.t_penilaian_pimpinan aa where aa.id_peg = a.id_peg and aa.flag_active = 1 limit 1) as pertimbangan_pimpinan,
    (select id_m_kriteria_penilaian from db_simata.t_penilaian_sejawat bb where bb.id_peg = a.id_peg and bb.flag_active = 1 limit 1) as id_kriteria_penilaian')
                   ->from('db_pegawai.pegawai a')
                   ->join('db_simata.t_penilaian b', 'a.id_peg = b.id_peg', 'left')
                   ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                   ->join('db_pegawai.eselon h', 'c.eselon = h.nm_eselon')
                   ->where('a.id_m_status_pegawai', 1)
                   ->where('a.id_peg', $id_pegawai)
                //    ->where('b.jenjang_jabatan', $jenis_pengisian)
                   ->order_by('c.eselon', 'asc')
                   ->group_by('a.id_peg');
    $query = $this->db->get()->result_array();
    // dd($query);
    if($query){

        // kinerja 
        $currentYear = date('Y'); 
        $previous1Year = $currentYear - 1;   
        $previous2Year = $currentYear - 2;  

        $total_kinerja = 0;
               $kriteria1 = $this->getPenilaianKinerja($id_pegawai,$previous1Year,1); 
               $kriteria2 = $this->getPenilaianKinerja($id_pegawai,$previous2Year,2); 
               $kriteria3 = $this->getInovasiPegawai($id_pegawai); 
               $kriteria4 = $this->getPengalamanTimPegawai($id_pegawai); 
               $kriteria5 = $this->getPenugasanPengawai($id_pegawai); 

            //   if($id_pegawai == 'PEG0000000eh992'){
            //     dd($kriteria4);
            //    }




               $data["id_peg"] = $id_pegawai;
               $data["kriteria1"] = $kriteria1;
               $data["kriteria2"] = $kriteria2;
               $data["kriteria3"] = $kriteria3;
               $data["kriteria4"] = $kriteria4;
               $data["kriteria5"] = $kriteria5;
               $data["kriteria5"] = $kriteria5;
             

               $skor1 =  $this->getSkor($kriteria1); 
               $bobot1 = $this->getBobot($kriteria1); 
               $total_kinerja1 = $skor1  * $bobot1 / 100;   
                  
               $skor2 =  $this->getSkor($kriteria2); 
               $bobot2 = $this->getBobot($kriteria2); 
               $total_kinerja2 = $skor2  * $bobot2 / 100; 

               $skor3 =  $this->getSkor($kriteria3); 
               $bobot3 = $this->getBobot($kriteria3); 
               $total_kinerja3 = $skor3  * $bobot3 / 100;   
                  
               $skor4 =  $this->getSkor($kriteria4); 
               $bobot4 = $this->getBobot($kriteria4); 
               $total_kinerja4 = $skor4  * $bobot4 / 100; 

               $skor5 =  $this->getSkor($kriteria5); 
               $bobot5 = $this->getBobot($kriteria5); 
               $total_kinerja5 = $skor5  * $bobot5 / 100;
               

               $total_kinerja = $total_kinerja1 + $total_kinerja2 + $total_kinerja3 + $total_kinerja4 + $total_kinerja5;
           

            $cek =  $this->db->select('*')
            ->from('db_simata.t_penilaian_kinerja a')
            ->where('a.id_peg', $id_pegawai)
            ->where('a.flag_active', 1)
            ->get()->result_array();

            if($cek){
                $this->db->where('id_peg', $id_pegawai)
                ->update('db_simata.t_penilaian_kinerja', 
                ['kriteria1' => $kriteria1,
                'kriteria2' => $kriteria2,
                'kriteria3' => $kriteria3,
                'kriteria4' => $kriteria4,
                'kriteria5' => $kriteria5,
                    ]);
                    $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            } else {
                $this->db->insert('db_simata.t_penilaian_kinerja', $data);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

            }

            
    $cekPenilaian =  $this->db->select('*')
    ->from('db_simata.t_penilaian a')
    ->where('a.id_peg', $id_pegawai)
    ->where('a.jenjang_jabatan', $jenis_pengisian)
    ->where('a.flag_active', 1)
    ->get()->result_array();
    


    if($cekPenilaian){
        $this->db->where('id_peg', $id_pegawai)
        ->where('jenjang_jabatan', $jenis_pengisian)
        ->update('db_simata.t_penilaian', 
        ['res_kinerja' => $total_kinerja]);
    } else {
        $datapenilaian["id_peg"] = $id_pegawai;
        $datapenilaian["created_by"] = $this->general_library->getId();
        $datapenilaian["res_kinerja"] = $total_kinerja;
        $datapenilaian["jenjang_jabatan"] = $jenis_pengisian;
        $this->db->insert('db_simata.t_penilaian', $datapenilaian);
        
        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

    }
        // tutup kinerja 
                     //    assesment
                     $nilaiassesment = $this->getNilaiAssesment($id_pegawai); 
                     if($nilaiassesment){
                     $nilaiass = $nilaiassesment['nilai_assesment'];
                     } else {
                     $nilaiass = 0;
                     }
                     $total_nilai =  $nilaiass * 50 / 100;

                     $cekceass =  $this->db->select('*')
                         ->from('db_simata.t_penilaian_potensial a')
                         ->where('a.id_peg', $id_pegawai)
                         ->where('jenjang_jabatan', $jenis_pengisian)
                         ->where('a.nilai_assesment is not null')
                         ->where('a.flag_active', 1)
                         ->get()->row_array();

                     
                     if($cekceass){
                         $this->db->where('id_peg', $id_pegawai)
                         ->where('jenjang_jabatan', $jenis_pengisian)
                         ->update('db_simata.t_penilaian_potensial', 
                         ['nilai_assesment' => $nilaiass
                             ]);
                             $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
                     } else {

                         $dataInsert['id_peg']      = $id_pegawai;
                         $dataInsert['nilai_assesment']      = $nilaiass;
                         $dataInsert['jenjang_jabatan']      = $jenis_pengisian;
                         $this->db->insert('db_simata.t_penilaian_potensial', $dataInsert);
                         $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
                     }


                     $getAllNilaiPotensial =  $this->db->select('*')
                                 ->from('db_simata.t_penilaian a')
                                 ->where('a.id_peg', $id_pegawai)
                                 ->where('jenjang_jabatan', $jenis_pengisian)
                                 ->where('a.flag_active', 1)
                                 ->get()->result_array();

                     if($getAllNilaiPotensial){
                         foreach ($getAllNilaiPotensial as $rs2) {
                     
                             $total_potensial = $total_nilai + $rs2['res_potensial_rj'] + $rs2['res_potensial_lainnya'];
                         
                             $this->db->where('id_peg', $id_pegawai)
                             ->where('jenjang_jabatan', $jenis_pengisian)
                             ->update('db_simata.t_penilaian', 
                             ['res_potensial_total' => $total_potensial,
                             'res_potensial_cerdas' => $total_nilai
                             ]);
                                     
                         }
                     } else {
                         $dataInsert2['id_peg']      = $id_pegawai;
                         $dataInsert2['res_potensial_cerdas']      = $total_nilai;
                         $dataInsert2['res_potensial_total']      = $total_nilai;
                         $dataInsert2['jenjang_jabatan']      = $jenis_pengisian;
                         $this->db->insert('db_simata.t_penilaian', $dataInsert2);  
                     }
                     
                     //   tutup assesment
                     
                    // rekam jejak
                        $updateMasakerja = $this->updateMasakerja($id_pegawai);

                        // testing
                        $id_rekamjjk1 = $this->getPendidikanFormal($id_pegawai); 
                        $id_rekamjjk2 = $this->getPangkatGolPengawai($id_pegawai,$id,$jenis_pengisian);
                        $id_rekamjjk3 = $this->getMasaKerjaJabatan($id_pegawai,$id,$query[0]['nm_eselon'],$jenis_pengisian); 
                        $id_rekamjjk4 = $this->getDiklatPengawai($id_pegawai,$jenis_pengisian,$query[0]['nm_eselon'],$jenis_pengisian); 
                        $id_rekamjjk5 = $this->getJPKompetensi($id_pegawai); 
                        $id_rekamjjk6 = $this->getPenghargaan($id_pegawai); 
                        $id_rekamjjk7 = $this->getHukdisPengawai($id_pegawai); 
                            
                        $id_pertimbangan1 = $this->getPengalamanOrganisasiPengawai($id_pegawai);
                        // dd($id_pertimbangan1);
                        $id_pertimbangan2 = $query[0]['pertimbangan_pimpinan'];
                        $id_pertimbangan3 = $query[0]['id_kriteria_penilaian'];
                        

                    $skor1 =  $this->getSkor($id_rekamjjk1); 
                    $bobot1 = $this->getBobot($id_rekamjjk1); 
                    $total_rj1 = $skor1  * $bobot1 / 100;   
                        
                    $skor2 =  $this->getSkor($id_rekamjjk2); 
                    $bobot2 = $this->getBobot($id_rekamjjk2); 
                    $total_rj2 = $skor2  * $bobot2 / 100; 

                    $skor3 =  $this->getSkor($id_rekamjjk3); 
                    $bobot3 = $this->getBobot($id_rekamjjk3); 
                    $total_rj3 = $skor3  * $bobot3 / 100;   
                        
                    $skor4 =  $this->getSkor($id_rekamjjk4); 
                    $bobot4 = $this->getBobot($id_rekamjjk4); 
                    $total_rj4 = $skor4  * $bobot4 / 100; 

                    $skor5 =  $this->getSkor($id_rekamjjk5); 
                    $bobot5 = $this->getBobot($id_rekamjjk5); 
                    $total_rj5 = $skor5  * $bobot5 / 100;

                    $skor6 =  $this->getSkor($id_rekamjjk6); 
                    $bobot6 = $this->getBobot($id_rekamjjk6); 
                    $total_rj6 = $skor6  * $bobot6 / 100;

                    $skor7 =  $this->getSkor($id_rekamjjk7); 
                    $bobot7 = $this->getBobot($id_rekamjjk7); 
                    $total_rj7 = $skor7  * $bobot7 / 100;

                    $skor8 =  $this->getSkor($id_pertimbangan1); 
                    $bobot8 = $this->getBobot($id_pertimbangan1); 
                    $total_pertimbangan_lainnya1 = $skor8  * $bobot8 / 100;

                    $skor9 =  $this->getSkor($id_pertimbangan2); 
                    $bobot9 = $this->getBobot($id_pertimbangan2); 
                    $total_pertimbangan_lainnya2 = $skor9  * $bobot9 / 100;

                    $skor10 =  $this->getSkor($id_pertimbangan3); 
                    $bobot10 = $this->getBobot($id_pertimbangan3); 
                    $total_pertimbangan_lainnya3 = $skor10  * $bobot10 / 100;
                    
                    $total_rj = $total_rj1 + $total_rj2 + $total_rj3 + $total_rj4 + $total_rj5  + $total_rj6  + $total_rj7;
                    $total_pertimbangan_lainnya = $total_pertimbangan_lainnya1 + $total_pertimbangan_lainnya2 + $total_pertimbangan_lainnya3;
                        $data["id_peg"] = $id_pegawai;
                        $data["pendidikan_formal"] = $id_rekamjjk1;
                        $data["pangkat_gol"] = $id_rekamjjk2;
                        $data["masa_kerja_jabatan"] = $id_rekamjjk3;
                        $data["diklat"] = $id_rekamjjk4;
                        $data["kompetensi20_jp"] = $id_rekamjjk5;
                        $data["penghargaan"] = $id_rekamjjk6;
                        $data["riwayat_hukdis"] = $id_rekamjjk7;
                        $data["pengalaman_organisasi"] = $id_pertimbangan1;
                        $data["aspirasi_karir"] = $id_pertimbangan2;
                        $data["asn_ceria"] = $id_pertimbangan3;
                        $data["jenjang_jabatan"] = $jenis_pengisian;

                        

            $cekkrj =  $this->db->select('*')
                                    ->from('db_simata.t_penilaian_potensial a')
                                    ->where('a.id_peg', $id_pegawai)
                                    ->where('jenjang_jabatan', $jenis_pengisian)
                                    ->where('a.flag_active', 1)
                                    ->where('a.nilai_assesment is not null')
                                    ->get()->result_array();

            if($cekkrj){
                $this->db->where('id_peg', $id_pegawai)
                ->where('jenjang_jabatan', $jenis_pengisian)
                ->update('db_simata.t_penilaian_potensial', 
                ['pendidikan_formal' => $id_rekamjjk1,
                'pangkat_gol' => $id_rekamjjk2,
                'masa_kerja_jabatan' => $id_rekamjjk3,
                'diklat' => $id_rekamjjk4,
                'kompetensi20_jp' => $id_rekamjjk5,
                'penghargaan' => $id_rekamjjk6,
                'riwayat_hukdis' => $id_rekamjjk7,
                'pengalaman_organisasi' => $id_pertimbangan1,
                'aspirasi_karir' => $id_pertimbangan2,
                'asn_ceria' => $id_pertimbangan3,
                'jenjang_jabatan' => $jenis_pengisian]);
                    $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
                    } else {
                        $this->db->insert('db_simata.t_penilaian_potensial', $data);
                        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

                    }


                         $getAllNilaiPotensial =  $this->db->select('*')
                        ->from('db_simata.t_penilaian a')
                        ->where('a.id_peg', $id_pegawai)
                        ->where('a.jenjang_jabatan', $jenis_pengisian)
                        ->where('a.flag_active', 1)
                        ->get()->result_array();
            
                        if($getAllNilaiPotensial){

                            foreach ($getAllNilaiPotensial as $rs2) {
                            $total_potensial = $total_nilai + $total_rj + $total_pertimbangan_lainnya;
                            $this->db->where('id_peg', $id_pegawai)
                            ->where('jenjang_jabatan', $jenis_pengisian)
                            ->update('db_simata.t_penilaian', 
                            ['res_potensial_total' => $total_potensial,
                            'res_potensial_rj' => $total_rj,
                            'res_potensial_lainnya' => $total_pertimbangan_lainnya,
                            'jenjang_jabatan' => $jenis_pengisian]);
                                        
                            }
                        } else {
                            $dataInsert2['id_peg']      = $id_pegawai;
                            $dataInsert2['res_potensial_rj']      = $total_rj;
                            $dataInsert2['jenjang_jabatan']      = $jenis_pengisian;
                            $dataInsert2['res_potensial_total']      = $total_rj;
                            $dataInsert2['res_potensial_lainnya']      = $total_pertimbangan_lainnya;
                            $this->db->insert('db_simata.t_penilaian', $dataInsert2);  
                        }

                    // tutup rekam jejak
            }  
            
            $this->db->select('*, a.id_peg as id_pegawai, c.nama_jabatan as jabatan_sekarang,
            (select pertimbangan_pimpinan from db_simata.t_penilaian_pimpinan aa where aa.id_peg = a.id_peg and aa.flag_active = 1 limit 1) as pertimbangan_pimpinan,
            (select id_m_kriteria_penilaian from db_simata.t_penilaian_sejawat bb where bb.id_peg = a.id_peg and bb.flag_active = 1 limit 1) as id_kriteria_penilaian')
                           ->from('db_pegawai.pegawai a')
                           ->join('db_simata.t_penilaian b', 'a.id_peg = b.id_peg', 'left')
                           ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
                           ->join('db_pegawai.eselon h', 'c.eselon = h.nm_eselon')
                           ->where('a.id_m_status_pegawai', 1)
                           ->where('a.id_peg', $id_pegawai)
                           ->where('b.jenjang_jabatan', $jenis_pengisian)
                           ->order_by('c.eselon', 'asc')
                           ->group_by('a.id_peg');
            $query = $this->db->get()->result_array();

           return $query;
           }

    public function getDokumenPangkatForPensiun()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        // ->where('status', 2)
        ->order_by('tmtpangkat', 'desc')
        ->order_by('id', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegpangkat');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahCpns()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('ijazah_cpns', 1)
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahSP()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('ijazah_S_penyesuaian', 1)
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahP()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('ijazah_penyesuaian', 1)
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahTerakhir()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->order_by('tahunlulus', 'desc')
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

     public function getIjazahTerakhir2()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->order_by('tktpendidikan', 'desc')
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahS1D4()
    {
        $this->db->select('*')
        ->where('a.id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where_in('b.id_tktpendidikan', [6000,7000])
        ->where('flag_active', 1)
        ->join('db_pegawai.tktpendidikanb as b ', 'a.tktpendidikan = b.id_tktpendidikanb')
        ->from('db_pegawai.pegpendidikan as a');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahS1D4Admin($id_peg)
    {
        $this->db->select('*')
        ->where('a.id_pegawai', $id_peg)
        ->where_in('b.id_tktpendidikan', [6000,7000])
        ->where('flag_active', 1)
        ->join('db_pegawai.tktpendidikanb as b ', 'a.tktpendidikan = b.id_tktpendidikanb')
        ->from('db_pegawai.pegpendidikan as a');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function searchDataHukdisRingan(){
        $tahun = date('Y');
        $this->db->select('a.* ,MONTH(a.tglsurat) as bulan')
                    ->from('db_pegawai.pegdisiplin a')
                    //  ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                    // ->join('db_pegawai.hd c', 'a.hd = c.idk')
                    // ->join('db_pegawai.jhd d', 'a.jhd = d.id_jhd')
                    // ->join('db_pegawai.unitkerja e', 'b.skpd = e.id_unitkerja')
                    ->where('a.flag_active', 1)
                    ->where('YEAR(a.tglsurat)', $tahun)
                    ->where('a.status', 2)
                    ->where('a.hd', 10)
                    ->order_by('a.tglsurat', 'asc');

        $hukdis = $this->db->get()->result_array();
        $no = 1;

        $result['hukdis'][1]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][1]['bulan'] = 1;
        $result['hukdis'][1]['jumlah'] = 0;

        $result['hukdis'][2]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][2]['bulan'] = 2;
        $result['hukdis'][2]['jumlah'] = 0;

        $result['hukdis'][3]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][3]['bulan'] = 3;
        $result['hukdis'][3]['jumlah'] = 0;

        $result['hukdis'][4]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][4]['bulan'] = 4;
        $result['hukdis'][4]['jumlah'] = 0;

        $result['hukdis'][5]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][5]['bulan'] = 5;
        $result['hukdis'][5]['jumlah'] = 0;

        $result['hukdis'][6]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][6]['bulan'] = 6;
        $result['hukdis'][6]['jumlah'] = 0;

        $result['hukdis'][7]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][7]['bulan'] = 7;
        $result['hukdis'][7]['jumlah'] = 0;

        $result['hukdis'][8]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][8]['bulan'] = 8;
        $result['hukdis'][8]['jumlah'] = 0;

        $result['hukdis'][9]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][9]['bulan'] = 9;
        $result['hukdis'][9]['jumlah'] = 0;

        $result['hukdis'][10]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][10]['bulan'] = 10;
        $result['hukdis'][10]['jumlah'] = 0;

         $result['hukdis'][11]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][11]['bulan'] = 11;
        $result['hukdis'][11]['jumlah'] = 0;

        $result['hukdis'][12]['jenis_hukdis'] = 'Ringan';
        $result['hukdis'][12]['bulan'] = 12;
        $result['hukdis'][12]['jumlah'] = 0;

        foreach($hukdis as $hd){

        if($hd['bulan'] == 1 && $hd['hd'] == 10) {
        $result['hukdis'][1]['jumlah']++;
        } 

        if($hd['bulan'] == 2 && $hd['hd'] == 10) {
        $result['hukdis'][2]['jumlah']++;
        } 

        if($hd['bulan'] == 3 && $hd['hd'] == 10) {
        $result['hukdis'][3]['jumlah']++;
        } 

        if($hd['bulan'] == 4 && $hd['hd'] == 10) {
        $result['hukdis'][4]['jumlah']++;
        }

        if($hd['bulan'] == 5 && $hd['hd'] == 10) {
        $result['hukdis'][5]['jumlah']++;
        }

        if($hd['bulan'] == 6 && $hd['hd'] == 10) {
        $result['hukdis'][6]['jumlah']++;
        }

        if($hd['bulan'] == 7 && $hd['hd'] == 10) {
        $result['hukdis'][7]['jumlah']++;
        }

        if($hd['bulan'] == 8 && $hd['hd'] == 10) {
        $result['hukdis'][8]['jumlah']++;
        }

        if($hd['bulan'] == 9 && $hd['hd'] == 10) {
        $result['hukdis'][9]['jumlah']++;
        }

        if($hd['bulan'] == 10 && $hd['hd'] == 10) {
        $result['hukdis'][10]['jumlah']++;
        }

        if($hd['bulan'] == 11 && $hd['hd'] == 10) {
        $result['hukdis'][11]['jumlah']++;
        }

        if($hd['bulan'] == 12 && $hd['hd'] == 10) {
        $result['hukdis'][12]['jumlah']++;
        }
        }   

        return $result;
        }

        public function searchDataHukdisSedang(){
        // $tahun = date('Y');
        //     $this->db->select('count(a.id) as total, MONTH(a.tglsurat) as bulan')
        //             ->from('db_pegawai.pegdisiplin a')
        //             ->where('a.flag_active', 1)
        //             ->where('YEAR(a.tglsurat)', $tahun)
        //             ->where('a.status', 2)
        //             ->where('a.hd', 20)
        //             ->group_by(' MONTH(a.tglsurat)')
        //             ->order_by('a.tglsurat', 'asc');
        //     return $this->db->get()->result_array();

         $tahun = date('Y');
        $this->db->select('a.* ,MONTH(a.tglsurat) as bulan')
                    ->from('db_pegawai.pegdisiplin a')
                    //  ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                    // ->join('db_pegawai.hd c', 'a.hd = c.idk')
                    // ->join('db_pegawai.jhd d', 'a.jhd = d.id_jhd')
                    // ->join('db_pegawai.unitkerja e', 'b.skpd = e.id_unitkerja')
                    ->where('a.flag_active', 1)
                    ->where('YEAR(a.tglsurat)', $tahun)
                    ->where('a.status', 2)
                    ->where('a.hd', 20)
                    ->order_by('a.tglsurat', 'asc');

        $hukdis = $this->db->get()->result_array();
        $no = 1;

        $result['hukdis'][1]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][1]['bulan'] = 1;
        $result['hukdis'][1]['jumlah'] = 0;

        $result['hukdis'][2]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][2]['bulan'] = 2;
        $result['hukdis'][2]['jumlah'] = 0;

        $result['hukdis'][3]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][3]['bulan'] = 3;
        $result['hukdis'][3]['jumlah'] = 0;

        $result['hukdis'][4]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][4]['bulan'] = 4;
        $result['hukdis'][4]['jumlah'] = 0;

        $result['hukdis'][5]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][5]['bulan'] = 5;
        $result['hukdis'][5]['jumlah'] = 0;

        $result['hukdis'][6]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][6]['bulan'] = 6;
        $result['hukdis'][6]['jumlah'] = 0;

        $result['hukdis'][7]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][7]['bulan'] = 7;
        $result['hukdis'][7]['jumlah'] = 0;

        $result['hukdis'][8]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][8]['bulan'] = 8;
        $result['hukdis'][8]['jumlah'] = 0;

        $result['hukdis'][9]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][9]['bulan'] = 9;
        $result['hukdis'][9]['jumlah'] = 0;

        $result['hukdis'][10]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][10]['bulan'] = 10;
        $result['hukdis'][10]['jumlah'] = 0;

         $result['hukdis'][11]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][11]['bulan'] = 11;
        $result['hukdis'][11]['jumlah'] = 0;

        $result['hukdis'][12]['jenis_hukdis'] = 'Sedang';
        $result['hukdis'][12]['bulan'] = 12;
        $result['hukdis'][12]['jumlah'] = 0;

        foreach($hukdis as $hd){

        if($hd['bulan'] == 1 && $hd['hd'] == 20) {
        $result['hukdis'][1]['jumlah']++;
        } 

        if($hd['bulan'] == 2 && $hd['hd'] == 20) {
        $result['hukdis'][2]['jumlah']++;
        } 

        if($hd['bulan'] == 3 && $hd['hd'] == 20) {
        $result['hukdis'][3]['jumlah']++;
        } 

        if($hd['bulan'] == 4 && $hd['hd'] == 20) {
        $result['hukdis'][4]['jumlah']++;
        }

        if($hd['bulan'] == 5 && $hd['hd'] == 20) {
        $result['hukdis'][5]['jumlah']++;
        }

        if($hd['bulan'] == 6 && $hd['hd'] == 20) {
        $result['hukdis'][6]['jumlah']++;
        }

        if($hd['bulan'] == 7 && $hd['hd'] == 20) {
        $result['hukdis'][7]['jumlah']++;
        }

        if($hd['bulan'] == 8 && $hd['hd'] == 20) {
        $result['hukdis'][8]['jumlah']++;
        }

        if($hd['bulan'] == 9 && $hd['hd'] == 20) {
        $result['hukdis'][9]['jumlah']++;
        }

        if($hd['bulan'] == 10 && $hd['hd'] == 20) {
        $result['hukdis'][10]['jumlah']++;
        }

        if($hd['bulan'] == 11 && $hd['hd'] == 20) {
        $result['hukdis'][11]['jumlah']++;
        }

        if($hd['bulan'] == 12 && $hd['hd'] == 20) {
        $result['hukdis'][12]['jumlah']++;
        }
        }   

        return $result;

        }

        public function searchDataHukdisBerat(){
        $tahun = date('Y');
        $this->db->select('a.* ,MONTH(a.tglsurat) as bulan')
                    ->from('db_pegawai.pegdisiplin a')
                    //  ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                    // ->join('db_pegawai.hd c', 'a.hd = c.idk')
                    // ->join('db_pegawai.jhd d', 'a.jhd = d.id_jhd')
                    // ->join('db_pegawai.unitkerja e', 'b.skpd = e.id_unitkerja')
                    ->where('a.flag_active', 1)
                    ->where('YEAR(a.tglsurat)', $tahun)
                    ->where('a.status', 2)
                    ->where('a.hd', 30)
                    ->order_by('a.tglsurat', 'asc');

        $hukdis = $this->db->get()->result_array();
        $no = 1;

        $result['hukdis'][1]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][1]['bulan'] = 0;
        $result['hukdis'][1]['jumlah'] = 0;


        $result['hukdis'][2]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][2]['bulan'] = 2;
        $result['hukdis'][2]['jumlah'] = 0;

        $result['hukdis'][3]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][3]['bulan'] = 3;
        $result['hukdis'][3]['jumlah'] = 0;

        $result['hukdis'][4]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][4]['bulan'] = 4;
        $result['hukdis'][4]['jumlah'] = 0;

        $result['hukdis'][5]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][5]['bulan'] = 5;
        $result['hukdis'][5]['jumlah'] = 0;

        $result['hukdis'][6]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][6]['bulan'] = 6;
        $result['hukdis'][6]['jumlah'] = 0;

        $result['hukdis'][7]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][7]['bulan'] = 7;
        $result['hukdis'][7]['jumlah'] = 0;

        $result['hukdis'][8]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][8]['bulan'] = 8;
        $result['hukdis'][8]['jumlah'] = 0;

        $result['hukdis'][9]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][9]['bulan'] = 9;
        $result['hukdis'][9]['jumlah'] = 0;

         $result['hukdis'][10]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][10]['bulan'] = 10;
        $result['hukdis'][10]['jumlah'] = 0;

         $result['hukdis'][11]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][11]['bulan'] = 11;
        $result['hukdis'][11]['jumlah'] = 0;

        $result['hukdis'][12]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][12]['bulan'] = 12;
        $result['hukdis'][12]['jumlah'] = 0;

        foreach($hukdis as $hd){

        if($hd['bulan'] == 1 && $hd['hd'] == 30) {
        $result['hukdis'][1]['jumlah']++;
        } 

        if($hd['bulan'] == 2 && $hd['hd'] == 30) {
        $result['hukdis'][2]['jumlah']++;
        } 

        if($hd['bulan'] == 3 && $hd['hd'] == 30) {
        $result['hukdis'][3]['jumlah']++;
        } 

        if($hd['bulan'] == 4 && $hd['hd'] == 30) {
        $result['hukdis'][4]['jumlah']++;
        }

        if($hd['bulan'] == 5 && $hd['hd'] == 30) {
        $result['hukdis'][5]['jumlah']++;
        }

        if($hd['bulan'] == 6 && $hd['hd'] == 30) {
        $result['hukdis'][6]['jumlah']++;
        }

        if($hd['bulan'] == 7 && $hd['hd'] == 30) {
        $result['hukdis'][7]['jumlah']++;
        }

        if($hd['bulan'] == 8 && $hd['hd'] == 30) {
        $result['hukdis'][8]['jumlah']++;
        }

        if($hd['bulan'] == 9 && $hd['hd'] == 30) {
        $result['hukdis'][9]['jumlah']++;
        }

        if($hd['bulan'] == 10 && $hd['hd'] == 30) {
        $result['hukdis'][10]['jumlah']++;
        }

        if($hd['bulan'] == 11 && $hd['hd'] == 30) {
        $result['hukdis'][11]['jumlah']++;
        }

        if($hd['bulan'] == 12 && $hd['hd'] == 30) {
        $result['hukdis'][12]['jumlah']++;
        }
        }   
        return $result;
    }

     public function searchDataHukdisBeratYear(){
        $tahun = date('Y');
          $tahunlalu = date('Y')-1;
        $this->db->select('a.* ,YEAR(a.tglsurat) as tahun')
                    ->from('db_pegawai.pegdisiplin a')
                     ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                    ->join('db_pegawai.hd c', 'a.hd = c.idk')
                    ->join('db_pegawai.jhd d', 'a.jhd = d.id_jhd')
                    ->join('db_pegawai.unitkerja e', 'b.skpd = e.id_unitkerja')
                    ->where('a.flag_active', 1)
                    ->where_in('YEAR(a.tglsurat)', [$tahun,$tahunlalu])
                    ->where('a.status', 2)
                    ->where('a.hd', 30)
                    ->order_by('a.tglsurat', 'asc');

        $hukdis = $this->db->get()->result_array();
        $no = 1;

        $result['hukdis'][1]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][1]['tahun'] = $tahunlalu;
        $result['hukdis'][1]['jumlah'] = 0;

        $result['hukdis'][2]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][2]['tahun'] = $tahun;
        $result['hukdis'][2]['jumlah'] = 0;

      

        foreach($hukdis as $hd){
        if($hd['tahun'] == $tahunlalu && $hd['hd'] == 30) {
        $result['hukdis'][1]['jumlah']++;
        } 
       if($hd['tahun'] == $tahun && $hd['hd'] == 30) {
        $result['hukdis'][2]['jumlah']++;
        } 
        } 
        return $result;
    }

     public function searchDataHukdisSedangYear(){
        $tahun = date('Y');
          $tahunlalu = date('Y')-1;
        $this->db->select('a.* ,YEAR(a.tglsurat) as tahun')
                    ->from('db_pegawai.pegdisiplin a')
                     ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                    ->join('db_pegawai.hd c', 'a.hd = c.idk')
                    ->join('db_pegawai.jhd d', 'a.jhd = d.id_jhd')
                    ->join('db_pegawai.unitkerja e', 'b.skpd = e.id_unitkerja')
                    ->where('a.flag_active', 1)
                    ->where_in('YEAR(a.tglsurat)', [$tahun,$tahunlalu])
                    ->where('a.status', 2)
                    ->where('a.hd', 20)
                    ->order_by('a.tglsurat', 'asc');

        $hukdis = $this->db->get()->result_array();
        $no = 1;

        $result['hukdis'][1]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][1]['tahun'] = $tahunlalu;
        $result['hukdis'][1]['jumlah'] = 0;

        $result['hukdis'][2]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][2]['tahun'] = $tahun;
        $result['hukdis'][2]['jumlah'] = 0;

      

        foreach($hukdis as $hd){
        if($hd['tahun'] == $tahunlalu && $hd['hd'] == 20) {
        $result['hukdis'][1]['jumlah']++;
        } 
       if($hd['tahun'] == $tahun && $hd['hd'] == 20) {
        $result['hukdis'][2]['jumlah']++;
        } 
        } 
        return $result;
    }

    public function searchDataHukdisRinganYear(){
        $tahun = date('Y');
          $tahunlalu = date('Y')-1;
        $this->db->select('a.* ,YEAR(a.tglsurat) as tahun')
                    ->from('db_pegawai.pegdisiplin a')
                     ->join('db_pegawai.pegawai b', 'a.id_pegawai = b.id_peg')
                    ->join('db_pegawai.hd c', 'a.hd = c.idk')
                    ->join('db_pegawai.jhd d', 'a.jhd = d.id_jhd')
                    ->join('db_pegawai.unitkerja e', 'b.skpd = e.id_unitkerja')
                    ->where('a.flag_active', 1)
                    ->where_in('YEAR(a.tglsurat)', [$tahun,$tahunlalu])
                    ->where('a.status', 2)
                    ->where('a.hd', 10)
                    ->order_by('a.tglsurat', 'asc');

        $hukdis = $this->db->get()->result_array();
        $no = 1;

        $result['hukdis'][1]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][1]['tahun'] = $tahunlalu;
        $result['hukdis'][1]['jumlah'] = 0;

        $result['hukdis'][2]['jenis_hukdis'] = 'Berat';
        $result['hukdis'][2]['tahun'] = $tahun;
        $result['hukdis'][2]['jumlah'] = 0;

      

        foreach($hukdis as $hd){
        if($hd['tahun'] == $tahunlalu && $hd['hd'] == 10) {
        $result['hukdis'][1]['jumlah']++;
        } 
       if($hd['tahun'] == $tahun && $hd['hd'] == 10) {
        $result['hukdis'][2]['jumlah']++;
        } 
        } 
        return $result;
    }

    

    public function getCutiCltn()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('jeniscuti', 50)
        ->order_by('tglmulai', 'desc')
        ->from('db_pegawai.pegcuti');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getCutiCltnAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->where('jeniscuti', 50)
        ->order_by('tglmulai', 'desc')
        ->from('db_pegawai.pegcuti');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getMlayanan($id_m_layanan)
    {
        $this->db->select('*')
        ->where('id', $id_m_layanan)
        ->from('m_layanan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahCpnsAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->where('ijazah_cpns', 1)
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahTerakhirAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->order_by('tahunlulus', 'desc')
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }
     public function getIjazahTerakhir2Admin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->order_by('tktpendidikan', 'desc')
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }


    public function getIjazahSPAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->where('ijazah_s_penyesuaian', 1)
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getIjazahPAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->where('ijazah_penyesuaian', 1)
        ->from('db_pegawai.pegpendidikan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenJabatanForLayanan()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('jenisjabatan', 10)
        ->where('status !=', 3)
        ->order_by('tmtjabatan', 'desc')
        ->order_by('id', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegjabatan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenJabatanFungsionalForLayanan()
    {
        $this->db->select('*')
        ->from('db_pegawai.pegjabatan as a')
        ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('a.flag_active', 1)
        ->where('a.jenisjabatan', 10)
        ->where('b.jenis_jabatan', "JFT")
        ->where('a.statusjabatan', 1)
        ->order_by('a.tmtjabatan', 'desc')
        ->order_by('id', 'desc')
        ->limit(1);
       
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenJabatanFungsionalPertamaForLayanan()
    {
        $this->db->select('*')
        ->from('db_pegawai.pegjabatan as a')
        ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('a.flag_active', 1)
        ->where('a.jenisjabatan', 10)
        ->where('b.jenis_jabatan', "JFT")
        ->order_by('a.tmtjabatan', 'asc')
        ->limit(1);
       
        $query = $this->db->get()->row_array();
        if(!$query){
         $this->db->select('*')
        ->from('db_pegawai.pegarsip as a')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('a.flag_active', 1)
        ->where('a.id_dokumen', 108)
        ->limit(1);
        $query = $this->db->get()->row_array();
        }
        return $query;  
    }

    public function getDokumenJabatanFungsionalPertamaForLayananAdmin($id_peg)
    {
        $this->db->select('*')
        ->from('db_pegawai.pegjabatan as a')
        ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
        ->where('id_pegawai', $id_peg)
        ->where('a.flag_active', 1)
        ->where('a.jenisjabatan', 10)
        ->where('b.jenis_jabatan', "JFT")
        ->order_by('a.tmtjabatan', 'asc')
        ->limit(1);
        $query = $this->db->get()->row_array();
        if(!$query){
       
         $this->db->select('*')
        ->from('db_pegawai.pegarsip as a')
        ->where('id_pegawai', $id_peg)
        ->where('a.flag_active', 1)
        ->where('a.id_dokumen', 108)
        ->limit(1);
         $query = $this->db->get()->row_array();
        }
        return $query;  
    }

    public function getDokumenJabatanFungsionalForLayananAdmin($id_peg)
    {
        $this->db->select('*')
        ->from('db_pegawai.pegjabatan as a')
        ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
        ->where('id_pegawai', $id_peg)
        ->where('a.flag_active', 1)
        ->where('a.jenisjabatan', 10)
        ->where('b.jenis_jabatan', "JFT")
        ->where('a.statusjabatan', 1)
        ->order_by('a.tmtjabatan', 'desc')
        ->order_by('id', 'desc')
        ->limit(1);
       
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenJabatanTerakhirForLayananAdmin($id_peg)
    {
        $this->db->select('*')
        ->from('db_pegawai.pegjabatan as a')
        ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
        ->where('id_pegawai', $id_peg)
        ->where('a.flag_active', 1)
        ->where('a.jenisjabatan', 10)
         ->where('a.status !=', 3)
        ->order_by('a.tmtjabatan', 'desc')
        ->order_by('id', 'desc')
        ->limit(1);
       
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenPangkatForPensiunAdmin($id_peg)
    {
        $this->db->select('a.*, b.nm_pangkat')
        ->where('a.id_pegawai', $id_peg)
        ->where('a.flag_active', 1)
        ->where('a.status !=', 3)
        ->order_by('a.tmtpangkat', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegpangkat a')
        ->join('db_pegawai.pangkat b', 'a.pangkat = b.id_pangkat');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenGajiBerkala($id_peg)
    {
        $this->db->select('a.*')
        ->where('a.id_pegawai', $id_peg)
        ->where('a.flag_active', 1)
        ->where('a.status !=', 3)
        ->order_by('a.tmtgajiberkala', 'desc')
        ->limit(1)
        ->from('db_pegawai.peggajiberkala a');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenJabatanForPensiun()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->order_by('tmtjabatan', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegjabatan');
        $query = $this->db->get()->row_array();
        return $query;  
    }



    public function getDokumenJabatanForPensiunAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        // ->where('status', 2)
        ->order_by('tmtjabatan', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegjabatan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenAkteNikahForPensiun()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->where_in('hubkel', [20,30])
        ->order_by('created_date', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegkeluarga');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenAkteAnakForPensiun()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->where_in('hubkel', [40])
        ->order_by('tgllahir', 'asc')
        ->limit(1)
        ->from('db_pegawai.pegkeluarga');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenAkteNikahForPensiunAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->where_in('hubkel', [20,30])
        ->order_by('created_date', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegkeluarga');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    function getSearchPegawai($id)
{        
    $this->db->select('a.*,b.id as id_m_user');
    $this->db->where('a.skpd', $id);
    $this->db->join('m_user b', 'a.nipbaru_ws = b.username');
    $this->db->where('b.flag_active', 1);

    // $this->db->order_by('id', 'asc');
    $fetched_records = $this->db->get('db_pegawai.pegawai as a');
    $datajd = $fetched_records->result_array();
    //  dd($datajd)
    $data = array();
    foreach ($datajd as $jd) {
        $data[] = array("id" => $jd['id_m_user'], "nama" => getNamaPegawaiFull($jd));
    }
    return $data;
}

    public function automationJabatanFungsional(){
        $jabatan_siladen = $this->db->select('*')
                                    ->from('db_pegawai.jabatannew a')
                                    ->where('a.jenis_jabatan', 'JFT')
                                    ->where('a.id_jabatan_siasn IS NOT NULL')
                                    ->get()->result_array();

        $list_jabatan_siladen = null;
        foreach($jabatan_siladen as $jsil){
            $list_jabatan_siladen[$jsil['nama_jabatan']] = $jsil;
        }

        $jabatan_siasn = $this->db->select('*')
                                ->from('db_siasn.m_ref_jabatan_fungsional')
                                ->get()->result_array();

        foreach($jabatan_siasn as $jsia){
            if(!isset($list_jabatan_siladen[$jsia['nama']])){
                $kelas_jabatan = "7";

                $explode_nama_jabatan = explode(" ", $jsia['nama']);
                $kategori = $explode_nama_jabatan[count($explode_nama_jabatan)-1];

                switch($kategori){
                    case "Pertama":
                        $kelas_jabatan = "8";
                        break;
                    case "Muda":
                        $kelas_jabatan = "9";
                        break;
                    case "Madya":
                        $kelas_jabatan = "10";
                        break;
                    case "Utama":
                        $kelas_jabatan = "11";
                        break;
                    case "Penyelia":
                        $kelas_jabatan = "8";
                        break;
                    case "Terampil":
                        $kelas_jabatan = "6";
                        break;
                    case "Pelaksana":
                        $kelas_jabatan = "7";
                        break;
                    default:
                        $kelas_jabatan = "6";
                }
                $data = [
                    'id_jabatanpeg' => $jsia['id'],
                    'id_unitkerja' => "9999000",
                    'id_jabatan_siasn' => $jsia['id'],
                    'nama_jabatan' => $jsia['nama'],
                    'nama_jabatan_pendek' => $jsia['nama'],
                    'jenis_jabatan' => 'JFT',
                    'eselon' => 'Non Eselon',
                    'kepalaskpd' => '0',
                    'prestasi_kerja' => '0',
                    'beban_kerja' => '0',
                    'kondisi_kerja' => '0',
                    'kelas_jabatan' => $kelas_jabatan,
                    'flag_uptd' => 0,
                    'flag_from_siasn' => 1,
                ];
                // if($kategori == "Pertama"){
                //     dd($data);
                // }
                $this->db->insert('db_pegawai.jabatannew', $data);
                echo $jsia['nama'].'<br>';
            }
        }
    }

    public function verifDokumenPdm($id, $status){
        $rs['code'] = 0;        
        $rs['message'] = 'OK';

        $this->db->trans_begin();

       


        $tabel = $this->input->post('tabel');
        $id_peg = $this->input->post('id_pegawai');
        $data_verif['status'] = $status;
        $data_verif['keterangan'] = $this->input->post('keterangan');
            
        
   


        $this->db->where('id', $id)
            ->update($tabel, $data_verif);
        
        // insert bidik disini

        if($tabel == "db_pegawai.pegjabatan"){
            $this->updateJabatan($id_peg);
        }

        if($tabel == "db_pegawai.pegpangkat"){
            $this->updatePangkat($id_peg);
        }

        if($tabel == "db_pegawai.peggajiberkala"){
            $this->updateBerkala($id_peg);
        }

        if($tabel == "db_pegawai.pegdiklat"){
            // dd(1);
             $bangkom = $this->db->select('a.nipbaru_ws,b.*')
                        ->from('db_pegawai.pegawai a')
                        ->join('db_pegawai.pegdiklat b', 'a.id_peg = b.id_pegawai')
                        ->where('b.flag_active', 1)
                        ->where('b.id', $id)
                        ->get()->row_array();
            $mydate = $bangkom['tglsttpp'];
            $timestamp = strtotime($mydate);
            $tahun = date("Y", $timestamp);
            $bulan = date("m", $timestamp);
                    if($tahun >= '2026'){
                    // $this->general->cronCheckBangkom($bulan,$tahun, $bangkom['nipbaru_ws']);
                    $this->general->cronCheckDataBangkom($bangkom['nipbaru_ws']);
                    $this->general->logCron('cronCheckDataBangkom');
                    }
         }

        

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $rs['code'] = 1;        
            $rs['message'] = 'Terjadi Kesalahan';
        }else{
            $this->db->trans_commit();
        }

        $eselonPeg = $this->general_library->getEselonPegawai($id_peg);  
        if($eselonPeg['eselon'] == "III A" || $eselonPeg['eselon'] == "III B"){
            $id = 1;
            $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,3,$id);
            $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,2,$id);
        } else if($eselonPeg['eselon'] == "II A" || $eselonPeg['eselon'] == "II B") {
            $id = 2;
            $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,3,$id);
        } else if($eselonPeg['eselon'] == "IV A" || $eselonPeg['eselon'] == "IV B") {
        $id = 3;
            $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,2,$id);
            $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,1,$id);
        } else {
            $id = 4;
            $this->simata->getPegawaiPenilaianPotensialPerPegawai($id_peg,1,$id);
        }
        
        return $rs;
    }

    public function getDataAtasanPegawai($nip){
        // $pegawai = $this->db->select('a.id, b.gelar1, b.nipbaru_ws, b.nama, b.gelar2, c.nm_unitkerja, e.nm_pangkat, 
        // a.id_m_bidang, c.id_unitkerja, c.id_unitkerjamaster, f.nama_bidang, a.id_m_sub_bidang,
        // (SELECT aa.nm_jabatan FROM db_pegawai.pegjabatan aa WHERE b.id_peg = aa.id_pegawai ORDER BY aa.tmtjabatan DESC LIMIT 1) as nama_jabatan')
        //                     ->from('m_user a')
        //                     ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
        //                     ->join('db_pegawai.unitkerja c', 'b.skpd = c.id_unitkerja')
        //                     // ->join('db_pegawai.jabatan d', 'b.jabatan = d.id_jabatanpeg', 'left')
        //                     ->join('db_pegawai.pangkat e', 'b.pangkat = e.id_pangkat')
        //                     ->join('m_bidang f', 'a.id_m_bidang = f.id', 'left')
        //                     ->where('a.flag_active', 1)
        //                     ->where('id_m_status_pegawai', 1)
        //                     ->where('a.id',$this->general_library->getId())
        //                     ->get()->row_array();

        $pegawai = $this->db->select('c.id_asisten_grouping,a.id, b.gelar1, b.nipbaru_ws, b.nama, b.gelar2, c.nm_unitkerja, e.nm_pangkat, d.jenis_jabatan, d.flag_uptd,
        a.id_m_bidang, c.id_unitkerja, c.id_unitkerjamaster, f.nama_bidang, g.nama_sub_bidang, a.id_m_sub_bidang, d.nama_jabatan, d.kepalaskpd, f.id_eselon')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->join('db_pegawai.unitkerja c', 'b.skpd = c.id_unitkerja')
                            ->join('db_pegawai.jabatan d', 'b.jabatan = d.id_jabatanpeg', 'left')
                            ->join('db_pegawai.pangkat e', 'b.pangkat = e.id_pangkat')
                            ->join('db_pegawai.eselon f', 'd.eselon = f.nm_eselon')
                            ->join('m_bidang f', 'a.id_m_bidang = f.id', 'left')
                            ->join('m_sub_bidang g', 'g.id = a.id_m_sub_bidang', 'left')
                            ->where('a.flag_active', 1)
                            ->where('id_m_status_pegawai', 1)
                            ->where('b.nipbaru_ws', $nip)
                            ->get()->row_array();
        
        $data_atasan = $this->kinerja->getAtasanPegawai($pegawai);
        // dd($data_atasan);
        $kepala_pd = $data_atasan['kepala'];
        $atasan_pegawai = $data_atasan['atasan'];
        
        

        return $atasan_pegawai;
    }

    public function getPltPlh()
    {
        $this->db->select('*, a.id as id_pltplh')
        ->from('db_efort.t_plt_plh as a')
        ->join('db_efort.m_user b', 'a.id_m_user  = b.id')
        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
        ->join('db_pegawai.unitkerja d', 'a.id_unitkerja = d.id_unitkerja')
        ->join('db_pegawai.jabatan e', 'a.id_jabatan = e.id_jabatanpeg')
        ->where('a.flag_active', 1)
        ->order_by('a.id', 'desc');
     
        return $this->db->get()->result_array(); 
    }

    public function loadDataPltPlhById($id)
    {
        $this->db->select('*, a.id as id_pltplh, a.id_jabatan as id_jabatan_plt_plh')
        ->from('db_efort.t_plt_plh as a')
        ->join('db_efort.m_user b', 'a.id_m_user  = b.id')
        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
        ->join('db_pegawai.unitkerja d', 'a.id_unitkerja = d.id_unitkerja')
        ->join('db_pegawai.jabatan e', 'a.id_jabatan = e.id_jabatanpeg')
        ->where('a.flag_active', 1)
        ->where('a.id', $id);
     
        return $this->db->get()->row_array(); 
    }

    function getNamaJabatanStruktural(){
        $this->db->select('*, CONCAT(a.nama_jabatan," | ",b.nm_unitkerja) as jabatan')
        ->join('db_pegawai.unitkerja b', 'a.id_unitkerja = b.id_unitkerja')
        ->where_not_in('id_jabatanpeg', ['0000005J001','0000005J002'])
        ->where('flag_active', 1)
        ->where('jenis_jabatan', 'Struktural')
        ->group_by('a.id_jabatanpeg')
        ->order_by('a.eselon')
        ->from('db_pegawai.jabatan a');
        return $this->db->get()->result_array(); 
    }

    function getNamaJabatanAll(){
        $this->db->select('*, CONCAT(a.nama_jabatan," | ",b.nm_unitkerja) as jabatan')
        ->join('db_pegawai.unitkerja b', 'a.id_unitkerja = b.id_unitkerja')
        ->where_not_in('id_jabatanpeg', ['0000005J001','0000005J002'])
        ->where('flag_active', 1)
        // ->where('jenis_jabatan', 'Struktural')
        ->group_by('a.id_jabatanpeg')
        ->order_by('a.eselon')
        ->from('db_pegawai.jabatan a');
        return $this->db->get()->result_array(); 
    }

    function getUnitKerja(){
        $this->db->select('*')
        ->where_not_in('id_unitkerja', [5])
        ->from('db_pegawai.unitkerja a');
        return $this->db->get()->result_array(); 
    }

    function getUnitKerjaSekolah(){
        $this->db->select('*')
        ->where_not_in('id_unitkerja', [5])
        ->where_in('id_unitkerjamaster', [8000000,8010000,8020000])
        ->from('db_pegawai.unitkerja a');
        return $this->db->get()->result_array(); 
    }

    public function submitEditPltPlh($id){
        $this->db->trans_begin();

        if($this->input->post('pltplh_jabatan_edit')){

        $jabatan = explode(",", $this->input->post('pltplh_jabatan_edit'));
        $id_jabatan = $jabatan[0];
        $id_unitkerja = $jabatan[1];

        
            $dataEdit['jenis']     = $this->input->post('pltplh_jenis_edit');
            $dataEdit['id_unitkerja']     = $id_unitkerja;
            $dataEdit['id_jabatan']     = $id_jabatan;
            $dataEdit['tanggal_mulai']     = $this->input->post('pltplh_tgl_mulai_edit');
            $dataEdit['tanggal_akhir']     = $this->input->post('pltplh_tgl_akhir_edit');
            $dataEdit['presentasi_tpp']     = $this->input->post('pltplh_presentasi_tpp_edit');
            $dataEdit['flag_use_bpjs']     = $this->input->post('pltplh_bpjs_edit');
            // $dataEdit['id_m_user']     = $this->input->post('pltplh_id_m_user_edit');
            // dd($dataEdit);

            $this->db->where('id', $id)
                    ->update('t_plt_plh', $dataEdit);

            // $result = $this->db->insert('db_efort.t_plt_plh', $dataEdit);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        } else {
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        }
        
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }

        return $res;
        
	}

    public function submitPltPlh()
	{

        $this->db->trans_begin();

        if($this->input->post('pltplh_jabatan')){

        $jabatan = explode(",", $this->input->post('pltplh_jabatan'));
        $id_jabatan = $jabatan[0];
        $id_unitkerja = $jabatan[1];

        
            $dataInsert['jenis']     = $this->input->post('pltplh_jenis');
            $dataInsert['id_unitkerja']     = $id_unitkerja;
            $dataInsert['id_jabatan']     = $id_jabatan;
            $dataInsert['tanggal_mulai']     = $this->input->post('pltplh_tgl_mulai');
            $dataInsert['tanggal_akhir']     = $this->input->post('pltplh_tgl_akhir');
            $dataInsert['presentasi_tpp']     = $this->input->post('pltplh_presentasi_tpp');
            $dataInsert['flag_use_bpjs']     = $this->input->post('pltplh_bpjs');
            $dataInsert['id_m_user']     = $this->input->post('pltplh_id_m_user');
            
            $result = $this->db->insert('db_efort.t_plt_plh', $dataInsert);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        } else {
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        }
        
		
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $res = array('msg' => 'Data gagal disimpan', 'success' => false);
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}


    public function searchRekapVerifPeninjauanAbsensi($data){
        $result = null;
        $tanggal = explodeRangeDateNew($data['tanggal']);
      
            $this->db->select('b.nama, (select count(a.id) from db_efort.t_peninjauan_absensi as aa where a.id_m_user_verif = aa.id_m_user_verif limit 1) as total_verif ')
                    ->from('db_efort.t_peninjauan_absensi a')
                    ->join('db_efort.m_user b', 'a.id_m_user_verif = b.id')
                    ->where('a.flag_active', 1)
                    // ->where('a.status', 2)
                    ->where('a.id_m_user_verif !=', 0)
                    ->group_by('a.id_m_user_verif')
                    ->order_by('total_verif','desc');
            if(!isset($data['all'])){
                $this->db->where('DATE(a.tanggal_absensi) >=', $tanggal[0])
                            ->where('DATE(a.tanggal_absensi) <=', $tanggal[1]);
            }

            $dataresult = $this->db->get()->result_array();

           
        return $dataresult;
    }

  


    public function getPersyaratanLayanan()
    {
        $this->db->select('*')
        ->from('db_siladen.m_dokumen_layanan');
        return $this->db->get()->result_array(); 
    }


    public function getDokumenForLayananPangkat($table,$tahun)
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->order_by('id', 'desc')
        ->from($table);

        if($table == "db_pegawai.pegskp"){
            $this->db->where('tahun', $tahun); 
        }
        $query = $this->db->get()->row_array();
        return $query;  

    }

    public function getDokumenForLayananPangkatAdmin($table,$tahun,$id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        // ->where('status', 2)
        ->order_by('id', 'desc')
        ->from($table);

        if($table == "db_pegawai.pegskp"){
            $this->db->where('tahun', $tahun); 
        }
        $query = $this->db->get()->row_array();
        return $query;  

    }


    function getRiwayatLayanan($id){
        $this->db->select('*, a.created_date as tanggal_usul, a.id as id_t_layanan')
                       ->from('t_layanan a')
                       ->where('a.id_m_user', $this->general_library->getId())
                       ->where('a.id_m_layanan', $id)
                       ->where('a.flag_active', 1)
                       ->order_by('a.id','desc');

                        if($id == 6 || $id == 7 || $id == 8 || $id == 9 ){
                         $this->db->join('m_status_layanan_pangkat b', 'a.status = b.status_id','left');
                        }
                        if($id == 12 || $id == 13 || $id == 14 || $id == 15 || $id == 16 || $id == 30){
                         $this->db->join('m_status_layanan_fungsional b', 'a.status = b.id','left');
                        }
                       $query = $this->db->get()->result_array();
                       return $query;
   }


   public function insertUsulLayananNew($id_m_layanan){
    $res['code'] = 0;
    $res['message'] = 'ok';
    $res['data'] = null;
    $this->db->trans_begin();

    $cek =  $this->db->select('*')
    ->from('t_layanan a')
    ->where('a.id_m_user', $this->general_library->getId())
    ->where('a.flag_active', 1)
    ->where('a.id_m_layanan', $id_m_layanan)
    ->where('a.status', 0)
    ->get()->result_array();

    if($cek){
        $res = array('msg' => 'Masih ada usul layanan yang belum disetujui', 'success' => false);
    } else {
        $dataUsul['id_m_user']      = $this->general_library->getId();
        $dataUsul['created_by']      = $this->general_library->getId();
        $dataUsul['id_m_layanan']      = $id_m_layanan;
        $this->db->insert('db_efort.t_layanan', $dataUsul);
        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
    }

    if ($this->db->trans_status() === FALSE)
    {
            $this->db->trans_rollback();
    }
    else
    {
            $this->db->trans_commit();
    }
    return $res;

   
}

public function searchPengajuanLayanan($id_m_layanan){
    $data = $this->input->post();
   
    $this->db->select('*, a.keterangan as ket_layanan, e.nama as verifikator, a.status as status_layanan, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan,
     (select aa.nama from m_user as aa where a.id_m_user_verif = aa.id limit 1) as verifikator')
            ->from('t_layanan a')
            ->join('m_user d', 'a.id_m_user = d.id')
            ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
            ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
            ->join('m_layanan g', 'a.id_m_layanan = g.id')
            
            ->where('a.flag_active', 1)
            ->order_by('a.created_date', 'desc');

            // if($this->general_library->isAdminAplikasi()){
            //     $this->db->where_in('a.id_m_layanan', [1,6,7]);
            //     $this->db->join('db_pegawai.pegpangkat g', 'g.id = a.reference_id_dok','left');
            // } else 
            if($id_m_layanan == 6 || $id_m_layanan == 7 || $id_m_layanan == 8 || $id_m_layanan == 9 ){
                $this->db->where_in('a.id_m_layanan', [6,7,8,9]);
                $this->db->join('db_pegawai.pegpangkat g', 'g.id = a.reference_id_dok','left');
            }  else if($id_m_layanan == 1){ 
                $this->db->where('a.id_m_layanan', 1);
            } else if($id_m_layanan == 10){ 
                $this->db->where('a.id_m_layanan', 10);
            } else if($id_m_layanan == 11){ 
                $this->db->where('a.id_m_layanan', 11);
            } else if($id_m_layanan == 18 || $id_m_layanan == 19 || $id_m_layanan == 20){
                $this->db->where_in('a.id_m_layanan', [18,19,20]);
            } else if($id_m_layanan == 12 || $id_m_layanan == 13 || $id_m_layanan == 14 || $id_m_layanan == 15 || $id_m_layanan == 16 || $id_m_layanan == 30){
                $this->db->where_in('a.id_m_layanan', [12,13,14,15,16,30]);
            } else if($id_m_layanan == 21){ 
                $this->db->where('a.id_m_layanan', 21);
            } else if($id_m_layanan == 23){ 
                $this->db->where('a.id_m_layanan', 23);
            } else if($id_m_layanan == 24){ 
                $this->db->where('a.id_m_layanan', 24);
            } else if($id_m_layanan == 27){ 
                $this->db->where('a.id_m_layanan', 27);
            } else if($id_m_layanan == 25){ 
                $this->db->where('a.id_m_layanan', 25);
            } else if($id_m_layanan == 26){ 
                $this->db->where('a.id_m_layanan', 26);
            } else if($id_m_layanan == 28){ 
                $this->db->where('a.id_m_layanan', 28);
            } else if($id_m_layanan == 32){ 
                $this->db->where('a.id_m_layanan', 32);
            } else if($id_m_layanan == 33){ 
                $this->db->where('a.id_m_layanan', 33);
            } else if($id_m_layanan == 34){ 
                $this->db->where('a.id_m_layanan', 34);
            } else if($id_m_layanan == 40){ 
                $this->db->where('a.id_m_layanan', 40);
            }  else if($id_m_layanan == 35){ 
                $this->db->where('a.id_m_layanan', 35);
            } else if($id_m_layanan == 36 || $id_m_layanan == 37 || $id_m_layanan == 38){ 
               $this->db->where_in('a.id_m_layanan', [36,37,38]);
            }      else {
                // $this->db->where('a.id_m_layanan', 99);
                $this->db->where('a.id_m_layanan', $id_m_layanan);

            } 

    if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
        $this->db->where('e.skpd', $data['id_unitkerja']);
    }

    if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
        $this->db->where('a.status', $data['status_pengajuan']);
        
    }

    return $this->db->get()->result_array();
}

public function searchPengajuanLayananFungsional($id_m_layanan){
    $data = $this->input->post();
//     if($data['status_pengajuan'] == 6){
//    $this->db->select('*, e.tmtjabatan as tmt_jabatan, a.keterangan as ket_layanan, e.nama as verifikator, a.status as status_layanan, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan,
//      (select aa.nama from m_user as aa where a.id_m_user_verif = aa.id limit 1) as verifikator')
//             ->from('t_layanan a')
//             ->join('m_user d', 'a.id_m_user = d.id')
//             ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
//             ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
//              ->join('m_status_layanan_fungsional g', 'a.status = g.id')
//             ->where_in('a.id_m_layanan', [12,13,14,15,16,30,31])
//             ->where('a.flag_active', 1)
//             ->order_by('a.created_date', 'desc');
//                 if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
//                     $this->db->where('e.skpd', $data['id_unitkerja']);
//                 }

//                 if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
//                     $this->db->where('g.id', $data['status_pengajuan']);
//                 }

//                 if($data['tahun'] != 0){
//                     $this->db->join('db_pegawai.pegjabatan h', 'a.reference_id_dok = h.id','left');
//                     $this->db->where('year(h.tglsk)', $data['tahun']);
//                     if($data['bulan'] != 0){
//                     $this->db->where('month(h.tglsk)', $data['bulan']);
//                 }
//                 }
               
//                 if($data['jenis_layanan'] != 0){
//                     $this->db->where('a.id_m_layanan', $data['jenis_layanan']);
//                 }

//     } else {
// $this->db->select('*, e.tmtjabatan as tmt_jabatan, a.keterangan as ket_layanan, e.nama as verifikator, a.status as status_layanan, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan,
//      (select aa.nama from m_user as aa where a.id_m_user_verif = aa.id limit 1) as verifikator')
//             ->from('t_layanan a')
//             ->join('m_user d', 'a.id_m_user = d.id')
//             ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
//             ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
//              ->join('m_status_layanan_fungsional g', 'a.status = g.id')
//             ->where_in('a.id_m_layanan', [12,13,14,15,16,30,31])
//             ->where('a.flag_active', 1)
//             ->order_by('a.created_date', 'desc');
//                 if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
//                     $this->db->where('e.skpd', $data['id_unitkerja']);
//                 }

//                 if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
//                     $this->db->where('g.id', $data['status_pengajuan']);
//                 }

//                 if($data['tahun'] != 0){
//                     $this->db->join('db_pegawai.pegjabatan h', 'a.reference_id_dok = h.id','left');
//                     $this->db->where('year(h.tglsk)', $data['tahun']);
//                     if($data['bulan'] != 0){
//                     $this->db->where('month(h.tglsk)', $data['bulan']);
//                 }
//                 }
               
//                 if($data['jenis_layanan'] != 0){
//                     $this->db->where('a.id_m_layanan', $data['jenis_layanan']);
//                 }
//     }
    $this->db->select('*, e.tmtjabatan as tmt_jabatan, a.keterangan as ket_layanan, e.nama as verifikator, a.status as status_layanan, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan,
     (select aa.nama from m_user as aa where a.id_m_user_verif = aa.id limit 1) as verifikator')
            ->from('t_layanan a')
            ->join('m_user d', 'a.id_m_user = d.id')
            ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
            ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
             ->join('m_status_layanan_fungsional g', 'a.status = g.id')
            ->where_in('a.id_m_layanan', [12,13,14,15,16,30,31])
            ->where('a.flag_active', 1)
            ->order_by('a.created_date', 'desc');
                if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
                    $this->db->where('e.skpd', $data['id_unitkerja']);
                }

                if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
                    $this->db->where('g.id', $data['status_pengajuan']);
                }

                if($data['tahun'] != 0){
                    $this->db->join('db_pegawai.pegjabatan h', 'a.reference_id_dok = h.id','left');
                    $this->db->where('year(h.tglsk)', $data['tahun']);
                    if($data['bulan'] != 0){
                    $this->db->where('month(h.tglsk)', $data['bulan']);
                }
                }
               
                if($data['jenis_layanan'] != 0){
                    $this->db->where('a.id_m_layanan', $data['jenis_layanan']);
                }
                



    return $this->db->get()->result_array();
}

public function searchPengajuanLayananPangkat($id_m_layanan){
    $data = $this->input->post();
    $this->db->select('*, a.keterangan as ket_layanan, e.nama as verifikator, a.status as status_layanan, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan,
     (select aa.nama from m_user as aa where a.id_m_user_verif = aa.id limit 1) as verifikator')
            ->from('t_layanan a')
            ->join('m_user d', 'a.id_m_user = d.id')
            ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
            ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
            ->join('m_status_layanan_pangkat g', 'a.status = g.status_id')
            ->join('db_pegawai.pegpangkat h', 'h.id = a.reference_id_dok','left')
            ->join('m_layanan i', 'a.id_m_layanan = i.id')

            ->where_in('a.id_m_layanan', [6,7,8,9,29,41])
            ->where('a.flag_active', 1)
            ->order_by('a.created_date', 'desc');
                if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
                    $this->db->where('e.skpd', $data['id_unitkerja']);
                }

                if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
                    $this->db->where('g.status_id', $data['status_pengajuan']);
                }

    return $this->db->get()->result_array();
}

public function getDataDokPendukung($id_user,$tanggal_mulai){

    $dateString = $tanggal_mulai;
    $date = new DateTime($dateString);
    $tanggal = $date->format('j');
    $bulan = $date->format('n'); 
    $tahun = $date->format('Y'); 

    $this->db->select('*')
            ->from('t_dokumen_pendukung a')
            ->where('a.flag_active', 1)
            ->where('a.tanggal', $tanggal)
            ->where('a.bulan', $bulan)
            ->where('a.tahun', $tahun)
            ->where('a.id_m_user', $id_user)
            ->where('a.flag_active', 1);
    return $this->db->get()->result_array();
}

function getPengajuanLayanan($id,$id_m_layanan){
    // $this->db->select('*')
    //                 ->from('t_karis_karsu a')
    //                 ->where('a.id', $id)
    //                 ->where('a.flag_active', 1);
    // return $this->db->get()->result_array();
    if($id_m_layanan == 23){
    $this->db->select('*, c.id_m_user_verif as verifikator, b.tmtpangkat as tmt_pangkat, c.id as id_pengajuan, c.status as status_layanan, l.gambarsk as dokhd, m.gambarsk as dokpidana')
    ->from('m_user a')
    ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
    ->join('t_layanan c', 'a.id = c.id_m_user')
    ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
    ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
    ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
    ->join('db_pegawai.agama i', 'b.agama = id_agama')
    ->join('db_pegawai.unitkerjamaster j', 'h.id_unitkerjamaster = j.id_unitkerjamaster')
    ->join('db_pegawai.statuspeg k', 'b.statuspeg = k.id_statuspeg')
    ->where('c.id', $id);
    } else {
 $this->db->select('*, c.id_m_user_verif as verifikator, b.tmtpangkat as tmt_pangkat, c.id as id_pengajuan, c.status as status_layanan')
    ->from('m_user a')
    ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
    ->join('t_layanan c', 'a.id = c.id_m_user')
    ->join('db_pegawai.pangkat f', 'b.pangkat = f.id_pangkat')
    ->join('db_pegawai.jabatan g', 'b.jabatan = g.id_jabatanpeg')
    ->join('db_pegawai.unitkerja h', 'b.skpd = h.id_unitkerja')
    ->join('db_pegawai.agama i', 'b.agama = id_agama')
    ->join('db_pegawai.unitkerjamaster j', 'h.id_unitkerjamaster = j.id_unitkerjamaster')
    ->join('db_pegawai.statuspeg k', 'b.statuspeg = k.id_statuspeg')
    ->where('c.id', $id);
    }
    

    if($id_m_layanan == 6 || $id_m_layanan == 7 || $id_m_layanan == 8 || $id_m_layanan == 9 || $id_m_layanan == 29 || $id_m_layanan == 41){
        $this->db->join('db_pegawai.pegpangkat l', 'l.id = c.reference_id_dok','left');
    }
    if($id_m_layanan == 12 || $id_m_layanan == 13 || $id_m_layanan == 14 || $id_m_layanan == 15 || $id_m_layanan == 16 || $id_m_layanan == 30 || $id_m_layanan == 31){
        $this->db->join('db_pegawai.pegjabatan l', 'l.id = c.reference_id_dok','left');
    }
    if($id_m_layanan == 23){
        $this->db->join('db_pegawai.pegarsip l', 'l.id = c.reference_id_hd','left');
        $this->db->join('db_pegawai.pegarsip m', 'm.id = c.reference_id_pidana','left');
    }
    if($id_m_layanan == 24 || $id_m_layanan == 27){
        $this->db->join('db_pegawai.pegarsip l', 'l.id = c.reference_id_dok','left');
    }
    if($id_m_layanan == 25 || $id_m_layanan == 26){
        $this->db->join('db_pegawai.pegarsip l', 'l.id = c.reference_id_dok','left');
    }
     if($id_m_layanan == 34){
        $this->db->join('db_pegawai.pegcuti l', 'l.id = c.reference_id_dok','left');
    }
    
    return $this->db->get()->result_array();
}

public function saveUserIdTelegram($id){
    $rs['code'] = 0;
    $rs['message'] = "ok";
    $data = $this->input->post();
    
    $exists = $this->db->select('*')
                    ->from('m_user')
                    ->where('flag_active', 1)
                    ->where('user_id_telegram', $data['user_id_telegram'])
                    ->get()->row_array(0); 
    if($exists){
        $rs['code'] = 1;
        $rs['message'] = "User ID Telegram sudah digunakan";
        return $rs;
    }

    $user = $this->db->select('a.id, b.gelar1, b.gelar2, b.nama')
                    ->from('m_user a')
                    ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                    ->where('a.id', $id)
                    ->where('a.flag_active', 1)
                    ->get()->row_array();

    $reqSend = $this->telegramlib->send_curl_exec(
                "",
                "sendMessage",
                null,
                json_encode([
                    "text" => "Selamat ".greeting()." ".getNamaPegawaiFull($user).", akun SILADEN Anda sudah terintegrasi dengan akun Telegram.",
                    "chat_id" => $data['user_id_telegram']
                ])
            );

    if($reqSend){
        $res = json_decode($reqSend['result'], true);
        if($res['ok'] == true){
            $this->db->where('id', $id)
                    ->update('m_user', [
                        'user_id_telegram' => $data['user_id_telegram'],
                    ]);   
        } else {
            $rs['code'] = 1;
            $rs['message'] = $res['description'];
        }
    } else {
        $rs['code'] = 1;
        $rs['message'] = "Proses gagal, pastikan Kode Integrasi tidak salah input.";
    }

    return $rs;
}

public function deleteUserIdTelegram($id){
    $res['code'] = 0;
    $res['message'] = "ok";
    $data = $this->input->post();

    $this->db->where('id', $id)
            ->update('m_user', [
                'user_id_telegram' => null
            ]);

    return $res;
}

public function requestTokenTelegram($id, $transaksi){
    $token = generateRandomNumber(6);
    $req = $this->ttelib->send_curl_exec(
        'sendMessage',
        null,
        null,
        [
            'to' => $id,
            'text' => $token
        ]
    );
}

public function getFileForVerifLayanan()
    {      
        $id_peg = $this->input->post('id_peg');
        $id_usul = $this->input->post('id_usul');
        $currentYear = date('Y'); 
		$previous1Year = $currentYear - 1;   
		$previous2Year = $currentYear - 2; 

        if($this->input->post('file') == "skcpns"){
           $sk = $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 1)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1)
                ->get()->result_array();
            if($sk== null) {
                 $sk = $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 3)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1)
                ->get()->result_array();
            }
                return $sk;
        } else if($this->input->post('file') == "skpns"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegberkaspns as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenissk', 2)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pak"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 11)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skpangkat"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpangkat as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status !=', 3)
                ->order_by('a.tmtpangkat', 'desc')
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skp1"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegskp as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.tahun', $previous1Year)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skp2"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegskp as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.tahun', $previous2Year)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skp3"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegskp as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.tahun', $currentYear)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ibel"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 13)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                $ibel = $this->db->get()->result_array();
            if(!$ibel){
                $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 14)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                $ibel = $this->db->get()->result_array();
            }
                return $ibel;
        } else if($this->input->post('file') == "sertiukom"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 65)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "drh"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 35)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "rekom_kepala_pd"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 79)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "forlap"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 12)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "diklat"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegdiklat as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenisdiklat', "00")
                ->where('a.jenjang_diklat', 2)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "suratpengantar"){
            $this->db->select('a.file_pengantar')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "rekomendasi"){
            $this->db->select('a.rekomendasi')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_rekom_asal"){
            $this->db->select('a.surat_rekom_asal')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_rekom_tujuan"){
            $this->db->select('a.surat_rekom_tujuan')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "peta_jabatan_mutasi_asn"){
            $this->db->select('a.peta_jabatan')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_pernyataan_hd" || $this->input->post('file') == "surat_keterangan_guru"){
            $this->db->select('a.surat_pernyataan_tidak_hd')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_pernyataan_bersedia_tidak_diangkat_jabfung_lagi"){
            $this->db->select('a.surat_pernyataan_tidak_hd')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        }  else if($this->input->post('file') == "surat_pernyataan_pidana"){
            $this->db->select('a.surat_pernyataan_tidak_pidana')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "stlud"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 10)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "tangkap_layar_myasn"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 91)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "uraiantugas"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 15)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pmk"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 29)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skjabterusmenerus"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 67)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        }  else if($this->input->post('file') == "skberhentijafung"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 73)
                ->where('a.status !=', 3)
                ->order_by('a.tahun', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_jabatan_fungsional_pertama_arsip"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 108)
                ->where('a.status !=', 3)
                ->order_by('a.tahun', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        }  else if($this->input->post('file') == "peta" || $this->input->post('file') == "peta_jabatan"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 66)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skjabatan"){
        $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegjabatan as a')
                ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.statusjabatan', 1)
                ->where('a.status !=', 3)
                ->order_by('a.tmtjabatan', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_jabatan_fungsional"){
        $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegjabatan as a')
                ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenisjabatan', "10")
                ->where('b.jenis_jabatan', "JFT")
                ->where('a.statusjabatan', 1)
                ->where('a.status !=', 3)
                ->order_by('a.tmtjabatan', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_jabatan_fungsional_pertama"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegjabatan as a')
                ->join('db_pegawai.jabatan b', 'b.id_jabatanpeg = a.id_jabatan')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenisjabatan', "10")
                ->where('b.jenis_jabatan', "JFT")
                ->where('a.status !=', 3)
                ->order_by('a.tmtjabatan', 'asc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "akreditasi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 68)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "skkgb"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.peggajiberkala as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ijazah_cpns"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpendidikan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.ijazah_cpns', 1)
                  ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ijazah"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpendidikan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status !=', 3)
                ->order_by('a.tahunlulus', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ijazah2"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpendidikan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.status !=', 3)
                ->order_by('a.tglijasah', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "karya_tulis"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 43)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_mutasi_instasi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 82)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ijazah_s_penyesuaian"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpendidikan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.ijazah_s_penyesuaian', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ijazah_penyesuaian"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpendidikan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.ijazah_penyesuaian', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "formasi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 69)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "dok_lain"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 75)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "str_serdik"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 76)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                 $str_serdik = $this->db->get()->result_array();
             if($str_serdik == null){
                $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 21)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                  $str_serdik = $this->db->get()->result_array();
                  if($str_serdik == null){
                    $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 22)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                  $str_serdik = $this->db->get()->result_array();
                  }
             }    
            return $str_serdik;
        } else if($this->input->post('file') == "rekom_instansi_pembina"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 70)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_usul_pyb"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 71)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pengunduran_diri"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 72)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_pemberhentian_dari_jabfung"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 73)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_pengaktifan_kembali"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 74)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "transkrip"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 77)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "akreditasi_prodi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 68)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pangkalandata"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 12)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        }  else if($this->input->post('file') == "pangkalandata"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 12)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_rencana_kompetensi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 86)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_pemberitahuan_mhs_baru"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 92)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_rekom_masuk_pt"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 84)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surathukdis"){
            $this->db->select('a.surat_pernyataan_tidak_hd')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "suratcltn"){
            $this->db->select('a.surat_pernyataan_tidak_cltn')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_ket_lulus_mhs"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 85)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_rencana_kompetensi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 86)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "krs"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 89)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "rencana_pengembangan_diri"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 90)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "suket_beasiswa"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 87)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "suket_online"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 88)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_penetapan_prestasi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 93)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "bukti_prestasi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 94)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_pelantikan_jabatan"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 98)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "spmt"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 34)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "cv"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 95)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pas_foto"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 96)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "berita_acara_jabatan"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 97)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_tubel"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 14)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "ijazahd4s1"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpendidikan as a')
                ->join('db_pegawai.tktpendidikanb as b ', 'a.tktpendidikan = b.id_tktpendidikanb')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where_in('b.id_tktpendidikan', [6000,7000])
                ->order_by('a.tahunlulus', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "kontrak_kerja"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 99)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "dok_pemberhentian_kerja"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 100)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_keterangan_kerja"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 101)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "slip_gaji_pmk"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 102)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sertifikat_profesi"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 103)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sk_jf_asal"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 104)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "formulir_cuti"){
            $this->db->select('a.surat_pernyataan_tidak_hd')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "pengujian_kesehatan"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegarsip as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_dokumen', 36)
                ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "sertifikat_latsar"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegdiklat as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.jenjang_diklat', 10)
               ->where('a.status !=', 3)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "satyalancana_10"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpenghargaan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_m_satyalencana', 1)
                ->where('a.status !=', 3)
                ->limit(1);
                return $this->db->get()->result_array();
        }  else if($this->input->post('file') == "satyalancana_20"){
            $this->db->select('a.gambarsk')
                ->from('db_pegawai.pegpenghargaan as a')
                ->where('a.id_pegawai', $id_peg)
                ->where('a.flag_active', 1)
                ->where('a.id_m_satyalencana', 2)
                ->where('a.status !=', 3)
                ->limit(1);
                return $this->db->get()->result_array();
        } else if($this->input->post('file') == "surat_kegiatan"){
            $this->db->select('a.surat_pernyataan_tidak_hd')
                ->from('t_layanan as a')
                ->where('a.id', $id_usul)
                ->where('a.flag_active', 1)
                ->order_by('a.created_date', 'desc')
                ->limit(1);
                return $this->db->get()->result_array();
        }    else {
         return [''];
        }

     
        
        
    }


    public function submitVerifikasiPengajuanLayanan(){
        $res['code'] = 0;
        $res['message'] = 'Pengajuan dispensasi ditolak';
        $res['data'] = null;

        $datapost = $this->input->post();
        $this->db->trans_begin();
         
        $randomString = generateRandomString();

        $id_pengajuan = $datapost['id_pengajuan'];
        $data["status"] = $datapost["status"];
        $data["keterangan"] = $datapost['keterangan'];
        $data["id_m_user_verif"] = $this->general_library->getId();
        $data["random_string"] = $randomString;
       
        $this->db->where('id', $id_pengajuan)
                ->update('t_layanan', $data);

        $dataPengajuan = $this->db->select('*, a.id as id_user, c.id as id_pengajuan, c.created_date as tanggal_usul')
                ->from('m_user a')
                ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                ->join('t_layanan c', 'a.id = c.id_m_user')
                ->where('c.id', $id_pengajuan)
                ->get()->result_array();
        
        

        if($dataPengajuan[0]['status'] == 1){
            $status = "ACC";
            $statusForMessage = "disetujui";
            if(isset($datapost['skp1'])){
                $this->verifBerkas($datapost['skp1'], "db_pegawai.pegskp");
            }
            if(isset($datapost['skp2'])){
                $this->verifBerkas($datapost['skp2'], "db_pegawai.pegskp");
            }
            if(isset($datapost['sk_cpns'])){
                $this->verifBerkas($datapost['sk_cpns'], "db_pegawai.pegberkaspns");
            }
            if(isset($datapost['sk_pns'])){
                $this->verifBerkas($datapost['sk_pns'], "db_pegawai.pegberkaspns");
            }
            if(isset($datapost['diklat'])){
                $this->verifBerkas($datapost['diklat'], "db_pegawai.pegdiklat");
            }
            if(isset($datapost['sk_pangkat']) && $datapost['sk_pangkat'] != ""){
                $this->verifBerkas($datapost['sk_pangkat'], "db_pegawai.pegpangkat");
                $this->updatePangkat($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['sk_jabatan']) && $datapost['sk_jabatan'] != ""){
                $this->verifBerkas($datapost['sk_jabatan'], "db_pegawai.pegjabatan");
                $this->updateJabatan($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['ijazah_cpns'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }

            if(isset($datapost['ijazah_s_penyesuaian'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }
            if(isset($datapost['ijazah_penyesuaian'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }
            if(isset($datapost['ijazah'])){
                $this->verifBerkas($datapost['ijazah'], "db_pegawai.pegpendidikan");
            }
            if(isset($datapost['sertifikat_latsar'])){
                $this->verifBerkas($datapost['sertifikat_latsar'], "db_pegawai.pegdiklat");
            }
             if(isset($datapost['satyalancana_10'])){
                $this->verifBerkas($datapost['satyalancana_10'], "db_pegawai.pegpenghargaan");
            }

            
        $tambahan = "";

        } else if($dataPengajuan[0]['status'] == 2){
            $status = "Ditolak";
            $statusForMessage = "ditolak";
            $tambahan = "Silahkan Perbaiki Berkas Persyaratan dan klik Tombol Ajukan Kembali Pada bagian riwayat layanan agar pengajuan layanan dapat diverifikasi kembali di BKPSDM.";
        }

        if($dataPengajuan[0]['id_m_layanan'] == 6 || $dataPengajuan[0]['id_m_layanan'] == 7 || $dataPengajuan[0]['id_m_layanan'] == 8 || $dataPengajuan[0]['id_m_layanan'] == 9){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PANGKAT]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Kenaikan Pangkat anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n$tambahan\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Pangkat";
        } else if($dataPengajuan[0]['id_m_layanan'] == 10){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PERBAIKAN DATA KEPEGAWAIAN]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Perbaikan Data Kepegawaian anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Perbaikan Data Kepegawaian";
        } else if($dataPengajuan[0]['id_m_layanan'] == 11){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PERMOHONAN SALINAN SK]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Permohonan Salinan SK anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Permohonan Salinan SK";
        } else if($dataPengajuan[0]['id_m_layanan'] == 18){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN UJIAN DINAS TINGKAT I]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Ujian Dinas Tingkat I anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Ujian Dinas Tingkat I";
        } else if($dataPengajuan[0]['id_m_layanan'] == 19){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN UJIAN DINAS TINGKAT II]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Ujian Dinas Tingkat II anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Ujian Dinas Tingkat II";
        } else if($dataPengajuan[0]['id_m_layanan'] == 20){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN UJIAN PENYESUAIAN KENAIKAN PANGKAT]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Ujian Penyesuaian Kenaikan Pangkat anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Ujian Penyesuaian Kenaikan Pangkat";
        } else if($dataPengajuan[0]['id_m_layanan'] == 12 || $dataPengajuan[0]['id_m_layanan'] == 13 || $dataPengajuan[0]['id_m_layanan'] == 14 || $dataPengajuan[0]['id_m_layanan'] == 15 || $dataPengajuan[0]['id_m_layanan'] == 16 || $dataPengajuan[0]['id_m_layanan'] == 30 || $dataPengajuan[0]['id_m_layanan'] == 31){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN JABATAN FUNGSIONAL]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Jabatan Fungsional anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Layanan Jabatan Fungsional";
        } else if($dataPengajuan[0]['id_m_layanan'] == 21){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PENINGKATAN PENDIDIKAN / PENAMBAHAN GELAR]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Peningkatan Pendidikan / Penambahan Gelar anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Peningkatan Pendidikan / Penambahan Gelar";
        } else if($dataPengajuan[0]['id_m_layanan'] == 23){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN SURAT KETERANGAN TIDAK PERNAH DIJATUHI HUKUMAN DISIPLIN DAN HUKUMAN PIDANA]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin dan Hukuman Pidana anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Surat Keterangan / Pernyataan";
        } else if($dataPengajuan[0]['id_m_layanan'] == 24){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN SURAT KETERANGAN TIDAK SEDANG TUGAS BELAJAR/IKATAN DINAS]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Surat Keterangan Tidak Sedang Tugas Belajar/Ikatan Dinas anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Surat Keterangan / Pernyataan";
        } else if($dataPengajuan[0]['id_m_layanan'] == 27){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN SURAT REKOMENDASI MENGIKUTI SELEKSI MASUK PERGURUAN TINGGI]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Surat Rekomendasi Mengikuti Seleksi Masuk Perguruan Tinggi anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Surat Keterangan / Pernyataan";
        }  else if($dataPengajuan[0]['id_m_layanan'] == 25){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN TUGAS BELAJAR]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Tugas Belajar anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Tugas Belajar";
        } else if($dataPengajuan[0]['id_m_layanan'] == 26){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN TUGAS BELAJAR BIAYA MANDIRI]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Tugas Belajar Biaya Mandiri anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Tugas Belajar";
        } else if($dataPengajuan[0]['id_m_layanan'] == 28){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN MUTASI PINDAH MASUK]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Mutasi Pindah Masuk anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Mutasi Pindah Masuk";
        } else if($dataPengajuan[0]['id_m_layanan'] == 32){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PENINJAUAN MASA KERJA]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Peninjauan Masa Kerja anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Peninjauan Masa Kerja";
        } else if($dataPengajuan[0]['id_m_layanan'] == 34){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN CUTI BESAR]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Cuti Besar anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " Cuti Besar";
        }  else if($dataPengajuan[0]['id_m_layanan'] == 35){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PENGANGKATAN CPNS MENJADI PNS]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Pengangkatan CPNS menjadi PNS anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = " CPNS ke PNS";
        } else if($dataPengajuan[0]['id_m_layanan'] == 36 || $dataPengajuan[0]['id_m_layanan'] == 37 || $dataPengajuan[0]['id_m_layanan'] == 38){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN SATYALANCANA KARYA SATYA]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Satyalancana Karya Satya anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Satyalancana Karya Satya";
        }  else if($dataPengajuan[0]['id_m_layanan'] == 39){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - DISPENSASI]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Dispensasi anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Dispensasi";
        } else if($dataPengajuan[0]['id_m_layanan'] == 40){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - PERPANJANGAN KONTRAK PPPK PARUH WAKTU]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\nPengajuan Layanan Perpanjangan Kontrak anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Dispensasi";
        }
       
        $cronWaNextVerifikator = [
                    'sendTo' => convertPhoneNumber($dataPengajuan[0]['handphone']),
                    'message' => trim($message.FOOTER_MESSAGE_CUTI),
                    'type' => 'text',
                    'jenis_layanan' =>  $jenislayanan,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_cron_wa', $cronWaNextVerifikator);

        $notifikasi = [
                    'id_m_user' => $dataPengajuan[0]['id_user'],
                    'jenis_notifikasi' => 'notifikasi_layanan',
                    'judul_notifikasi' => 'Notifikasi layanan',
                    'pesan' =>  $message,
                    'link_href' =>  'notifikasi-pegawai',
                    'fa_icon'  =>  'fa fa-times',
                    'icon_color' =>  'green',
                    'flag_read'  =>  0,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_notifikasi', $notifikasi);

        if($dataPengajuan[0]['id_m_layanan'] == 39 && $dataPengajuan[0]['status'] == 1){

        $data['jenis_disiplin'] = "15;Dispensasi;0;5;0";
        $tgl = date('m/d/Y', strtotime($dataPengajuan[0]['tanggal_dispen_mulai']))." - ".date('m/d/Y', strtotime($dataPengajuan[0]['tanggal_dispen_selesai']));
        $jenis_disiplin = explode(';', $data['jenis_disiplin']);
        $tanggal = explodeRangeDateNew($tgl);
        $tanggal_akhir = $tanggal[1];



        $list_tanggal = getDateBetweenDates($tanggal[0], $tanggal[1]);
        $list_hari_kerja = null;
        $list_pegawai[] = $dataPengajuan[0]['id_user'];
          $list_hari_kerja = countHariKerjaDateToDate($tanggal[0], $tanggal[1]);
        $explode_tanggal_awal = explode('-', $tanggal[0]);
        $explode_tanggal_akhir = explode('-', $tanggal[1]);

         $list_nama_pegawai = $this->db->select('*')
                                    ->from('m_user')
                                    ->where_in('id', $list_pegawai)
                                    ->where('flag_active', 1)
                                    ->get()->result_array();
        $data['pegawai'] = $list_nama_pegawai;                          

         $exist = $this->db->select('*')
                        ->from('t_dokumen_pendukung')
                        ->where_in('id_m_user', $list_pegawai)
                        ->where('tahun >=', $explode_tanggal_awal[0])
                        ->where('tahun <=', $explode_tanggal_akhir[0])
                        ->where('bulan >=', $explode_tanggal_awal[1])
                        ->where('bulan <=', $explode_tanggal_akhir[1])
                        ->where('status !=', 3)
                        ->where('flag_active', 1)
                        ->get()->result_array();
         if($exist){
            foreach($exist as $e){
                $tanggal = $e['tanggal'] >= 10 ? $e['tanggal'] : '0'.$e['tanggal'];
                $bulan = $e['bulan'] >= 10 ? $e['bulan'] : '0'.$e['bulan'];
                $list_exist[$e['id_m_user'].$tanggal.$bulan.$e['tahun']] = $e;
            }
        }

        foreach($data['pegawai'] as $d){
            $disiplin = explode(';', $data['jenis_disiplin']);
            $listTanggalInput = $list_hari_kerja[3];
            if($this->general_library->isProgrammer() || $this->general_library->getBidangUser() == ID_BIDANG_PEKIN){
                // jika admin bisa input di hari libur
                $listTanggalInput = $list_hari_kerja[2];
            }
            
            if(!$listTanggalInput){
                $this->db->trans_rollback();
                $res['code'] = 1;
                $res['message'] = 'Tanggal yang dipilih tidak ada tanggal hari kerja';
                $res['data'] = null;
                return $res;
            }

            if($disiplin[0] != 19 && $disiplin[0] != 20){ // jika bukan TLS dan TLP, cek ST Event
                $stEvent = $this->db->select('a.*, c.judul, c.tgl')
                                ->from('t_pegawai_event_detail a')
                                ->join('t_pegawai_event b', 'a.id_t_pegawai_event = b.id')
                                ->join('db_sip.event c', 'b.id_event = c.id')
                                ->where_in('c.tgl', $listTanggalInput)
                                ->where('a.flag_active', 1)
                                ->where('b.flag_active', 1)
                                ->where('c.flag_active', 1)
                                ->where('a.id_m_user', $d['id'])
                                ->get()->row_array();

                
            }

            
            // foreach($list_tanggal as $l){
            foreach($listTanggalInput as $l){
                $explTanggal = explode("-", $l);
                // $list_hari_kerja[$explTanggal[0].$explTanggal[1]] = 
                if($disiplin[0] == 2){ // jika izin, masuk sini
                    // if($this->general_library->isProgrammer()){
                        $paramExistIzin = $d['id'].$explTanggal[0].$explTanggal[1]; // buat key id.tahun.bulan untuk cek akumulasi izin
                        $existIzin = null;
                        if(isset($existIzin[$paramExistIzin])){

                        } else {
                            // cari data izin di bulan tersebut untuk setiap pegawai
                            $existIzin[$paramExistIzin] = $this->db->select('*')
                                                                    ->from('t_dokumen_pendukung')
                                                                    ->where('status !=', 3)
                                                                    ->where('id_m_user', $d['id'])
                                                                    ->where('bulan', intval($explTanggal[1]))
                                                                    ->where('tahun', intval($explTanggal[0]))
                                                                    ->where('id_m_jenis_disiplin_kerja', $disiplin[0])
                                                                    ->where('flag_active', 1)
                                                                    ->get()->result_array();
                        }
                        // dd($count_hari_kerja_bulan);
                        if(isset($count_hari_kerja_bulan[$explTanggal[0].$explTanggal[1]])){
                            // dd(count($count_hari_kerja_bulan[$explTanggal[0].$explTanggal[1]]).'  '.count($existIzin[$paramExistIzin]));
                            $total_ijin = count($existIzin[$paramExistIzin]) 
                                            + count($count_hari_kerja_bulan[$explTanggal[0].$explTanggal[1]]);
                            // dd($total_ijin);
                            if($total_ijin > 3){
                                $res['code'] = 1;
                                $res['message'] = 'Gagal mengisi Dokumen Pendukung Presensi. Akumulasi Izin untuk pegawai atas nama '.$d['nama'].' telah melebihi batas maksimal 3 kali dalam bulan yang sama.';
                                return $res;  
                            }
                        }
                    // }
                } else if($disiplin[0] == 19){ //jika TLP (Tugas Luar Pagi)
                    $flagTolakTlp = 0;
                    if(isset($presensiPegawai[$d['id'].';'.$l])){
                        $flagTolakTlp = 1;
                    } else {
                        $dataPresensi = $this->db->select('*')
                                            ->from('db_sip.absen')
                                            ->where('user_id', $d['id'])
                                            ->where_in('tgl', $list_hari_kerja[3])
                                            ->get()->result_array();
                        if($dataPresensi){
                            $flagTolakTlp = 1;
                            // foreach($dataPresensi as $dp){
                            //     $presensiPegawai[$d['id'].';'.$l] = $dp;
                            // }
                        }
                    }

                    if($l <= '2025-05-01'){
                        $flagTolakTlp = 0;
                    }

                    if($flagTolakTlp == 1){
                        $this->db->trans_rollback();
                        $res['code'] = 1;
                        $res['message'] = 'Tidak dapat menginput Tugas Luar Pagi karena pegawai atas nama '.$d['nama'].' telah melakukan presensi. Dokumen TLP hanya dapat diupload saat pegawai yang bersangkutan belum melakukan presensi.';
                        $res['data'] = null;
                        return $res;   
                    }
                }

                $flagContInput = 1;
                if(getNamaHari($l) == 'Sabtu' || getNamaHari($l) == 'Minggu'){
                    $flagContInput = 0;
                }

                if($flagContInput == 0){
                    if($this->general_library->isProgrammer() || $this->general_library->getBidangUser() == ID_BIDANG_PEKIN){
                        $flagContInput = 1;
                    }
                }
                
                if($flagContInput == 1){
                    $date = explode('-', $l);
                    // dd($list_exist[$d['id'].$date[2].$date[1].$date[0]]);
                    if(isset($list_exist[$d['id'].$date[2].$date[1].$date[0]]) // jika ada dokumen pendukung pada tanggal tersebut
                    ){  
                        $tolak = 1;
                        if($list_exist[$d['id'].$date[2].$date[1].$date[0]]['id_m_jenis_disiplin_kerja'] == 5 ||
                        $list_exist[$d['id'].$date[2].$date[1].$date[0]]['id_m_jenis_disiplin_kerja'] == 6){ // jika sidak atau kenegaraan, hanya TLP dan TLS yang diterima
                            if($disiplin[0] != 19 && $disiplin[0] != 20){
                                $tolak = 1;
                            } else {
                                $tolak = 0;
                            }
                        } else {
                            $tolak = 1;
                        }

                        if($list_exist[$d['id'].$date[2].$date[1].$date[0]]['id_m_jenis_disiplin_kerja'] == 19 ||
                        $list_exist[$d['id'].$date[2].$date[1].$date[0]]['id_m_jenis_disiplin_kerja'] == 20){ // jika TLP atau TLS, hanya sidak dan kenegaraan yang diterima
                            if($disiplin[0] != 5 && $disiplin[0] != 6){
                                $tolak = 1;
                            } else {
                                $tolak = 0;
                            }
                        } else {
                            $tolak = 1;
                        }
                        
                        // if($this->general_library->getId() == 16){
                        //     dd($tolak);
                        // }

                        if($tolak == 1){
                            $this->db->trans_rollback();
                            $res['code'] = 0;
                            $res['message'] = 'Gagal melakukan verifikasi. Pegawai atas nama '.$d['nama'].' memiliki Dokumen Pendukung Presensi pada tanggal yang sama yaitu '.$date[2].'-'.$date[1].'-'.$date[0];
                            $res['data'] = null;
                            return $res;                        
                        }
                    }
                    


                   
                }
            }
        }

      

          //upload di dokumen pendukung
                    $dokumen_pendukung = null;
                    $hariKerja = countHariKerjaDateToDate($dataPengajuan[0]['tanggal_dispen_mulai'], $dataPengajuan[0]['tanggal_dispen_selesai']);
                    // $filepath = 'assets/dokumen_pendukung_disiplin_kerja/'.$filehd;
                    if($hariKerja){
                        $i = 0;
                        foreach($hariKerja[3] as $h){
                            $explode = explode("-", $h);
                            $dokumen_pendukung[$i] = [
                                'id_m_user' => $dataPengajuan[0]['id_m_user'],
                                'id_m_jenis_disiplin_kerja' => 15,
                                'tanggal' => $explode[2],
                                'bulan' => $explode[1],
                                'tahun' => $explode[0],
                                // 'dokumen_pendukung' => json_encode($dok),
                                'keterangan' => 'Dipensasi',
                                'pengurangan' => 0,
                                'status' => 2,
                                'keterangan_verif' => '',
                                'tanggal_verif' => date('Y-m-d H:i:s'),
                                // 'id_m_user_verif' => $kepala_bkpsdm['id_m_user'],
                                'id_m_user_verif' => $this->general_library->getId(),
                                // 'flag_outside' => 1,
                                // 'url_outside' => $filepath,
                                // 'created_by' => $kepala_bkpsdm['id_m_user'],
                                'created_by' => $this->general_library->getId(),
                                'random_string' => $randomString
                            ];
                            $i++;
                        }
                    }
                    
                    if($dokumen_pendukung){
                        $this->db->insert_batch('t_dokumen_pendukung', $dokumen_pendukung);
                        $res['code'] = 1;
                        $res['message'] = 'Berhasil verfikasi data';
                        $res['data'] = null;
                    }
        }



        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function submitVerifikasiPengajuanLayananPangkat(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
    
        $datapost = $this->input->post();
        $this->db->trans_begin();
       
        $id_pengajuan = $datapost['id_pengajuan'];
        $data["status"] = $datapost["status"];
        $data["keterangan"] = $datapost['keterangan'];
        $data["id_m_user_verif"] = $this->general_library->getId();
       
        $this->db->where('id', $id_pengajuan)
                ->update('t_layanan', $data);

        $dataPengajuan = $this->db->select('*, c.id as id_pengajuan, c.created_date as tanggal_usul')
                ->from('m_user a')
                ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                ->join('t_layanan c', 'a.id = c.id_m_user')
                ->join('m_status_layanan_pangkat d', 'c.status = d.status_id')
                ->where('c.id', $id_pengajuan)
                ->get()->result_array();

        if($dataPengajuan[0]['status'] == 1 || $dataPengajuan[0]['status'] == 7 || $dataPengajuan[0]['status'] == 8){
            $status = $dataPengajuan[0]['status_verif'];
            $statusForMessage = "diverifikasi";
            if(isset($datapost['skp1'])){
                $this->verifBerkas($datapost['skp1'], "db_pegawai.pegskp");
            }
            if(isset($datapost['skp2'])){
                $this->verifBerkas($datapost['skp2'], "db_pegawai.pegskp");
            }
            if(isset($datapost['sk_cpns'])){
                $this->verifBerkas($datapost['sk_cpns'], "db_pegawai.pegberkaspns");
            }
            if(isset($datapost['sk_pns'])){
                $this->verifBerkas($datapost['sk_pns'], "db_pegawai.pegberkaspns");
            }
            if(isset($datapost['diklat'])){
                $this->verifBerkas($datapost['diklat'], "db_pegawai.pegdiklat");
            }
            if(isset($datapost['sk_pangkat']) && $datapost['sk_pangkat'] != ""){
                $this->verifBerkas($datapost['sk_pangkat'], "db_pegawai.pegpangkat");
                $this->updatePangkat($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['sk_jabatan']) && $datapost['sk_jabatan'] != ""){
                $this->verifBerkas($datapost['sk_jabatan'], "db_pegawai.pegjabatan");
                $this->updateJabatan($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['ijazah_cpns'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }

            if(isset($datapost['ijazah_s_penyesuaian'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }
            if(isset($datapost['ijazah_penyesuaian'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }
            if(isset($datapost['ijazah'])){
                $this->verifBerkas($datapost['ijazah'], "db_pegawai.pegpendidikan");
            }

            
        $tambahan = "";

        } else if($dataPengajuan[0]['status'] == 2 || $dataPengajuan[0]['status'] == 6){
            $status = $dataPengajuan[0]['status_verif'];
            $statusForMessage = "ditolak";
            $tambahan = "Silahkan Perbaiki Berkas Persyaratan dan klik Tombol Ajukan Kembali Pada bagian riwayat layanan agar pengajuan layanan dapat diverifikasi kembali di BKPSDM.";
        }

        if($dataPengajuan[0]['id_m_layanan'] == 6 || $dataPengajuan[0]['id_m_layanan'] == 7 || $dataPengajuan[0]['id_m_layanan'] == 8 || $dataPengajuan[0]['id_m_layanan'] == 9){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PANGKAT]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Kenaikan Pangkat anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n$tambahan\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Pangkat";
        }

        if($dataPengajuan[0]['status'] != 0){
             $cronWaNextVerifikator = [
                    'sendTo' => convertPhoneNumber($dataPengajuan[0]['handphone']),
                    'message' => trim($message.FOOTER_MESSAGE_CUTI),
                    'type' => 'text',
                    'jenis_layanan' =>  $jenislayanan,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_cron_wa', $cronWaNextVerifikator);
        }
       

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function submitVerifikasiPengajuanLayananFungsional(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
    
        $datapost = $this->input->post();
        $this->db->trans_begin();
    //    dd($datapost);

          
        $id_pengajuan = $datapost['id_pengajuan'];
        $data["status"] = $datapost["status"];
        $data["keterangan"] = $datapost['keterangan'];
        $data["id_m_user_verif"] = $this->general_library->getId();

       
        $this->db->where('id', $id_pengajuan)
                ->update('t_layanan', $data);

        $dataPengajuan = $this->db->select('*, c.id as id_pengajuan, c.created_date as tanggal_usul')
                ->from('m_user a')
                ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                ->join('t_layanan c', 'a.id = c.id_m_user')
                ->join('m_status_layanan_fungsional d', 'c.status = d.id')
                ->where('c.id', $id_pengajuan)
                ->get()->result_array();

        if($dataPengajuan[0]['status'] != 5){
            $status = $dataPengajuan[0]['status_verif'];
            if($dataPengajuan[0]['status'] == 1){
                $statusForMessage = "diverifikasi";
            } else {
                $statusForMessage = "diverifikasi";
            }
            
            if(isset($datapost['skp1'])){
                $this->verifBerkas($datapost['skp1'], "db_pegawai.pegskp");
            }
            if(isset($datapost['skp2'])){
                $this->verifBerkas($datapost['skp2'], "db_pegawai.pegskp");
            }
            if(isset($datapost['sk_cpns'])){
                $this->verifBerkas($datapost['sk_cpns'], "db_pegawai.pegberkaspns");
            }
            if(isset($datapost['sk_pns'])){
                $this->verifBerkas($datapost['sk_pns'], "db_pegawai.pegberkaspns");
            }
            if(isset($datapost['diklat'])){
                $this->verifBerkas($datapost['diklat'], "db_pegawai.pegdiklat");
            }
            if(isset($datapost['sk_pangkat']) && $datapost['sk_pangkat'] != ""){
                $this->verifBerkas($datapost['sk_pangkat'], "db_pegawai.pegpangkat");
                $this->updatePangkat($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['sk_jabatan']) && $datapost['sk_jabatan'] != ""){
                $this->verifBerkas($datapost['sk_jabatan'], "db_pegawai.pegjabatan");
                $this->updateJabatan($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['sk_jabatan_fungsional']) && $datapost['sk_jabatan_fungsional'] != ""){
                $this->verifBerkas($datapost['sk_jabatan_fungsional'], "db_pegawai.pegjabatan");
                $this->updateJabatan($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['sk_jabatan_fungsional_pertama']) && $datapost['sk_jabatan_fungsional_pertama'] != ""){
                $this->verifBerkas($datapost['sk_jabatan_fungsional_pertama'], "db_pegawai.pegjabatan");
                $this->updateJabatan($dataPengajuan[0]['id_peg']);
            }
            if(isset($datapost['ijazah_cpns'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }

            if(isset($datapost['ijazah_s_penyesuaian'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }
            if(isset($datapost['ijazah_penyesuaian'])){
                $this->verifBerkas($datapost['ijazah_cpns'], "db_pegawai.pegpendidikan");
            }
            if(isset($datapost['ijazah'])){
                $this->verifBerkas($datapost['ijazah'], "db_pegawai.pegpendidikan");
            }

            
        $tambahan = "";

        } else if($dataPengajuan[0]['status'] == 5){
            $status = "Berkas Tidak Lengkap";
            $statusForMessage = "ditolak";
            $tambahan = "Silahkan Perbaiki Berkas Persyaratan dan klik Tombol Ajukan Kembali Pada bagian riwayat layanan agar pengajuan layanan dapat diverifikasi kembali di BKPSDM.";
        }

        if($dataPengajuan[0]['id_m_layanan'] == 6 || $dataPengajuan[0]['id_m_layanan'] == 7 || $dataPengajuan[0]['id_m_layanan'] == 8 || $dataPengajuan[0]['id_m_layanan'] == 9){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PANGKAT]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Kenaikan Pangkat anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\n".$tambahan."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Pangkat";
        } else if($dataPengajuan[0]['id_m_layanan'] == 10){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PERBAIKAN DATA KEPEGAWAIAN]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\Pengajuan Layanan Perbaikan Data Kepegawaian anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Perbaikan Data Kepegawaian";
        } else if($dataPengajuan[0]['id_m_layanan'] == 11){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN PERMOHONAN SALINAN SK]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Permohonan Salinan SK anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Permohonan Salinan SK";
        } else if($dataPengajuan[0]['id_m_layanan'] == 18){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN UJIAN DINAS TINGKAT I]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Ujian Dinas Tingkat I anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Ujian Dinas Tingkat I";
        } else if($dataPengajuan[0]['id_m_layanan'] == 19){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN UJIAN DINAS TINGKAT II]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Ujian Dinas Tingkat II anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Ujian Dinas Tingkat II";
        } else if($dataPengajuan[0]['id_m_layanan'] == 20){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN UJIAN PENYESUAIAN KENAIKAN PANGKAT]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Ujian Penyesuaian Kenaikan Pangkat anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Ujian Penyesuaian Kenaikan Pangkat";
        } else if($dataPengajuan[0]['id_m_layanan'] == 12 || $dataPengajuan[0]['id_m_layanan'] == 13 || $dataPengajuan[0]['id_m_layanan'] == 14 || $dataPengajuan[0]['id_m_layanan'] == 15 || $dataPengajuan[0]['id_m_layanan'] == 16 || $dataPengajuan[0]['id_m_layanan'] == 30 || $dataPengajuan[0]['id_m_layanan'] == 31){
            $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN JABATAN FUNGSIONAL]*\n\nSelamat ".greeting()." ".getNamaPegawaiFull($dataPengajuan[0]).".\n\nPengajuan Layanan Jabatan Fungsional anda tanggal ".formatDateNamaBulan($dataPengajuan[0]['tanggal_usul'])." telah ".$statusForMessage.".\n\nStatus: ".$status."\nCatatan Verifikator : ".$dataPengajuan[0]['keterangan']."\n\n".$tambahan."\n\nTerima Kasih\n*BKPSDM Kota Manado*";
            $jenislayanan = "Ujian Penyesuaian Kenaikan Pangkat";
        }
       
        $cronWaNextVerifikator = [
                    'sendTo' => convertPhoneNumber($dataPengajuan[0]['handphone']),
                    'message' => trim($message.FOOTER_MESSAGE_CUTI),
                    'type' => 'text',
                    'jenis_layanan' =>  $jenislayanan,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_cron_wa', $cronWaNextVerifikator);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    function verifBerkas($id,$tabel){
        $data["status"] = 2;
        $this->db->where('id', $id)
        ->update($tabel, $data);
    }

   


    public function batalVerifikasiPengajuanLayanan(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $id_usul = $datapost['id_batal'];

         $dataPengajuan = $this->db->select('*')
                ->from('t_layanan a')
                ->where('a.id', $id_usul)
                ->get()->result_array();

        $data["status"] = 0; 
        $data["keterangan"] = "";
        $this->db->where('id', $id_usul)
                ->update('t_layanan', $data);


        
        $dataDP["flag_active"] = 0;
        $this->db->where('random_string', $dataPengajuan[0]['random_string'])
                 ->where('id_m_jenis_disiplin_kerja', 15)
                ->update('t_dokumen_pendukung', $dataDP);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function kerjakanPengajuanLayanan(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        $this->db->trans_begin();
        $id_usul = $datapost['id_usul'];
        $id = $datapost['id'];
        if($id == 1){
            $data["id_m_user_verif"] = $this->general_library->getId();
        } else {
            $data["id_m_user_verif"] = 0;
        }
        $this->db->where('id', $id_usul)
                ->update('t_layanan', $data);
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }


    public function uploadSKLayanan()
	{

        $this->db->trans_begin();
        $id_dok = $this->input->post('id_dokumen');
        $create_nama_file =  $this->prosesName($id_dok);
        $target_dir = null;

        if($id_dok == 101){
         $dataFile['nama_file'] =  "-";
		 $result		        = $this->insertUploadSkLayanan($dataFile);
         $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        } else {
        if($this->input->post('id_dokumen') == 4){
            $target_dir						= './arsipelektronik/';
        } else if($this->input->post('id_dokumen') == 7){
            $target_dir						= './arsipgjberkala/';
        } else if($this->input->post('id_dokumen') == 5){
            $target_dir						= './arsipskp/';
        } else if($this->input->post('id_dokumen') == 20){
            $target_dir						= './arsipdiklat/';
        } else if($this->input->post('id_dokumen') == 8){
            $target_dir						= './arsipjabatan/';
        } else if($this->input->post('id_dokumen') == 17){
            $target_dir						= './arsipcuti/';
        } else if($this->input->post('id_dokumen') == 6){
            $target_dir						= './arsippendidikan/';
        } else if($this->input->post('id_dokumen') == 2){
            $target_dir						= './arsipberkaspns/';
        } else if($this->input->post('id_dokumen') == 41){
            $target_dir						= './arsipsumpah/';
        } else if($this->input->post('id_dokumen') == 18){
            $target_dir						= './arsipdisiplin/';
        } else if($this->input->post('id_dokumen') == 46){
            $target_dir						= './arsipperbaikandata/';
        } else if($this->input->post('id_dokumen') == 101){
            $target_dir						= './arsippeningkatanpenambahangelar/';
        } else if($this->input->post('id_dokumen') == 14){
            $target_dir						= './arsiplain/';
        } else if($this->input->post('jenis_organisasi')){
            $target_dir						= './arsiporganisasi/';
        } else if($this->input->post('pegpenghargaan')){
            $target_dir						= './arsippenghargaan/';
        } else if($this->input->post('jenispenugasan')){
            $target_dir						= './arsippenugasan/';
        } 
        
        

		$random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $filename = str_replace(' ', '', $random_number.$create_nama_file);
        $nama_file =  $filename;
		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = '*';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE; 
        $config['file_name']            = "$nama_file.pdf";

		$this->load->library('upload', $config);
		if (!$this->upload->do_upload('file')) {
			$data['error']    = strip_tags($this->upload->display_errors());
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'eror' => $data['error']);
            return $res;
		} else {
			$dataFile 			= $this->upload->data();
            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);
            $dataFile['nama_file'] =  "$nama_file.pdf";
            $dataFile['base64'] =  $base64;
			$result		        = $this->insertUploadSkLayanan($dataFile);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}

        }
    
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }
    return $res;
        
	}

    function insertUploadSkLayanan($data)
    {
          
        $id_peg =  $this->input->post('id_pegawai');
        $id_dok  = $this->input->post('id_dokumen');
        $id_usul  = $this->input->post('id_usul');


       

        // $pegawai = $this->db->select('*')
        //         ->from('db_pegawai.pegawai a')
        //         ->where('a.id_peg', $id_peg)
        //         ->get()->row_array();
        
        if($id_dok == 4){
        //PANGKAT   
        $tgl_sk = date("Y-m-d", strtotime($this->input->post('tanggal_sk')));
        $tmt_pangkat = date("Y-m-d", strtotime($this->input->post('tmt_pangkat')));
        $dataInsert['id_pegawai']     = $id_peg;
        $dataInsert['jenispengangkatan']      = $this->input->post('jenis_pengangkatan');
        $dataInsert['pangkat']      = $this->input->post('pangkat');
        $dataInsert['masakerjapangkat']     =$this->input->post('masa_kerja');
        $dataInsert['pejabat']      = $this->input->post('pejabat');
        $dataInsert['nosk']      = $this->input->post('no_sk');
        $dataInsert['tglsk']      = $tgl_sk;
        $dataInsert['gambarsk']      = $data['nama_file'];
        $dataInsert['tmtpangkat']      = $tmt_pangkat;
        $dataInsert['created_by']      = $this->general_library->getId();
        $dataInsert['status']      = 2;
        $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
        $result = $this->db->insert('db_pegawai.pegpangkat', $dataInsert);
        $id_insert_dok = $this->db->insert_id();

        // $this->updatePangkat($id_peg);

        $dataUpdate['status'] = 10;
        $dataUpdate["tanggal_usul_bkad"] =  date("Y-m-d h:i:s");
        $dataUpdate['reference_id_dok'] = $id_insert_dok;
        $url_file = "arsipelektronik/".$data['nama_file'];
      
        $this->db->where('id', $id_usul)
                ->update('t_layanan', $dataUpdate);

        $dataLayanan = $this->db->select('c.*,a.*')
                ->from('t_layanan a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                // ->join('db_pegawai.pegpangkat d', 'a.reference_id_dok = d.id')
                // ->join('db_pegawai.pangkat e', 'd.id_pegpangkat = e.id_pangkat')
                ->where('a.id', $id_usul)
                ->get()->row_array();
        // dd($dataLayanan);

        $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\n SK Kenaikan Pangkat Anda telah tersimpan dan bisa didownload pada Aplikasi Siladen anda serta telah diteruskan ke Operator SIMGAJI Perangkat Daerah. Apabila terjadi kesalahan pada SK ,silahkan menghubungi BKPSDM.\n\nStatus  : *Input Operator SIMGAJI*\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
        $cronWa = [
                    'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                    'message' => $caption,
                    'filename' => "SK KENAIKAN PANGKAT.pdf",
                    'fileurl' => $url_file,
                    'type' => 'document',
                    'jenis_layanan' => 'Pangkat'
                ];
                $this->db->insert('t_cron_wa', $cronWa);

         $notifikasi = [
                    'id_m_user' => $dataLayanan['id_m_user'],
                    'jenis_notifikasi' => 'notifikasi_layanan',
                    'judul_notifikasi' => 'Notifikasi layanan',
                    'pesan' =>  $caption,
                    'link_href' =>  'notifikasi-pegawai',
                    'fa_icon'  =>  'fa fa-check',
                    'icon_color' =>  'green',
                    'flag_read'  =>  0,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_notifikasi', $notifikasi);

        // PANGKAT
        // GAJI BERKALA
        } else if($id_dok == 7){
            $id  = $this->input->post('id_tkgb');
            $dataKgb = $this->db->select('*, c.id as id_m_user')
                ->from('t_gajiberkala a')
                ->join('db_pegawai.pegawai b', 'b.id_peg = a.id_pegawai')
                ->join('m_user c', 'c.username = b.nipbaru_ws')
                ->where('a.id', $id)
                ->where('c.flag_active', 1)
                ->get()->result_array();
            
            $datainsKgb["id_pegawai"] = $dataKgb[0]['id_pegawai'];
            $datainsKgb["pangkat"] = $dataKgb[0]['pangkat'];
            $datainsKgb["masakerja"] =$dataKgb[0]['masakerja'];
            $datainsKgb["pejabat"] = "Wali Kota Manado";
            $datainsKgb["nosk"] = $dataKgb[0]['nosk'];
            $datainsKgb["tglsk"] = $dataKgb[0]['tglsk'];
            $datainsKgb["tmtgajiberkala"] = $dataKgb[0]['tmtgajiberkala'];
            $datainsKgb["gajilama"] = $dataKgb[0]['gajilama'];
            $datainsKgb["gajibaru"] = $dataKgb[0]['gajibaru'];
            $datainsKgb["status"] = 2;
            $datainsKgb["gambarsk"] = $data['file_name'];
            $url_file = "arsipgjberkala/".$data['nama_file'];


            if($dataKgb[0]['statuspeg'] == "1" || $dataKgb[0]['statuspeg'] == "2"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+2 years', strtotime($dataKgb[0]['tmtgajiberkala'])));
            } else if($dataKgb[0]['statuspeg'] == "3") {
            if($dataKgb[0]['pangkat'] == "55"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+2 years', strtotime($dataKgb[0]['tmtgajiberkala'])));
            }
            if($dataKgb[0]['pangkat'] == "57"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+2 years', strtotime($dataKgb[0]['tmtgajiberkala'])));
            }
            if($dataKgb[0]['pangkat'] == "59" || $dataKgb[0]['pangkat'] == "60"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+2 years', strtotime($dataKgb[0]['tmtgajiberkala'])));
            }
            } 
            

                        
            $this->db->insert('db_pegawai.peggajiberkala', $datainsKgb);
            $id_peggajiberkala = $this->db->insert_id();
            $datainsKgb["id_peggajiberkala"] = $id_peggajiberkala;
            $datainsKgb["status"] = 3;
            $this->db->where('id', $id)
            ->update('t_gajiberkala', $datainsKgb);

            $dataUpdatePeg["catatan_berkala"] = "";
            $dataUpdatePeg["tmtgjberkalaberikut"] = $tmtgjberkalaberikut;
            $this->db->where('id_peg', $dataKgb[0]['id_pegawai'])
            ->update('db_pegawai.pegawai', $dataUpdatePeg);
            
            $this->updateBerkala($dataKgb[0]['id_pegawai']);
            $result = array('msg' => 'Data berhasil disimpan', 'success' => true);



            // $dataLayanan = $this->db->select('c.*,a.*')
            //     ->from('t_layanan a')
            //     ->join('m_user b', 'a.id_m_user = b.id')
            //     ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
            //     ->where('a.id', $id_usul)
            //     ->get()->row_array();
        
        

        $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataKgb[0]).",\nSK Kenaikan Gaji Berkala Anda telah tersimpan dan bisa didownload pada Aplikasi Siladen anda serta telah diteruskan ke Operator SIMGAJI Perangkat Daerah. Apabila terjadi kesalahan pada SK ini,silahkan menghubungi BKPSDM.\n\nStatus  : *Input Operator SIMGAJI*\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
        $cronWa = [
                    'sendTo' => convertPhoneNumber($dataKgb[0]['handphone']),
                    'message' => $caption,
                    'filename' => "SK KENAIKAN GAJI BERKALA.pdf",
                    'fileurl' => $url_file,
                    'type' => 'document',
                    'jenis_layanan' => 'Gaji Berkala'
                ];
                $this->db->insert('t_cron_wa', $cronWa);

        $notifikasi = [
                    'id_m_user' => $dataKgb[0]['id_m_user'],
                    'jenis_notifikasi' => 'notifikasi_layanan',
                    'judul_notifikasi' => 'Notifikasi layanan',
                    'pesan' =>  $caption,
                    'link_href' =>  'notifikasi-pegawai',
                    'fa_icon'  =>  'fa fa-check',
                    'icon_color' =>  'green',
                    'flag_read'  =>  0,
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_notifikasi', $notifikasi);

        // GAJI BERKALA
        } else if($id_dok == 46){
        // PERBAIKAN DATA
            $id  = $this->input->post('id_layanan');
              $dataLayanan = $this->db->select('c.*,a.*')
                ->from('t_layanan a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->where('a.id', $id)
                ->get()->row_array();
            
            $datains["dokumen_layanan"] = $data['file_name'];
            $datains["status"] = 3;
            $url_file = "arsipperbaikandata/".$data['nama_file'];
            $this->db->where('id', $id)
            ->update('t_layanan', $datains);
        
        $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nBerikut kami lampirkan SK Perbaikan Data Kepegawaian Anda, File SK ini telah tersimpan dan bisa didownload melalui Aplikasi Siladen pada riwayat layanan perbaikan data kepegawaian anda.\n\nStatus  : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
        $cronWa = [
                    'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                    'message' => $caption,
                    'filename' => "SK_PERBAIKAN_DATA.pdf",
                    'fileurl' => $url_file,
                    'type' => 'document',
                    'jenis_layanan' => 'Perbaikan Data'
                ];
                $this->db->insert('t_cron_wa', $cronWa);
        $result = array('msg' => 'Data berhasil disimpan', 'success' => true);
        // PERBAIKAN DATA
        } else if($id_dok == 101){
        // PENINGKATAN PENDIDIKAN / PENAMBAHAN GELAR
                // dd($data);
                $id  = $this->input->post('id_layanan');
                $dataLayanan = $this->db->select('c.*,a.*')
                    ->from('t_layanan a')
                    ->join('m_user b', 'a.id_m_user = b.id')
                    ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                    ->where('a.id', $id)
                    ->get()->row_array();
                
                // $datains["dokumen_layanan"] = $data['nama_file'];
                $datains["status"] = 3;
                // $url_file = "arsippeningkatanpenambahangelar/".$data['nama_file'];
                $this->db->where('id', $id)
                ->update('t_layanan', $datains);

                $datapeg["gelar1"] = $this->input->post('edit_gelar1');
                $datapeg["gelar2"] = $this->input->post('edit_gelar2');
                $this->db->where('id_peg', $dataLayanan['id_peg'])
                ->update('db_pegawai.pegawai', $datapeg);

                $this->updatePendidikan($dataLayanan['id_peg']);
            
            $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nUsulan Peningkatan Pendidikan / Penambahan Gelar telah selesai dan Riwayat Pendidikan/Gelar Anda telah ditambahkan ke Profil Aplikasi Siladen dan SIASN BKN.\n\nStatus  : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
            $cronWa = [
                        'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                        'message' => $caption,
                        'filename' => "SK_Peningkatan_Pendidikan_Penambahan_Gelar.pdf",
                        // 'fileurl' => $url_file,
                        'type' => 'document',
                        'jenis_layanan' => 'Perbaikan Data'
                    ];
                    $this->db->insert('t_cron_wa', $cronWa);
            $result = array('msg' => 'Data berhasil disimpan', 'success' => true);
            // PENINGKATAN PENDIDIKAN / PENAMBAHAN GELAR
            } else if($id_dok == 8){
            //JABATAN   

            if($this->input->post('myCheck')) {
                $id_jabatan = "";
                $nama_jabatan = $this->input->post('jabatan_lama');
            } else {
                $str = $this->input->post('jabatan_nama');
                $newStr = explode(";", $str);
                $id_jabatan = $newStr[0];
                $nama_jabatan = $newStr[1];
            }

            $skpd = $this->input->post('jabatan_unitkerja');
            $newSkpd = explode("/", $skpd);
            $id_skpd = $newSkpd[0];
            $nama_skpd = $newSkpd[1];

            $tgl_sk = date("Y-m-d", strtotime($this->input->post('jabatan_tanggal_sk')));
            $tmt_jabatan = date("Y-m-d", strtotime($this->input->post('jabatan_tmt')));
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['nm_jabatan']      = $nama_jabatan;
            $dataInsert['id_jabatan']      = $id_jabatan;
            $dataInsert['tmtjabatan']     =$tmt_jabatan;
            $dataInsert['jenisjabatan']      = $this->input->post('jabatan_jenis');
            $dataInsert['statusjabatan']      = $this->input->post('jabatan_status');
            $dataInsert['pejabat']      = $this->input->post('jabatan_pejabat');
            $dataInsert['eselon']      = $this->input->post('jabatan_eselon');
            $dataInsert['nosk']      = $this->input->post('jabatan_no_sk');
            $dataInsert['angkakredit']      = $this->input->post('jabatan_angka_kredit');
            $dataInsert['ket']      = $this->input->post('jabatan_keterangan');
            $dataInsert['id_unor_siasn']      = $this->input->post('id_unor_siasn');
            $dataInsert['tglsk']      = $tgl_sk;
            $dataInsert['skpd']      = $nama_skpd;
            $dataInsert['id_unitkerja']      = $id_skpd;
            $dataInsert['alamatskpd']      = "";
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['status']      = 2;
            $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
            $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            $result = $this->db->insert('db_pegawai.pegjabatan', $dataInsert);
            $id_insert_dok = $this->db->insert_id();
    
            $this->updateJabatan($id_peg);
    
            $dataUpdate['status'] = 6;
            $dataUpdate['reference_id_dok'] = $id_insert_dok;
            $url_file = "arsipjabatan/".$data['nama_file'];
          
            $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdate);
    
            $dataLayanan = $this->db->select('c.*,a.*')
                    ->from('t_layanan a')
                    ->join('m_user b', 'a.id_m_user = b.id')
                    ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                    ->where('a.id', $id_usul)
                    ->get()->row_array();
            
    
            $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nBerikut kami lampirkan SK Jabatan Anda, File SK ini telah tersimpan dan bisa didownload pada Aplikasi Siladen anda serta telah diteruskan ke BKAD Kota Manado. Apabila terjadi kesalahan pada SK ini,silahkan kirim pesan dinomor WA ini.\n\nPosisi Usulan : BKAD\nStatus  : *Proses Di BKAD*\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
            $cronWa = [
                        'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                        'message' => $caption,
                        'filename' => "SK JABATAN.pdf",
                        'fileurl' => $url_file,
                        'type' => 'document',
                        'jenis_layanan' => 'Jabatan Fungsional'
                    ];
                    $this->db->insert('t_cron_wa', $cronWa);
            // JABATAN
            
            } else  if($id_dok == 17){
            // CUTI BESAR   
            $dataInsert['id_pegawai']     = $id_peg;
            $dataInsert['jeniscuti']      = $this->input->post('cuti_jenis');
            $dataInsert['lamacuti']      = "0";
            $dataInsert['tglmulai']      = $this->input->post('cuti_tglmulai');
            $dataInsert['tglselesai']      = $this->input->post('cuti_tglselesai');
            $dataInsert['nosttpp']      = $this->input->post('cuti_nosurat');
            $dataInsert['tglsttpp']      = $this->input->post('cuti_tglsurat');
            $dataInsert['gambarsk']      = $data['nama_file'];
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['status']      = 2;
            $dataInsert['tanggal_verif']      = date('Y-m-d H:i:s');
            $dataInsert['id_m_user_verif']      = $this->general_library->getId();
            // dd($dataInsert);
            $result = $this->db->insert('db_pegawai.pegcuti', $dataInsert);
             $id_insert_dok = $this->db->insert_id();

            $dataUpdate['status'] = 3;
            $dataUpdate['reference_id_dok'] = $id_insert_dok;
             $url_file = "arsipcuti/".$data['nama_file'];
            $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdate);

             $dataLayanan = $this->db->select('c.*,a.*')
                    ->from('t_layanan a')
                    ->join('m_user b', 'a.id_m_user = b.id')
                    ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                    ->where('a.id', $id_usul)
                    ->get()->row_array();
            
    
            $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nBerikut kami lampirkan SK Cuti Besar anda, File SK ini telah tersimpan dan bisa didownload pada Aplikasi Siladen anda serta telah diteruskan ke BKAD Kota Manado. Apabila terjadi kesalahan pada SK ini,silahkan kirim pesan dinomor WA ini.\n\nPosisi Usulan : BKAD\nStatus  : *Proses Di BKAD*\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
            $cronWa = [
                        'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                        'message' => $caption,
                        'filename' => "SK CUTI BESAR.pdf",
                        'fileurl' => $url_file,
                        'type' => 'document',
                        'jenis_layanan' => 'Cuti'
                    ];
                    $this->db->insert('t_cron_wa', $cronWa);
            // CUTI BESAR
            
            }
       
        return $result;
    }


    public function deleteFileLayanan($id_usul,$reference_id_dok,$id_m_layanan, $id_pegawai){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $this->db->trans_begin();
       
        $dataLayanan = $this->db->select('c.*,a.*')
        ->from('t_layanan a')
        ->join('m_user b', 'a.id_m_user = b.id')
        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
        ->where('a.id', $id_usul)
        ->get()->row_array();

        // PANGKAT 
        if($id_m_layanan == 6 || $id_m_layanan == 7 || $id_m_layanan == 8 || $id_m_layanan == 9 || $id_m_layanan == 29){
        $data["status"] = 8;
        $data["reference_id_dok"] = null; 
        $this->db->where('id', $id_usul)
                    ->update('t_layanan', $data);
                  
        $this->db->where('id', $reference_id_dok)
                    ->update('db_pegawai.pegpangkat', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
        $this->updatePangkat($dataLayanan['id_peg']);
        }
         // PANGKAT

        // GAJI BERKALA 
        if($id_m_layanan == 90){
            $data["id_peggajiberkala"] = null; 
            $data["status"] = 1;
            $this->db->where('id', $id_usul)
                        ->update('t_gajiberkala', $data);
                      
            $this->db->where('id', $reference_id_dok)
                        ->update('db_pegawai.peggajiberkala', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
            $this->updateBerkala($id_pegawai);
            }
        // GAJI BERKALA
        // JABATAN 
        if($id_m_layanan == 12 || $id_m_layanan == 13 || $id_m_layanan == 14 || $id_m_layanan == 15 || $id_m_layanan == 16 || $id_m_layanan == 30){
            $data["reference_id_dok"] = null; 
            $data["status"] = 4; 
            $this->db->where('id', $id_usul)
                        ->update('t_layanan', $data);
                      
            $this->db->where('id', $reference_id_dok)
                        ->update('db_pegawai.pegjabatan', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
            $this->updateJabatan($dataLayanan['id_peg']);
            }
        // JABATAN
        // PENINGKATAN PENDIDIKAN / PENAMBAHANAN GELAR
        if($id_m_layanan == 21){
            $data["dokumen_layanan"] = null; 
            $data["status"] = 7; 
            $this->db->where('id', $id_usul)
                        ->update('t_layanan', $data);
            }
        // PENINGKATAN PENDIDIKAN / PENAMBAHANAN GELAR
        // PIDANA HUKDIS

            if($id_m_layanan == 23){
            $this->db->where('id', $dataLayanan['reference_id_hd'])
                    ->update('db_pegawai.pegarsip', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
            
            $this->db->where('id', $dataLayanan['reference_id_pidana'])
                    ->update('db_pegawai.pegarsip', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);

            $data["reference_id_hd"] = null; 
            $data["reference_id_pidana"] = null; 
            $data["status"] = 1; 
            $this->db->where('id', $id_usul)
                        ->update('t_layanan', $data);
            }
        // PIDANA HUKDIS
        // SUKET TIDAK TUBEL 
        if($id_m_layanan == 24 || $id_m_layanan == 27 || $id_m_layanan == 25 || $id_m_layanan == 26){
        $data["status"] = 1; 
        $data["reference_id_dok"] = null; 
        $this->db->where('id', $id_usul)
                    ->update('t_layanan', $data);
                  
        $this->db->where('id', $reference_id_dok)
                    ->update('db_pegawai.pegarsip', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
        }
        // SUKET TIDAK TUBEL
        // CUTI BESAR
        if($id_m_layanan == 34){
        $data["status"] = 1; 
        $data["reference_id_dok"] = null; 
        $this->db->where('id', $id_usul)
                    ->update('t_layanan', $data);
                  
        $this->db->where('id', $reference_id_dok)
                    ->update('db_pegawai.pegcuti', ['flag_active' => 0, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
        }
        // CUTI BESAR

        // DISPENSASI
        if($id_m_layanan == 39){
        $data["status"] = 1; 
        $data["reference_id_dok"] = null; 
        $dateString = $dataLayanan['tanggal_dispen_mulai'];
        $date = new DateTime($dateString);
        $tanggal = $date->format('j');
        $bulan = $date->format('n'); 

        $this->db->where('id', $id_usul)
                    ->update('t_layanan', $data);

        
        $hariKerja = countHariKerjaDateToDate($dataLayanan['tanggal_dispen_mulai'], $dataLayanan['tanggal_dispen_selesai']);
        if($hariKerja){
                        $i = 0;
                        foreach($hariKerja[3] as $h){
                            $explode = explode("-", $h);
                            $this->db->where('id_m_user', $dataLayanan['id_m_user'])
                                    ->where('tanggal',  $explode[2])
                                    ->where('bulan', $explode[1])
                                    ->where('tahun', $explode[0])
                            ->update('t_dokumen_pendukung', ['dokumen_pendukung' => null, 'url_outside' => null, 'updated_by' => $this->general_library->getId() ? $this->general_library->getId() : 0]);
                            $i++;
                        }
                    }
       
        }
        // DISPENSASI
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function getDokumenDiklatForVerifLayanan()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('jenisdiklat', "00")
        ->where('jenjang_diklat', 2)
        ->where('flag_active', 1)
        ->where_in('status', [1,2])
        ->order_by('id', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegdiklat');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function deletePltPlh($id){
        
    }
    

    public function kirimBkad($id_usul,$status){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $this->db->trans_begin();

            $data["status"] = $status; 
            $data["tanggal_usul_bkad"] =  date("Y-m-d h:i:s");

            $this->db->where('id', $id_usul)
                    ->update('t_layanan', $data);
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function kirimBerkalaBkad($id_usul,$status){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $this->db->trans_begin();

            $data["status"] = $status; 
            $data["tanggal_usul_bkad"] =  date("Y-m-d");
            $this->db->where('id', $id_usul)
                    ->update('t_gajiberkala', $data);
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    // public function searchUsulPangkatBkad(){
    //     $data = $this->input->post();
    //     $this->db->select('*, a.status as status_layanan, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan')
    //             ->from('t_layanan a')
    //             ->join('m_user d', 'a.id_m_user = d.id')
    //             ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
    //             ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
    //             ->join('db_pegawai.pegpangkat g', 'g.id = a.reference_id_dok','left')
    //             ->where('a.flag_active', 1)
    //             // ->where('a.status', 3)
    //             ->where_in('a.id_m_layanan', [6,7,8,9])
    //             ->order_by('g.tmtpangkat', 'desc');
    //             if(isset($data['status_pengajuan']) && $data['status_pengajuan'] != ""){
    //                 $this->db->where('a.status', $data['status_pengajuan']);
    //             } else {
    //                 $this->db->where_in('a.status', [3,4,5]);
    //             }
               
    //     return $this->db->get()->result_array();
    // }

       public function searchUsulPangkatBkad(){
        $data = $this->input->post();
        $this->db->select('*, a.status as status_layanan, a.created_date as tanggal_pengajuan, a.id as id_pengajuan, a.status as status_pengajuan, a.created_date as tanggal_pengajuan')
                ->from('t_layanan a')
                ->join('m_user d', 'a.id_m_user = d.id')
                ->join('db_pegawai.pegawai e', 'd.username = e.nipbaru_ws')
                ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
                ->join('db_pegawai.pegpangkat g', 'g.id = a.reference_id_dok','left')
                ->where('a.flag_active', 1)
                ->where_in('a.id_m_layanan', [6,7,8,9,29,41])
                ->order_by('g.tmtpangkat', 'desc');
                 if($this->general_library->isHakAkses('verifikasi_pangkat_bkad') || $this->general_library->isAdminAplikasi()){
                     if($data['status_pengajuan'] == ""){
                    $this->db->where_in('a.status', [4,5,6]);
                     } else {
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                     }
                } else if($this->general_library->isHakAkses('verifikasi_berkala_opd')) {
                // Setda
                if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerjamaster'] == '1000000'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['1000000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['1000000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // Pendidikan
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '3010000'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['8010000','8020000','8000000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['8010000','8020000','8000000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // Kesehatan
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '3012000'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['6000000','7005000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['6000000','7005000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Malalayang 
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5009001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5009000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5009000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                 // kecamatan Bunaken 
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5001001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5001000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5001000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Tuminting 
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5002001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5002000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5002000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Singkil
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5003001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5003000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5003000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Wenang
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5004001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5004000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5004000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Tikala
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5005001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5005000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5005000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Sario
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5006001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5006000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5006000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Wanea
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5007001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5007000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5007000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Mapanget
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5008001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5008000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5008000']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Paal dua
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5010001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5010001']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5010001']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                // kecamatan Bunaken Kepulauan
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5011001'){
                    if($data['status_pengajuan'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5011001']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5011001']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                } else {
                    if($data['status_pengajuan'] == ""){
                    $this->db->where('e.skpd', $this->general_library->getDataUnitKerjaPegawai()['id_unitkerja']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where('e.skpd', $this->general_library->getDataUnitKerjaPegawai()['id_unitkerja']);
                    $this->db->where_in('a.status', $data['status_pengajuan']);
                    }
                    
                }
                }
               
        return $this->db->get()->result_array();
    }

    public function verifikasiBerkalaBkadItem(){
        $data = $this->input->post();
            // dd($this->general_library->getDataUnitKerjaPegawai()['id_unitkerjamaster']);
       
        $this->db->select('*, a.tmtgajiberkala as tmtkgb, a.status as status_berkala, a.id as id_berkala')
                ->from('t_gajiberkala a')
                ->join('db_pegawai.pegawai e', 'a.id_pegawai = e.id_peg')
                ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
                ->join('db_pegawai.peggajiberkala g', 'g.id = a.id_peggajiberkala','left')
                ->where('a.flag_active', 1)
                // ->where('a.status', 3)
                ->order_by('a.tmtgajiberkala', 'asc');
             
                // if(isset($data['status_berkala']) && $data['status_berkala'] != ""){
                //     $this->db->where('a.status', $data['status_berkala']);
                // } else 

                if($this->general_library->isHakAkses('verifikasi_pangkat_bkad') || $this->general_library->isAdminAplikasi()){
                     if($data['status_berkala'] == ""){
                    $this->db->where_in('a.status', [4,5,6]);
                     } else {
                    $this->db->where_in('a.status', $data['status_berkala']);
                     }
                } else if($this->general_library->isHakAkses('verifikasi_berkala_opd')) {
                // Setda
                if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerjamaster'] == '1000000'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['1000000','2000000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['1000000','2000000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // Pendidikan
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '3010000'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['8010000','8020000','8000000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['8010000','8020000','8000000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // Kesehatan
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '3012000'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['6000000','7005000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['6000000','7005000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Malalayang 
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5009001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5009000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5009000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                 // kecamatan Bunaken 
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5001001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5001000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5001000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Tuminting 
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5002001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5002000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5002000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Singkil
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5003001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5003000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5003000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Wenang
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5004001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5004000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5004000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Tikala
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5005001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5005000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5005000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Sario
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5006001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5006000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5006000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Wanea
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5007001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5007000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5007000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Mapanget
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5008001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5008000']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5008000']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Paal dua
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5010001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5010001']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5010001']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                // kecamatan Bunaken Kepulauan
                } else if($this->general_library->getDataUnitKerjaPegawai()['id_unitkerja'] == '5011001'){
                    if($data['status_berkala'] == ""){
                    $this->db->where_in('f.id_unitkerjamaster', ['5011001']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where_in('f.id_unitkerjamaster', ['5011001']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                } else {
                    if($data['status_berkala'] == ""){
                    $this->db->where('e.skpd', $this->general_library->getDataUnitKerjaPegawai()['id_unitkerja']);
                    $this->db->where_in('a.status', [3,5,6]);
                    } else {
                    $this->db->where('e.skpd', $this->general_library->getDataUnitKerjaPegawai()['id_unitkerja']);
                    $this->db->where_in('a.status', $data['status_berkala']);
                    }
                    
                }
                }
               
        return $this->db->get()->result_array();
    }


    public function submitVerifikasiPangkatBkad(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        
        $this->db->trans_begin();

          
        $id_pengajuan = $datapost['id_pengajuan'];
        $data["status"] = $datapost["status"];
        $data["keterangan_bkad"] = $datapost['keterangan'];
        $this->db->where('id', $id_pengajuan)
                ->update('t_layanan', $data);


        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function submitVerifikasiBerkalaBkad(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        
        $this->db->trans_begin();

          
        $id_berkala = $datapost['id_berkala'];
        $data["status"] = $datapost["status"];
        $data["keterangan_bkad"] = $datapost['keterangan'];
        $data["updated_by"] = $this->general_library->getId();
        $this->db->where('id', $id_berkala)
                ->update('t_gajiberkala', $data);


        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function insertUsulLayananNew2($id_m_layanan)
	{
       
        $this->db->trans_begin();
        $datapost = $this->input->post();

        if($id_m_layanan == 12 || $id_m_layanan == 13 || $id_m_layanan == 14 || $id_m_layanan == 15 || $id_m_layanan == 16 || $id_m_layanan == 30 || $id_m_layanan == 31){
        $cek =  $this->db->select('*')
        ->from('t_layanan a')
        ->where('a.id_m_user', $this->general_library->getId())
        ->where('a.flag_active', 1)
        ->where('a.id_m_layanan', $id_m_layanan)
        ->where_not_in('a.status', [6])
        ->get()->result_array();
        } else if($id_m_layanan == 6 || $id_m_layanan == 7 || $id_m_layanan == 8 || $id_m_layanan == 9) {
         $cek =  $this->db->select('*')
        ->from('t_layanan a')
        ->where('a.id_m_user', $this->general_library->getId())
        ->where('a.flag_active', 1)
        ->where('a.id_m_layanan', $id_m_layanan)
        ->where_in('a.status', [2,6])
        ->get()->result_array();
        } else if($id_m_layanan == 39) {

        // dd(explodeRangeDateNew($datapost['range_periode']));
        $tanggal = explodeRangeDateNew($datapost['range_periode']);

         $cek =  $this->db->select('*')
        ->from('t_layanan a')
        ->where('a.id_m_user', $this->general_library->getId())
        ->where('a.flag_active', 1)
        ->where('a.id_m_layanan', $id_m_layanan)
        ->where_in('a.status', [0,2])
        ->where('tanggal_dispen_mulai >=', $tanggal[0])
        ->where('tanggal_dispen_mulai <=', $tanggal[1])
        ->get()->result_array();
        } else {
        $cek =  $this->db->select('*')
        ->from('t_layanan a')
        ->where('a.id_m_user', $this->general_library->getId())
        ->where('a.flag_active', 1)
        ->where('a.id_m_layanan', $id_m_layanan)
        ->where_in('a.status', [0,2])
        ->get()->result_array();
        }
        // $cek =  $this->db->select('*')
        // ->from('t_layanan a')
        // ->where('a.id_m_user', $this->general_library->getId())
        // ->where('a.flag_active', 1)
        // ->where('a.id_m_layanan', $id_m_layanan)
        // ->where_in('a.status', [0,2])
        // ->get()->result_array();


        if($cek){
            $res = array('msg' => 'Sudah ada usul layanan', 'success' => false);
        } else {
            $nip = $this->input->post('nip');
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            if($id_m_layanan == 6 || $id_m_layanan == 7 || $id_m_layanan == 8 || $id_m_layanan == 9 || $id_m_layanan == 29){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/pangkat';
            } else if($id_m_layanan == 10){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/perbaikan_data';
            } else if($id_m_layanan == 11){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/permohonan_salinan_sk';
            } else if($id_m_layanan == 18){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/ujian_dinas';
            } else if($id_m_layanan == 19){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/ujian_dinas';
            } else if($id_m_layanan == 20){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/ujian_dinas';
            } else if($id_m_layanan == 12 || $id_m_layanan == 13 || $id_m_layanan == 14 || $id_m_layanan == 15 || $id_m_layanan == 16 || $id_m_layanan == 30 || $id_m_layanan == 31){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/jabatan_fungsional';
            } else if($id_m_layanan == 21){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/peningkatan_penambahan_gelar';
            } else if($id_m_layanan == 23){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/suratpidanahukdis';
            } else if($id_m_layanan == 24){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/suratkettidaktubel';
            }  else if($id_m_layanan == 27){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/suratrekompt';
            } else if($id_m_layanan == 25){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/tugasbelajar';
            } else if($id_m_layanan == 28){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/mutasi_pindah_masuk';
            } else if($id_m_layanan == 32){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/peninjauan_masa_kerja';
            } else if($id_m_layanan == 34){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/cuti_besar';
            } else if($id_m_layanan == 35){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/cpns_pns';
            } else if($id_m_layanan == 36 || $id_m_layanan == 37 || $id_m_layanan == 38){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/sayatalancana';
            } else if($id_m_layanan == 39){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/dispensasi';
                $tanggal = explodeRangeDateNew($datapost['range_periode']);
            } else if($id_m_layanan == 40){
                $nama_file = "rekomendasi_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/kontrak_pppk_pw';
            }    else {
                $nama_file = "pengantar_$nip"."_$random_number";
            }

            

            // $file2 = null;
            $filehd = null;
            $filepidana = null;
            $file3 = null;
            $file4 = null;
            $file5 = null;

            $this->load->library('upload');
            if(isset($_FILES['file2']['name'])){
                // $file2 = str_replace(' ', '', $_FILES['file2']['name']);
                if($id_m_layanan == 31){
                $filehd =  "surat_keterangan_guru_$nip"."_$random_number".".pdf";
                } else if($id_m_layanan == 15){
                $filehd =  "surat_pernyataan_bersedia_tidak_diangkat_jf_lagi_$nip"."_$random_number".".pdf";
                } else if($id_m_layanan == 34){
                $filehd =  "formulir_cuti_besar_$nip"."_$random_number".".pdf";
                } else if($id_m_layanan == 39){
                $filehd =  "surat_kegiatan_dispensasi_$nip"."_$random_number".".pdf";
                } else if($id_m_layanan == 40){
                $filehd =  "skp_$nip"."_$random_number".".pdf";
                } else {
                $filehd =  "surat_pernyataan_tidak_hd_$nip"."_$random_number".".pdf";
                }
                if($id_m_layanan == 23){
                $target_dir_hd	= './dokumen_layanan/suratpidanahukdis';
                } else if($id_m_layanan == 28){
                $target_dir_hd	= './dokumen_layanan/mutasi_pindah_masuk';
                } else if($id_m_layanan == 31){
                $target_dir_hd	= './dokumen_layanan/jabatan_fungsional';
                } else if($id_m_layanan == 34){
                $target_dir_hd	= './dokumen_layanan/cuti_besar';
                } else if($id_m_layanan == 39){
                $target_dir_hd	= './dokumen_layanan/dispensasi';
                } else if($id_m_layanan == 40){
                $target_dir_hd	= './dokumen_layanan/kontrak_pppk_pw';
                } else {
                $target_dir_hd	= './dokumen_layanan/jabatan_fungsional/surat_ket_hd';
                } 
            }

            if(isset($_FILES['file3']['name']) AND $_FILES['file3']['name'] != NULL){
                if($id_m_layanan == 28){
                $file3 =  "surat_rekom_asal_$nip"."_$random_number".".pdf";
                $target_dir3	= './dokumen_layanan/mutasi_pindah_masuk';
                } else {
                $file3 =  "surat_pernyataan_tidak_pidana_$nip"."_$random_number".".pdf";
                $target_dir3	= './dokumen_layanan/suratpidanahukdis';
                }
            } 

            if(isset($_FILES['file4']['name']) AND $_FILES['file4']['name'] != NULL){
                $file4 =  "surat_rekom_tujuan_$nip"."_$random_number".".pdf";
                $target_dir4	= './dokumen_layanan/mutasi_pindah_masuk';
            } 

            if(isset($_FILES['file5']['name']) AND $_FILES['file5']['name'] != NULL){
                $file5 =  "rekomendasi_$nip"."_$random_number".".pdf";
                $target_dir5	= './dokumen_layanan/mutasi_pindah_masuk';
            } 
            
          
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = "$nama_file.pdf";
            // $this->load->library('upload', $config);
            $this->upload->initialize($config);


            // coba upload file		
            if (!$this->upload->do_upload('file')) {
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                    $dataFile 			= $this->upload->data();
                    $dataUsul['id_m_user']      = $this->general_library->getId();
                    $dataUsul['created_by']      = $this->general_library->getId();
                    $dataUsul['id_m_layanan']      = $id_m_layanan;
                    $dataUsul['file_pengantar']      = "$nama_file.pdf";
                    $dataUsul['surat_pernyataan_tidak_hd']      = $filehd;
                    $dataUsul['surat_pernyataan_tidak_pidana']      = $file3;
                    if($id_m_layanan == 39){
                    $dataUsul['tanggal_dispen_mulai']      = $tanggal[0];
                    $dataUsul['tanggal_dispen_selesai']      = $tanggal[1];
                    }
                    if($id_m_layanan == 28){
                    $dataUsul['surat_rekom_asal']      = $file3;
                    $dataUsul['surat_rekom_tujuan']      = $file4;
                    $dataUsul['rekomendasi']      = $file5;
                    }
                    $this->db->insert('db_efort.t_layanan', $dataUsul);
                    $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

            if(isset($_FILES['file2']['name'])){
                $config_hd['upload_path']       = $target_dir_hd;
                $config_hd['allowed_types']     = 'pdf|application/pdf';
                $config_hd['encrypt_name']		= FALSE;
                $config_hd['overwrite']			= TRUE;
                $config_hd['detect_mime']		= TRUE;
                $config_hd['file_name']         = $filehd;
                $this->upload->initialize($config_hd);
                if (!$this->upload->do_upload('file2')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                }
            }
            if(isset($_FILES['file3']['name']) AND $_FILES['file3']['name'] != NULL ){
               
                $config_pidana['upload_path']       = $target_dir3;
                $config_pidana['allowed_types']     = 'pdf';
                $config_pidana['encrypt_name']		= FALSE;
                $config_pidana['overwrite']			= TRUE;
                $config_pidana['detect_mime']		= TRUE;
                $config_pidana['file_name']         = $file3;
                $this->upload->initialize($config_pidana);
                if (!$this->upload->do_upload('file3')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                }
            }

            if(isset($_FILES['file4']['name']) AND $_FILES['file4']['name'] != NULL ){
                $config_pidana['upload_path']       = $target_dir4;
                $config_pidana['allowed_types']     = 'pdf';
                $config_pidana['encrypt_name']		= FALSE;
                $config_pidana['overwrite']			= TRUE;
                $config_pidana['detect_mime']		= TRUE;
                $config_pidana['file_name']         = $file4;
                $this->upload->initialize($config_pidana);
                if (!$this->upload->do_upload('file4')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                }
            }

            if(isset($_FILES['file5']['name']) AND $_FILES['file5']['name'] != NULL ){
                $config_pidana['upload_path']       = $target_dir5;
                $config_pidana['allowed_types']     = 'pdf';
                $config_pidana['encrypt_name']		= FALSE;
                $config_pidana['overwrite']			= TRUE;
                $config_pidana['detect_mime']		= TRUE;
                $config_pidana['file_name']         = $file5;
                $this->upload->initialize($config_pidana);
                if (!$this->upload->do_upload('file5')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                }
            }

        }


       

   
        
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

     public function insertUsulLayananTubel($id_m_layanan)
	{
       
        $this->db->trans_begin();
    
      
        $cek =  $this->db->select('*')
        ->from('t_layanan a')
        ->where('a.id_m_user', $this->general_library->getId())
        ->where('a.flag_active', 1)
        ->where('a.id_m_layanan', $id_m_layanan)
        ->where_in('a.status', [0,2])
        ->get()->result_array();
        
      


        if($cek){
            $res = array('msg' => 'Sudah ada usul layanan', 'success' => false);
        } else {
            $nip = $this->input->post('nip');
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            if($id_m_layanan == 25){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/tugasbelajar';
            } else if($id_m_layanan == 26){
                $nama_file = "pengantar_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/tugasbelajarmandiri';
            } 

            // $file2 = null;
            $filehd = null;
            $filecltn = null;

            $this->load->library('upload');
            if(isset($_FILES['file2']['name'])){
                $filehd =  "surat_pernyataan_tidak_hd_$nip"."_$random_number".".pdf";
                $target_dir_hd	= './dokumen_layanan/tugasbelajar/surat_ket_hd';
            }

            if(isset($_FILES['file3']['name'])){
               $filecltn =  "surat_pernyataan_tidak_cltn_$nip"."_$random_number".".pdf";
               $target_dir_cltn	= './dokumen_layanan/tugasbelajar/suket_cltn';
            } 
            
          
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = "$nama_file.pdf";
            // $this->load->library('upload', $config);
            $this->upload->initialize($config);


            // coba upload file		
            if (!$this->upload->do_upload('file')) {
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                    $dataFile 			= $this->upload->data();
                    $dataUsul['id_m_user']      = $this->general_library->getId();
                    $dataUsul['created_by']      = $this->general_library->getId();
                    $dataUsul['id_m_layanan']      = $id_m_layanan;
                    $dataUsul['file_pengantar']      = "$nama_file.pdf";
                    $dataUsul['surat_pernyataan_tidak_hd']      = $filehd;
                    $dataUsul['surat_pernyataan_tidak_cltn']      = $filecltn;
                    
                    $this->db->insert('db_efort.t_layanan', $dataUsul);
                    $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

            if(isset($_FILES['file2']['name'])){
                $config_hd['upload_path']       = $target_dir;
                $config_hd['allowed_types']     = 'pdf';
                $config_hd['encrypt_name']		= FALSE;
                $config_hd['overwrite']			= TRUE;
                $config_hd['detect_mime']		= TRUE;
                $config_hd['file_name']         = $filehd;
                $this->upload->initialize($config_hd);
                if (!$this->upload->do_upload('file2')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                }
            }

            if(isset($_FILES['file3']['name'])){
                $config_pidana['upload_path']       = $target_dir;
                $config_pidana['allowed_types']     = 'pdf';
                $config_pidana['encrypt_name']		= FALSE;
                $config_pidana['overwrite']			= TRUE;
                $config_pidana['detect_mime']		= TRUE;
                $config_pidana['file_name']         = $filecltn;
                $this->upload->initialize($config_pidana);
                if (!$this->upload->do_upload('file3')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                }
            }
        }

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

    public function ajukanKembaliLayananPangkat($fieldName, $fieldValue, $tableName)
    {
        $this->db->where($fieldName, $fieldValue)
                    ->update($tableName, ['status' => 0, 'updated_by' => $this->general_library->getId()]);
    }

    public function submitEditSPLayanan(){

        $datapost = $this->input->post();
        $id_m_layanan = $datapost['id_m_layanan'];
        if($id_m_layanan == 6 || $id_m_layanan == 7 || $id_m_layanan == 8 || $id_m_layanan == 9){
            $target_dir	= './dokumen_layanan/pangkat';
        } else if($id_m_layanan == 10){
            $target_dir	= './dokumen_layanan/perbaikan_data/';
        } else if($id_m_layanan == 11){
            $target_dir	= './dokumen_layanan/permohonan_salinan_sk/';
        } else if($id_m_layanan == 18){
            $target_dir	= './dokumen_layanan/ujian_dinas/';
        } else if($id_m_layanan == 19){
            $target_dir	= './dokumen_layanan/ujian_dinas/';
        } else if($id_m_layanan == 20){
            $target_dir	= './dokumen_layanan/ujian_dinas/';
        } else if($id_m_layanan == 12 || $id_m_layanan == 13 || $id_m_layanan == 14 || $id_m_layanan == 15 || $id_m_layanan == 16 || $id_m_layanan == 30){
            $target_dir	= './dokumen_layanan/jabatan_fungsional/';
        } else if($id_m_layanan == 21){
            $target_dir	= './dokumen_layanan/peningkatan_penambahan_gelar/';
        } else if($id_m_layanan == 24){
            $target_dir	= './dokumen_layanan/suratkettidaktubel/';
        } else if($id_m_layanan == 25){
            $target_dir	= './dokumen_layanan/tugasbelajar/';
        } else if($id_m_layanan == 26){
            $target_dir	= './dokumen_layanan/tugasbelajarmandiri/';
        } else if($id_m_layanan == 27){
            $target_dir	= './dokumen_layanan/suratrekompt/';
        } else if($id_m_layanan == 28){
            $target_dir	= './dokumen_layanan/mutasi_pindah_masuk/';
        } else if($id_m_layanan == 23){
            $target_dir	= './dokumen_layanan/suratpidanahukdis/';
        } else if($id_m_layanan == 32){
            $target_dir	= './dokumen_layanan/peninjauan_masa_kerja/';
        } else if($id_m_layanan == 34){
            $target_dir	= './dokumen_layanan/cuti_besar/';
        } else if($id_m_layanan == 35){
            $target_dir	= './dokumen_layanan/cpns_pns/';
        } else if($id_m_layanan == 40){
            $target_dir	= './dokumen_layanan/kontrak_pppk_pw/';
        }    
        

        $this->db->trans_begin();
        $filename = str_replace(' ', '', $this->input->post('file_pengantar')); 
        unlink($target_dir.$filename);

           $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $filename;
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            $id = $datapost['id_pengajuan'];
            $data["file_pengantar"] = $filename;
            $this->db->where('id', $id)
                    ->update('t_layanan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditSuketLayanan(){

        $datapost = $this->input->post();
        $id_m_layanan = $datapost['id_m_layanan'];

        $target_dir	= './dokumen_layanan/jabatan_fungsional/surat_ket_hd';

        $this->db->trans_begin();
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number."_SUKET_TIDAK_HUKDIS.pdf";
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            $id = $datapost['id_pengajuan'];
            $data["surat_pernyataan_tidak_hd"] = $filename;
            $this->db->where('id', $id)
                    ->update('t_layanan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditSuketTidakPidana(){

        $datapost = $this->input->post();
        $id_m_layanan = $datapost['id_m_layanan'];

        $target_dir	= './dokumen_layanan/suratpidanahukdis';

        $this->db->trans_begin();
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = "surat_pernyataan_tidak_pidana"."_$random_number".".pdf";
            
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            $id = $datapost['id_pengajuan'];
            $data["surat_pernyataan_tidak_pidana"] = $filename;
            $this->db->where('id', $id)
                    ->update('t_layanan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditSuketTidakHd(){

        $datapost = $this->input->post();
        $id_m_layanan = $datapost['id_m_layanan'];

        if($id_m_layanan == 23){
        $target_dir	= './dokumen_layanan/suratpidanahukdis';
        } else if($id_m_layanan == 12 || $id_m_layanan == 13 || $id_m_layanan == 14 || $id_m_layanan == 15 || $id_m_layanan == 16 || $id_m_layanan == 30 || $id_m_layanan == 31){
        $target_dir	= './dokumen_layanan/jabatan_fungsional/surat_ket_hd';
        } else if($id_m_layanan == 25 || $id_m_layanan == 26){
        $target_dir	= './dokumen_layanan/tugasbelajar';
        } else if($id_m_layanan == 28){
        $target_dir	= './dokumen_layanan/mutasi_pindah_masuk';
        } else if($id_m_layanan == 39){
        $target_dir	= './dokumen_layanan/dispensasi';
        }

        

        

        $this->db->trans_begin();
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            if($id_m_layanan == 39){
             $filename = "surat_kegiatan_dispensasi"."_$random_number".".pdf";
             } else {
             $filename = "surat_pernyataan_tidak_hd"."_$random_number".".pdf";
             }
            
            
            
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
			$dataFile = $this->upload->data();
            $id = $datapost['id_pengajuan'];
            $data["surat_pernyataan_tidak_hd"] = $filename;
            $this->db->where('id', $id)
                    ->update('t_layanan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditFormCuti(){

        $datapost = $this->input->post();
        $id_m_layanan = $datapost['id_m_layanan'];

        $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            
        if($id_m_layanan == 34){
        $filename = $random_number."form_cuti.pdf";
        $target_dir	= './dokumen_layanan/cuti_besar';
        } else {
        $filename = "skp_".$random_number.".pdf";
        $target_dir	= './dokumen_layanan/kontrak_pppk_pw';
        }

        $this->db->trans_begin();
    
            
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
            $id = $datapost['id_pengajuan'];
            $data["surat_pernyataan_tidak_hd"] = $filename;
            $this->db->where('id', $id)
                    ->update('t_layanan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitEditFormSkp(){

        $datapost = $this->input->post();
        $id_m_layanan = $datapost['id_m_layanan'];

        $target_dir	= './dokumen_layanan/kontrak_pppk_pw';

        $this->db->trans_begin();
    
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filename = $random_number."form_cuti.pdf";
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE; 
            $config['file_name']            = "$filename"; 

		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {

			$data['error']    = strip_tags($this->upload->display_errors());            
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' => $data['error']);
            return $res;

		} else {
            $id = $datapost['id_pengajuan'];
            $data["surat_pernyataan_tidak_hd"] = $filename;
            $this->db->where('id', $id)
                    ->update('t_layanan', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       public function submitProsesKenaikanGajiBerkala(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
        $this->db->trans_begin();

          
        $data["status"] = $datapost["status"];
        $data["keterangan"] = $datapost['keterangan'];
        $data["id_m_user_verif"] = $this->general_library->getId();

       $nama = $this->general_library->getNamaUser();
    
        $dataPegawai = $this->db->select('*')
                ->from('db_pegawai.pegawai a')
                ->where('id_peg', $datapost["id_pegawai"])
                ->get()->row_array();

        $dataKgb = [
            'id_pegawai' => $datapost["id_pegawai"],
            // 'masakerja' => "6",
            // 'pejabat' => 'text',
            // 'nosk' => 'Pangkat',
            // 'tglsk' => 'Pangkat',
            // 'gajilama' => 'Pangkat',
            // 'gajibaru' => 'Pangkat',
            // 'tmtgajiberkala' => 'Pangkat',
            'status' =>$datapost["status"],
            'keterangan' =>$datapost["keterangan"],
            'tahun' =>$datapost["tahun"],
            'created_by' => $this->general_library->getId(),
            'id_m_user_verif' => $this->general_library->getId(),
            'nm_m_user_verif' => $this->general_library->getNamaUser()
        ];
         $this->db->insert('t_gajiberkala', $dataKgb);

         if($datapost["status"] == 1){
            if($datapost['sk_pangkat']){
                $this->verifBerkas($datapost['sk_pangkat'], "db_pegawai.pegpangkat");
            }

            if($datapost['sk_kgb']){
                $this->verifBerkas($datapost['sk_kgb'], "db_pegawai.peggajiberkala");
                $this->updateBerkala($datapost["id_pegawai"]);
            }

        $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN KENAIKAN GAJI BERKALA OTOMATIS]*\n\nSelamat ".greeting().", Yth. ".getNamaPegawaiFull($dataPegawai).",\n\nSK Kenaikan Gaji Berkala Otomatis anda telah diproses, silahkan menunggu untuk pemberitahuan selanjutnya. \n\nTerima kasih.\n*BKPSDM Kota Manado*";

         } else {
        $message = "*[ADMINISTRASI KEPEGAWAIAN - LAYANAN KENAIKAN GAJI BERKALA OTOMATIS]*\n\nSelamat ".greeting().", Yth. ".getNamaPegawaiFull($dataPegawai).",\n\n".$datapost['keterangan']." \n\nTerima kasih.\n*BKPSDM Kota Manado*";
            
         }
        $cronWaNextVerifikator = [
                    'sendTo' => convertPhoneNumber($dataPegawai['handphone']),
                    'message' => trim($message.FOOTER_MESSAGE_CUTI),
                    'type' => 'text',
                    'jenis_layanan' => 'Gaji Berkala',
                    'created_by' => $this->general_library->getId()
                ];
        $this->db->insert('t_cron_wa', $cronWaNextVerifikator);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function cekProsesKenaikanBerkala($id_pegawai,$tahun){
        $this->db->select('a.*,b.url_ds')
                ->from('t_gajiberkala a')
                ->join('t_usul_ds b', 'a.id = b.ref_id', 'left')
                ->where('a.tahun', $tahun)
                ->where('a.id_pegawai', $id_pegawai)
                ->where('a.flag_active', 1);
        return $this->db->get()->result_array();
    }

    public function batalVerifikasiProsesKgb(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

        $datapost = $this->input->post();
      
        $this->db->trans_begin();
        $id_usul = $datapost['id_batal'];
        $data["flag_active"] = 0; 
        $data["keterangan"] = "";
        $this->db->where('id', $id_usul)
                ->update('t_gajiberkala', $data);

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

    public function simpanDataDrafKgb($no_sk){

        $datapost = $this->input->post();
        $this->db->trans_begin();
      
        // dd($datapost);
            $id = $datapost['id'];
            $data["pangkat"] = $datapost["edit_gb_pangkat"];
            $data["masakerja"] = $datapost["edit_gb_masa_kerja"];
            $data["pejabat"] = "Wali Kota Manado";
            $data["nosk"] = $no_sk;
            $data["tglsk"] = $datapost["edit_gb_tanggal_sk"];
            $data["tmtgajiberkala"] = $datapost["edit_tmt_gaji_berkala"];
            $data["gajilama"] = $datapost["gajilama"];
            $data["gajibaru"] = $datapost["gajibaru"];
            $this->db->where('id', $id)
                    ->update('t_gajiberkala', $data);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        

        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false);
        } else {
            $this->db->trans_commit();
        }
    
        return $res;

       }

       function getStatusLayananPangkat($id){
        $this->db->select('a.status')
                       ->from('m_layanan a')
                       ->where('a.id', $id)
                       ->where('a.flag_active', 1);
                       $query = $this->db->get()->row_array();
                       return $query;
   }

   public function loadListGajiBerkalaSelesai(){
    $data = $this->input->post();
    $this->db->select('*, a.id as id_t_berkala, a.status as status_berkala')
            ->from('t_gajiberkala a')
            ->join('db_pegawai.pegawai e', 'a.id_pegawai = e.id_peg')
            ->join('db_pegawai.unitkerja f', 'e.skpd = f.id_unitkerja')
            ->join('db_pegawai.peggajiberkala g', 'g.id = a.id_peggajiberkala')
            ->where('a.flag_active', 1)
            // ->where('a.status', 2)
            ->where('year(a.tmtgajiberkala)', $data['gb_tahun']);
            if(isset($data['id_unitkerja']) && $data['id_unitkerja'] != "0"){
                $this->db->where('e.skpd', $data['id_unitkerja']);
            }
            if(isset($data['status']) && $data['status'] != "0"){
                $this->db->where('a.status', $data['status']);
            }
         

    return $this->db->get()->result_array();
}

public function checkListIjazahCpns($id, $id_pegawai){
    $rs['code'] = 0;        
    $rs['message'] = 'OK';

    $this->db->trans_begin();

    $data['ijazah_cpns'] = 0;
    $dataCheck['ijazah_cpns'] = 1;
            
    $this->db->where('id_pegawai', $id_pegawai)
        ->update('db_pegawai.pegpendidikan', $data);
    
    $this->db->where('id', $id)
        ->update('db_pegawai.pegpendidikan', $dataCheck);
    
    if ($this->db->trans_status() === FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;        
        $rs['message'] = 'Terjadi Kesalahan';
    }else{
        $this->db->trans_commit();
    }
    
    return $rs;
    }

    public function uploadSuratLayananPidanaHukdis()
	{
       
        $this->db->trans_begin();
        $id_pegawai = $this->input->post('id_pegawai'); 
        $id_usul = $this->input->post('id_usul'); 
        $dataLayanan = $this->db->select('c.*,a.*')
                ->from('t_layanan a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->where('a.id', $id_usul)
                ->get()->row_array();
        
            $filehd = null;
            $filepidana = null;
            $nip = $this->input->post('nip');

            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filehd = "HD_$nip"."_$random_number".".pdf";
            $target_dir	= './arsiplain/';

            $this->load->library('upload');
            if(isset($_FILES['file2']['name'])){
            $filepidana =  "PIDANA_$nip"."_$random_number".".pdf";
            $target_dir	= './arsiplain/';
            }

            
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = $filehd;
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('file')) {
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                    $dataFile 			= $this->upload->data();
                    $dataHD['id_pegawai']      = $id_pegawai;
                    $dataHD['created_by']      = $this->general_library->getId();
                    $dataHD['id_dokumen']      = 18; 
                    $dataHD['status']          = 2; 
                    $dataHD['gambarsk']        = $filehd;
                    $this->db->insert('db_pegawai.pegarsip', $dataHD);
                    $id_insert_hd = $this->db->insert_id();
                    $dataUpdateHD["status"] = 3;
                    $dataUpdateHD["reference_id_hd"] = $id_insert_hd;
                    $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdateHD);
                    $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nBerikut kami lampirkan Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin Anda, Dokumen ini telah tersimpan dan bisa didownload pada Aplikasi Siladen anda. Apabila terjadi kesalahan pada Dokumen ini,silahkan kirim pesan dinomor WA ini.\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
                    $url_file = "arsiplain/".$filehd;
                    $cronWa = [
                    'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                    'message' => $caption,
                    'filename' => $filehd,
                    'fileurl' => $url_file,
                    'type' => 'document',
                    'jenis_layanan' => 'Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin dan Hukuman Pidana'
                ];
                $this->db->insert('t_cron_wa', $cronWa);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

            if(isset($_FILES['file2']['name'])){
                $config_hd['upload_path']       = $target_dir;
                $config_hd['allowed_types']     = 'pdf';
                $config_hd['encrypt_name']		= FALSE;
                $config_hd['overwrite']			= TRUE;
                $config_hd['detect_mime']		= TRUE;
                $config_hd['file_name']         = $filepidana;
                $this->upload->initialize($config_hd);
                if (!$this->upload->do_upload('file2')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                    $dataPidana['id_pegawai']      = $id_pegawai;
                    $dataPidana['created_by']      = $this->general_library->getId();
                    $dataPidana['id_dokumen']      = 19; 
                    $dataPidana['status']              = 2; 
                    $dataPidana['gambarsk']        = $filepidana;
                    $this->db->insert('db_pegawai.pegarsip', $dataPidana);
                    $id_insert_pidana = $this->db->insert_id();
                    $dataUpdatePidana["status"] = 3;
                    $dataUpdatePidana["reference_id_pidana"] = $id_insert_pidana;
                    $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdatePidana);
                    $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nBerikut kami lampirkan Surat Keterangan Tidak Sedang Menjalani Proses Pidana Anda, Dokumen ini telah tersimpan dan bisa didownload pada Aplikasi Siladen anda. Apabila terjadi kesalahan pada Dokumen ini,silahkan kirim pesan dinomor WA ini.\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
                    $url_file = "arsiplain/".$filepidana;
                    $cronWa = [
                    'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                    'message' => $caption,
                    'filename' => $filepidana,
                    'fileurl' => $url_file,
                    'type' => 'document',
                    'jenis_layanan' => 'Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin dan Hukuman Pidana'
                ];
                $this->db->insert('t_cron_wa', $cronWa);
                    $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
                }
            }

      

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }
    return $res;
        
	}

    public function uploadSuratLayananSuketTidakTubel()
	{
       
        $this->db->trans_begin();
        $id_pegawai = $this->input->post('id_pegawai'); 
        $id_usul = $this->input->post('id_usul'); 
        $dataLayanan = $this->db->select('c.*,a.*')
                ->from('t_layanan a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->where('a.id', $id_usul)
                ->get()->row_array();
        
            $filehd = null;
            $filepidana = null;
            $nip = $this->input->post('nip');

            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filehd = "suket_tidak_tubel_$nip"."_$random_number".".pdf";
            $target_dir	= './arsiplain/';

            $this->load->library('upload');

            
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = $filehd;
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('file')) {
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                    $dataFile 			= $this->upload->data();
                    $dataHD['id_pegawai']      = $id_pegawai;
                    $dataHD['created_by']      = $this->general_library->getId();
                    $dataHD['id_dokumen']      = 81; 
                    $dataHD['status']          = 2; 
                    $dataHD['gambarsk']        = $filehd;
                    $this->db->insert('db_pegawai.pegarsip', $dataHD);
                    $id_insert_hd = $this->db->insert_id();
                    $dataUpdateHD["status"] = 3;
                    $dataUpdateHD["reference_id_dok"] = $id_insert_hd;
                    $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdateHD);
                    $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nBerikut kami lampirkan Surat Keterangan Tidak Sedang Tugas Belajar/Ikatan Dinas Anda, Dokumen ini telah tersimpan dan bisa didownload pada Aplikasi Siladen anda. Apabila terjadi kesalahan pada Dokumen ini,silahkan kirim pesan dinomor WA ini.\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
                    $url_file = "arsiplain/".$filehd;
                    $cronWa = [
                    'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                    'message' => $caption,
                    'filename' => $filehd,
                    'fileurl' => $url_file,
                    'type' => 'document',
                    'jenis_layanan' => 'Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin dan Hukuman Pidana'
                ];
                $this->db->insert('t_cron_wa', $cronWa);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }
    return $res;
        
	}

    public function uploadSuratLayananSuketDispensasi()
	{
       
        $this->db->trans_begin();
        $id_pegawai = $this->input->post('id_pegawai'); 
        $id_usul = $this->input->post('id_usul'); 
        
       
        $dataLayanan = $this->db->select('c.*,a.*')
                ->from('t_layanan a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->where('a.id', $id_usul)
                ->get()->row_array();
        //  dd($dataLayanan);
            $filehd = null;
            $filepidana = null;
            $nip = $this->input->post('nip');

            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $filehd = "surat_dispensasi_$nip"."_$random_number".".pdf";
            $target_dir	= './assets/dokumen_pendukung_disiplin_kerja/';
            $dok = array($filehd);
        //    dd(json_encode($dok));
            $this->load->library('upload');

            
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = $filehd;
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('file')) {
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                    $dataFile 			= $this->upload->data();
                    // $dataHD['id_pegawai']      = $id_pegawai;
                    // $dataHD['created_by']      = $this->general_library->getId();
                    // $dataHD['id_dokumen']      = 81; 
                    // $dataHD['status']          = 2; 
                    // $dataHD['gambarsk']        = $filehd;
                    // $this->db->insert('t_dokumen_pendukung', $dataHD);

                    //upload di dokumen pendukung
                    $dokumen_pendukung = null;
                    $hariKerja = countHariKerjaDateToDate($dataLayanan['tanggal_dispen_mulai'], $dataLayanan['tanggal_dispen_selesai']);
                    $filepath = 'assets/dokumen_pendukung_disiplin_kerja/'.$filehd;

                    if($dataLayanan['random_string']){
                    $dataUpdateHD["status"] = 3;
                    $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdateHD);

                     $dataUpdateDok["dokumen_pendukung"] = json_encode($dok);
                     $dataUpdateDok["url_outside"] = $filepath;
                     $this->db->where('random_string', $dataLayanan['random_string'])
                    ->update('t_dokumen_pendukung', $dataUpdateDok);
                    } else {
                    $randomString = generateRandomString();
                    if($hariKerja){
                        $i = 0;
                        foreach($hariKerja[3] as $h){
                            $explode = explode("-", $h);
                            $dokumen_pendukung[$i] = [
                                'id_m_user' => $dataLayanan['id_m_user'],
                                'id_m_jenis_disiplin_kerja' => 15,
                                'tanggal' => $explode[2],
                                'bulan' => $explode[1],
                                'tahun' => $explode[0],
                                'dokumen_pendukung' => json_encode($dok),
                                'keterangan' => 'Dipensasi',
                                'pengurangan' => 0,
                                'status' => 2,
                                'keterangan_verif' => '',
                                'tanggal_verif' => date('Y-m-d H:i:s'),
                                // 'id_m_user_verif' => $kepala_bkpsdm['id_m_user'],
                                'id_m_user_verif' => $this->general_library->getId(),
                                // 'flag_outside' => 1,
                                'url_outside' => $filepath,
                                // 'created_by' => $kepala_bkpsdm['id_m_user'],
                                'created_by' => $this->general_library->getId(),
                                'random_string' => $randomString
                            ];
                            $i++;
                        }
                    }
                    
                    if($dokumen_pendukung){
                    $this->db->insert_batch('t_dokumen_pendukung', $dokumen_pendukung);
                    $dataUpdateLayanan["status"] = 3;
                    $dataUpdateLayanan["random_string"] = $randomString;
                    $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdateLayanan);
                    }

                    }
                    

                    $message = "Surat Dispensasi Anda telah tersimpan dan bisa didownload pada Aplikasi Siladen anda. Apabila terjadi kesalahan pada Dokumen ini,silahkan kirim pesan dinomor WA ini.\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
                    $url_file = "assets/dokumen_pendukung_disiplin_kerja/".$filehd;
                    //     $cronWa = [
                    //     'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                    //     'message' => $caption,
                    //     'filename' => $filehd,
                    //     'fileurl' => $url_file,
                    //     'type' => 'document',
                    //     'jenis_layanan' => 'Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin dan Hukuman Pidana'
                    // ];

                    // $notifikasi = [
                    //     'id_m_user' => $dataLayanan['id_m_user'],
                    //     'jenis_notifikasi' => 'notifikasi_layanan',
                    //     'judul_notifikasi' => 'Notifikasi layanan',
                    //     'pesan' =>  $message,
                    //     'link_href' =>  'notifikasi-pegawai',
                    //     'fa_icon'  =>  'fa fa-times',
                    //     'icon_color' =>  'green',
                    //     'flag_read'  =>  0,
                    //     'created_by' => $this->general_library->getId()
                    // ];
            //    $this->db->insert('t_notifikasi', $notifikasi);

                // $this->db->insert('t_cron_wa', $cronWa);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }
    return $res;
        
	}

     public function uploadSuratLayananRekomSeleksiPT()
	{
       
        $this->db->trans_begin();
        $id_pegawai = $this->input->post('id_pegawai'); 
        $id_usul = $this->input->post('id_usul'); 
        $id_dokumen = $this->input->post('id_dokumen'); 
        $dataLayanan = $this->db->select('c.*,a.*')
                ->from('t_layanan a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->where('a.id', $id_usul)
                ->get()->row_array();
        
            $filesk = null;
            $nip = $this->input->post('nip');

            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
           
           if($id_dokumen == 84){
            $filesk = "rekomendasi_mengikuti_seleksi_masuk_pt_$nip"."_$random_number".".pdf";
            $jenis_layanan = 'Rekomendasi Mengikuti Seleksi Masuk Perguruan Tinggi';
           } else if($id_dokumen == 14) {
            $filesk = "tugas_belajar_$nip"."_$random_number".".pdf";
            $jenis_layanan = 'Tugas Belajar';

           }
            $target_dir	= './arsiplain/';

            $this->load->library('upload');

            
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = $filesk;
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('file')) {
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                    $dataFile 			= $this->upload->data();
                    $dataHD['id_pegawai']      = $id_pegawai;
                    $dataHD['created_by']      = $this->general_library->getId();
                    $dataHD['id_dokumen']      = $id_dokumen; 
                    $dataHD['status']          = 2; 
                    $dataHD['gambarsk']        = $filesk;
                    $this->db->insert('db_pegawai.pegarsip', $dataHD);
                    $id_insert_hd = $this->db->insert_id();
                    $dataUpdateHD["status"] = 3;
                    $dataUpdateHD["reference_id_dok"] = $id_insert_hd;
                    $this->db->where('id', $id_usul)
                    ->update('t_layanan', $dataUpdateHD);
                    $caption = "Selamat ".greeting().", Yth. ".getNamaPegawaiFull($dataLayanan).",\nBerikut kami lampirkan Surat ".$jenis_layanan." Anda, Dokumen ini telah tersimpan dan bisa didownload pada Aplikasi Siladen anda. Apabila terjadi kesalahan pada Dokumen ini,silahkan kirim pesan dinomor WA ini.\n\nStatus BKPSDM : *Selesai*\n\nTerima kasih.\n*BKPSDM Kota Manado*".FOOTER_MESSAGE_CUTI;
                    $url_file = "arsiplain/".$filesk;
                    $cronWa = [
                    'sendTo' => convertPhoneNumber($dataLayanan['handphone']),
                    'message' => $caption,
                    'filename' => $filesk,
                    'fileurl' => $url_file,
                    'type' => 'document',
                    'jenis_layanan' => $jenis_layanan
                ];
                $this->db->insert('t_cron_wa', $cronWa);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }
    return $res;
        
	}

    public function checkListIjazahSP($id, $id_pegawai){
        $rs['code'] = 0;        
        $rs['message'] = 'OK';
    
        $this->db->trans_begin();
    
        $data['ijazah_s_penyesuaian'] = 0;
        $dataCheck['ijazah_s_penyesuaian'] = 1;
                
        $this->db->where('id_pegawai', $id_pegawai)
            ->update('db_pegawai.pegpendidikan', $data);
        
        $this->db->where('id', $id)
            ->update('db_pegawai.pegpendidikan', $dataCheck);
        
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $rs['code'] = 1;        
            $rs['message'] = 'Terjadi Kesalahan';
        }else{
            $this->db->trans_commit();
        }
        
        return $rs;
        }

        public function checkListIjazahP($id, $id_pegawai){
            $rs['code'] = 0;        
            $rs['message'] = 'OK';
        
            $this->db->trans_begin();
        
            $data['ijazah_penyesuaian'] = 0;
            $dataCheck['ijazah_penyesuaian'] = 1;
                    
            $this->db->where('id_pegawai', $id_pegawai)
                ->update('db_pegawai.pegpendidikan', $data);
            
            $this->db->where('id', $id)
                ->update('db_pegawai.pegpendidikan', $dataCheck);
            
            if ($this->db->trans_status() === FALSE){
                $this->db->trans_rollback();
                $rs['code'] = 1;        
                $rs['message'] = 'Terjadi Kesalahan';
            }else{
                $this->db->trans_commit();
            }
            
            return $rs;
            }

    public function updateStatusLayananPangkat()
    {
        
        $data['status'] =$this->input->post('status');
        $data['updated_by'] = $this->general_library->getId();
        if($this->input->post('id_layanan') == 6){
        $this->db->where_in('id', [6,7,8,9,29])
        ->update('m_layanan', $data);
        } else if($this->input->post('id_layanan') == 21) {
        $this->db->where_in('id', [21])
        ->update('m_layanan', $data);
        } else if($this->input->post('id_layanan') == 18) {
        $this->db->where_in('id', [18,19,20])
        ->update('m_layanan', $data);
        } else if($this->input->post('id_layanan') == 36) {
        $this->db->where_in('id', [36,37,38])
        ->update('m_layanan', $data);
        }
    }

      public function updateFlagExceptionBangkom()
    {

        // dd($this->input->post());
        $data['flag_exception'] = $this->input->post('flag_exception');
        $data['updated_by'] = $this->general_library->getId();
        $id = $this->input->post('id_t_check_bangkom');
        
        $this->db->trans_begin();
         $this->db->where('bulan <=', $this->input->post('bulan'))
         ->where('nip', $this->input->post('nip'))
        ->update('t_cek_bangkom', $data);

        $res['code'] = 0;
        $res['message'] = 'Berhasil Ubah Data';
        $res['data'] = null;
        
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        }else{
            $this->db->trans_commit();
        }
        // dd($res);
        return $res;
    }

    public function catatanGajiBerkala()
    {

        $rs['code'] = 0;        
        $rs['message'] = 'OK';

        $this->db->trans_begin();

        $id_pegawai = $this->input->post('id_pegawai');
        $data['catatan_berkala'] = $this->input->post('catatan');
        $this->db->where_in('id_peg', $id_pegawai)
                        ->update('db_pegawai.pegawai', $data);
        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        }else{
            $this->db->trans_commit();
        }

        return $res;
    }

    public function getKelengkapanBerkasCpns($id_m_user){
        $result['done'] = true;
        $result['message'] = "";

        $pegawai = $this->db->select('b.*')
                            ->from('m_user a')
                            ->join('db_pegawai.pegawai b', 'a.username = b.nipbaru_ws')
                            ->where('a.id', $id_m_user)
                            ->where('a.flag_active', 1)
                            ->get()->row_array();

        $pendidikan = $this->db->select('a.*')
                            ->from('db_pegawai.pegpendidikan a')
                            ->join('db_pegawai.tktpendidikanb b', 'a.tktpendidikan = b.id_tktpendidikanb')
                            ->where('a.flag_active', 1)
                            ->where('a.id_pegawai', $pegawai['id_peg'])
                            ->where_in('a.status', [1,2])
                            // ->where_in('tktpendidikan', [1000, 2000, 2016, 5001, 6001, 7001])
                            ->where_in('b.id_tktpendidikan', [1000, 2000, 5000, 6000, 7000])
                            ->get()->result_array();

        $hubkel = $this->db->select('*')
                            ->from('db_pegawai.pegkeluarga')
                            ->where('flag_active', 1)
                            ->where('id_pegawai', $pegawai['id_peg'])
                            ->where_in('status', [1,2])
                            ->get()->result_array();

        $ktp = $this->db->select('*')
                            ->from('db_pegawai.pegarsip')
                            ->where('flag_active', 1)
                            ->where('id_pegawai', $pegawai['id_peg'])
                            ->where_in('status', [1,2])
                            ->where('id_dokumen', 37)
                            ->get()->result_array();
        
        $kartukeluarga = $this->db->select('*')
                            ->from('db_pegawai.pegarsip')
                            ->where('flag_active', 1)
                            ->where('id_pegawai', $pegawai['id_peg'])
                            ->where_in('status', [1,2])
                            ->where('id_dokumen', 28)
                            ->get()->result_array();

        $npwp = $this->db->select('*')
                            ->from('db_pegawai.pegarsip')
                            ->where('flag_active', 1)
                            ->where('id_pegawai', $pegawai['id_peg'])
                            ->where_in('status', [1,2])
                            ->where('id_dokumen', 38)
                            ->get()->result_array();

        $suratPernyataanTidakPindah = $this->db->select('*')
                            ->from('db_pegawai.pegarsip')
                            ->where('flag_active', 1)
                            ->where('id_pegawai', $pegawai['id_peg'])
                            ->where_in('status', [1,2])
                            ->where('id_dokumen', 78)
                            ->get()->result_array();
        
        if(!$pegawai['handphone']){
            $result['message'] .= "Nomor Handphone, ";
        }

        if(!$pegawai['fotopeg'] && !file_exists($pegawai['fotopeg'])){
            $result['message'] .= "Foto Pegawai, ";
        }

        if(!$pendidikan){
            $result['message'] .= "Pendidikan, ";
        }

        if(!$hubkel){
            $result['message'] .= "Keluarga, ";
        }
        
        if(!$ktp){
            $result['message'] .= "KTP, ";
        }

        if(!$kartukeluarga){
            $result['message'] .= "Kartu Keluarga, ";
        }

        // if(!$suratPernyataanTidakPindah){
        //     $result['message'] .= "Surat Pernyataan Tidak Mengajukan Pindah Tugas, ";
        // }
        
        if($this->general_library->isProgrammer()){
            $result['done'] = true;
            return $result;
        }

        $tanggal = '2026-01-05';
        $jam = '08:00';
        $tanggalJam = $tanggal." ".$jam.":00";

        if($result['message'] != ""){
            $result['done'] = false;
            $result['message'] = substr(trim($result['message']), 0, strlen($result['message'])-2);
            $result['message'] = "Data ".$result['message']." belum diinput.";
        } else if(date('Y-m-d H:i:s') <= $tanggalJam){
            $result['done'] = false;
            $result['message'] = "SK dapat didownload pada tanggal".formatDateNamaBulan($tanggal)." di atas jam ".$jam." pagi";
        }

        return $result;
    }

    function uploadFileUsulDs($id_usul,$dataPost,$url1,$url2,$file_pdf){
        $this->db->trans_begin();
        // $tanggal = explodeRangeDateNew($dataPost['range_periode']);
        $result['done'] = true;
        $result['message'] = "";
        $bulan = getNamaBulan(date('m'));
        $tahun = date('Y');

         $dataLayanan = $this->db->select('c.*,a.*')
                ->from('t_layanan a')
                ->join('m_user b', 'a.id_m_user = b.id')
                ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
                ->where('a.id', $id_usul)
                ->get()->row_array();
        
            $pegawai = $this->kinerja->getAtasanPegawai(0, $this->general_library->getId(), 1);
            $sekbkpsdm = $this->layanan->getPegawaiByIdJabatan(ID_JABATAN_SEKBAN_BKPSDM);

            $batchId = generateRandomString();
            $data['id_m_user'] = $dataLayanan['id_m_user'];
            $data['created_by'] = $this->general_library->getId();
            if($dataPost['id_m_layanan'] == 23){
                $id_m_jenis_layanan = 39;
                if($dataPost['jenis'] == 1){
                $data['keterangan'] = "Surat Pernyataan Tidak Pernah Dijatuhun Hukuman Disiplin Tingkat Sedang/Berat a.n. ".$dataLayanan['nama'] ;
                } else {
                $data['keterangan'] = "Surat Pernyataan Tidak Sedang Menjalani Proses Pidana Atau Pernah dipidana a.n. ".$dataLayanan['nama'] ;
                }
            } else if($dataPost['id_m_layanan'] == 39){
            $id_m_jenis_layanan = 39;
            $data['keterangan'] = "Surat Keterangan Dispensasi a.n. ".$dataLayanan['nama'] ;    
            } else {
            $id_m_jenis_layanan = 30;
            $data['keterangan'] = "Surat Keterangan Tidak Sedang Tugas Belajar/Ikatan Dinas a.n. ".$dataLayanan['nama'] ;
            }
            $data['ds_code'] = "^";
            $data['page'] = 1;
            $data['table_ref'] = 't_layanan';
            $data['ref_id'] = $id_usul;
            if($dataPost['id_m_layanan'] == 23){
            if($dataPost['jenis'] == 1){
                $data['meta_view'] = "kepegawaian/surat/V_SuratHukdis2";
                $perihal = "SURAT PERNYATAAN TIDAK PERNAH DIJATUHI HUKUMAN DISIPLIN TINGKAT SEDANG/BERAT a.n.".getNamaPegawaiFull($dataLayanan);
            } else {
                $data['meta_view'] = "kepegawaian/surat/V_SuratPidana";
                $perihal = "SURAT PERNYATAAN TIDAK SEDANG MENJALANI PROSES PIDANA ATAU PERNAH DIPIDANA a.n.".getNamaPegawaiFull($dataLayanan);
            }
            } else if($dataPost['id_m_layanan'] == 39){
            $data['meta_view'] = "kepegawaian/surat/V_SuratKetDispensasi";
            $perihal = "SURAT KETERANGAN DISPENSASI a.n.".getNamaPegawaiFull($dataLayanan);
            } else {
            $data['meta_view'] = "kepegawaian/surat/V_SuratKetTidakTubel";
            $perihal = "SURAT KETERANGAN TIDAK SEDANG TUGAS BELAJAR/IKATAN DINAS a.n.".getNamaPegawaiFull($dataLayanan);
            }

            $data['nama_kolom_ds'] = "";
            $data['url_ds'] = $url2;
            $data['batch_id'] = $batchId;
            $data['id_m_jenis_layanan'] = $id_m_jenis_layanan;
            $data['status'] = "Menunggu DS oleh ".$pegawai['atasan']['nama_jabatan'];

            $this->db->insert('t_usul_ds', $data);
            $id_t_usul_ds = $this->db->insert_id();

            $usulDetail['id_t_usul_ds'] = $id_t_usul_ds;
            $usulDetail['url'] = $url1;
            $usulDetail['created_by'] = $this->general_library->getId();
            $usulDetail['filename'] = $file_pdf;
            $usulDetail['batch_id_detail'] = generateRandomString();

            $this->db->insert('t_usul_ds_detail', $usulDetail);
            $id_t_usul_ds_detail = $this->db->insert_id();

            $progress1['urutan'] = 1;
            $progress1['id_t_usul_ds_detail'] = $id_t_usul_ds_detail;
            $progress1['id_m_user_verif'] = $pegawai['atasan']['id'];
            $progress1['nama_jabatan'] = $pegawai['atasan']['nama_jabatan'];
            $progress1['flag_ds_now'] = 1;
            $this->db->insert('t_usul_ds_detail_progress', $progress1);

            $progress2['urutan'] = 2;
            $progress2['id_t_usul_ds_detail'] = $id_t_usul_ds_detail;
            $progress2['id_m_user_verif'] = $sekbkpsdm['id_m_user'];
            $progress2['nama_jabatan'] = $sekbkpsdm['nama_jabatan'];
            $progress2['flag_ds_now'] = 0;
            $this->db->insert('t_usul_ds_detail_progress', $progress2);

            $dataUpdate['id_t_usul_ds'] = $id_t_usul_ds;
             if($dataPost['id_m_layanan'] == 23){
            $dataUpdate['nomor_surat'.$dataPost['jenis']] = $dataPost['nomor_surat_siladen'];
             } else  {
            $dataUpdate['nomor_surat1'] = $dataPost['nomor_surat_siladen'];
             }

            if($dataPost['id_m_layanan'] == 39){
            $dataUpdate['id_t_kegiatan_dispensasi'] = $dataPost['kegiatan'];
            // $dataUpdate['tanggal_dispen_mulai'] = $tanggal[0];
            // $dataUpdate['tanggal_dispen_selesai'] = $tanggal[1];
            }


            // $dataUpdate['status'] = 3;
            $this->db->where('id', $id_usul)
                ->update('t_layanan', $dataUpdate);

            // if($dataPost['jenis'] == 1){
            //      $perihal = "SURAT PERNYATAAN TIDAK PERNAH DIJATUHI HUKUMAN DISIPLIN TINGKAT SEDANG/BERAT a.n.".getNamaPegawaiFull($dataLayanan);
            // } else {
            //      $perihal = "SURAT PERNYATAAN TIDAK SEDANG MENJALANI PROSES PIDANA ATAU PERNAH DIPIDANA a.n.".getNamaPegawaiFull($dataLayanan);
            // }


            $counter = qounterNomorSurat($tahun);
            $this->db->insert('t_nomor_surat', [
                            'perihal' => $perihal,
                            'counter' => $counter,
                            'nomor_surat' => $dataPost['nomor_surat_siladen'],
                            'created_by' => $this->general_library->getId(),
                            'tanggal_surat' => date('Y-m-d'),
                            'id_m_jenis_layanan' => $id_m_jenis_layanan
                        ]);
           

        if($this->db->trans_status() == FALSE && $result['code'] != 0){
            $result['done'] = false;
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        return $result;
    }

    function updateFileUsulDs($id_usul,$dataPost,$url1,$url2,$file_pdf){
        $this->db->trans_begin();
        $result['done'] = true;
        $result['message'] = "";

        $dataUsulDS = $this->db->select('a.id,b.id as id_layanan,b.id_m_layanan')
                ->from('t_usul_ds a')
                ->join('t_layanan b', 'a.ref_id = b.id')
                ->where('a.ref_id', $id_usul)
                ->order_by('a.id','DESC')
                ->get()->row_array();

        $dataUpdate['url_ds'] = $url2;
        $this->db->where('ref_id', $id_usul)
                ->update('t_usul_ds', $dataUpdate);

        $dataUpdate2['filename'] = $file_pdf;
        $dataUpdate2['url'] = $url1;
        $this->db->where('id_t_usul_ds', $dataUsulDS['id'])
                ->update('t_usul_ds_detail', $dataUpdate2);


        // $tanggal = explodeRangeDateNew($dataPost['range_periode']);

        // if($dataUsulDS['id_m_layanan'] == 39){
        // $dataUpdate3['tanggal_dispen_mulai'] = $tanggal[0];
        // $dataUpdate3['tanggal_dispen_selesai'] = $tanggal[1];
        // $this->db->where('id', $dataUsulDS['id_layanan'])
        //         ->update('t_layanan', $dataUpdate3);
        // }
        

        if($this->db->trans_status() == FALSE && $result['code'] != 0){
            $result['done'] = false;
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        return $result;
    }

    public function simpanKp4(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;

   

        $this->db->trans_begin();
        $datapost = $this->input->post();
        $id_pegawai = $datapost['id_pegawai']; 
        $id_pasangan = $datapost['kp4_id_pasangan'];
        



        $data['id_pegawai'] = $id_pegawai;
        $data['jumlah_kel_tertanggung'] = $datapost['kp4_jumlah_kel_tertanggung'];
        $data['sumber_gaji'] = $datapost['kp4_sumber_gaji'];
        $data['total_penghasilan'] = $datapost['kp4_total_penghasilan'];
        $data['gaji_pokok'] = $datapost['kp4_gaji_pokok'];
        $data['sk_terakhir'] = $datapost['kp4_sk_terakhir'];
        $data['nama_pasangan'] = $datapost['kp4_nama_pasangan'];
        $data['tptlahir_pasangan'] = $datapost['kp4_tempat_lahir_pasangan'];
        $data['tgllahir_pasangan'] = $datapost['kpt_tgl_lahir_pasangan'];
        $data['penghasilan_pasangan'] = $datapost['kp4_pasangan_penghasilan'];
        $data['pekerjaan_pasangan'] = $datapost['kp4_pekerjaan_pasangan'];
        $data['pasangan_ke'] = $datapost['kp4_pasangan_ke'];
        $data['nip_nii'] = $datapost['kp4_nip_pasangan'];
        $data['tgl_kawin'] = $datapost['kp4_tanggal_kawin'];
        // dd($data);
        $cekKp4 = $this->db->select('*')
                                        ->from('db_pegawai.pegkp4 a')
                                        ->where('a.flag_active', 1)
                                        ->where('id_pegawai', $id_pegawai)
                                        ->get()->result_array();
        
        if($cekKp4) {
        $this->db->where('id_pegawai', $id_pegawai)
                ->update('db_pegawai.pegkp4', $data);
        } else {
        $this->db->insert('db_pegawai.pegkp4', $data);
        }

        $dataPasanganUpdate["penghasilan"] = $datapost["kp4_pasangan_penghasilan"];
        $dataPasanganUpdate["nip_nii"] = $datapost["kp4_nip_pasangan"];

        $this->db->where('id', $id_pasangan)
                ->update('db_pegawai.pegkeluarga', $dataPasanganUpdate);

    if(isset($datapost['id_anak'])){
for ($count = 0; $count < count($datapost['id_anak']); $count++) {
            $id_anak = $datapost['id_anak'][$count];
            $dataAnakUpdate["jenis_kelamin"] = $datapost['kp4_jk_anak_'.$id_anak];
             $dataAnakUpdate["status_tunjangan"] = $datapost['kp4_tunjangan_anak_'.$id_anak];
              $dataAnakUpdate["status_kawin"] = $datapost['kp4_status_kawin_anak_'.$id_anak];
               $dataAnakUpdate["status_kerja"] = $datapost['kp4_status_kerja_anak_'.$id_anak];
                $dataAnakUpdate["status_pendidikan"] = $datapost['kp4_status_pendidikan_anak_'.$id_anak];
                 $dataAnakUpdate["keputusan_pengadilan"] = $datapost['kp4_keputusan_pengadilan_anak_'.$id_anak];

            $this->db->where('id', $id_anak)
                ->update('db_pegawai.pegkeluarga', $dataAnakUpdate);
        }
    }    
        

        $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 1;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }

        return $res;
    }

            function getKp4($nip){
             $this->db->select('*')
                            ->from('db_pegawai.pegawai a')
                            ->join('db_pegawai.agama b', 'a.agama = b.id_agama', 'left')
                            ->join('db_pegawai.pangkat d', 'a.pangkat = d.id_pangkat', 'left')
                            ->join('db_pegawai.jabatan e', 'a.jabatan = e.id_jabatanpeg','left')
                            ->join('db_pegawai.statuskawin g', 'a.status = g.id_sk', 'left')
                            ->join('db_pegawai.statuspeg h', 'a.statuspeg = h.id_statuspeg', 'left')
                            ->join('db_pegawai.jenispeg i', 'a.jenispeg = i.id_jenispeg', 'left')
                            ->join('db_pegawai.jenisjab j', 'a.jenisjabpeg = j.id_jenisjab', 'left')
                            ->join('db_pegawai.statusjabatan k', 'a.statusjabatan = k.id_statusjabatan','left')
                            ->join('db_pegawai.pegkp4 l', 'a.id_peg = l.id_pegawai','left')
                            ->join('m_kecamatan m', 'a.id_m_kecamatan = m.id','left')
                            ->join('m_kelurahan n', 'a.id_m_kelurahan = n.id','left')
                            ->join('m_kabupaten_kota r', 'a.id_m_kabupaten_kota = r.id','left')
                            ->join('db_pegawai.unitkerja s', 'a.skpd = s.id_unitkerja')

                            ->where('a.nipbaru_ws', $nip);
                            // ->where('l.flag_active', 1);
                            $query = $this->db->get()->row_array();
                            return $query;
        }

        function uploadFileUsulDsBerkala($id_usul,$dataPost,$url1,$url2,$file_pdf){
        $this->db->trans_begin();
        $result['done'] = true;
        $result['message'] = "";
        $bulan = getNamaBulan(date('m'));
        $tahun = date('Y');


        // $dataUpdateDS['flag_active'] = 0;
        // $this->db->where('ref_id', $id_usul)
        //         ->update('t_usul_ds', $dataUpdateDS);


         $dataLayanan = $this->db->select('c.*,a.*,c.id as id_m_user')
                ->from('t_gajiberkala a')
                ->join('db_pegawai.pegawai b', 'b.id_peg = a.id_pegawai')
                ->join('m_user c', 'b.nipbaru_ws = c.username')
                ->where('a.id', $id_usul)
                ->where('c.flag_active', 1)
                ->get()->row_array();
        
        //     $pegawai = $this->kinerja->getAtasanPegawai(0, $this->general_library->getId(), 1);
        //     $sekbkpsdm = $this->layanan->getPegawaiByIdJabatan(ID_JABATAN_SEKBAN_BKPSDM);

        //     $batchId = generateRandomString();
        //     $data['id_m_user'] = $dataLayanan['id_m_user'];
        //     $data['created_by'] = $this->general_library->getId();
            
        //     $data['keterangan'] = "SK Kenaikan Gaji Berkala a.n. ".$dataLayanan['nama'] ;
        //     $data['ds_code'] = "^";
        //     $data['page'] = 1;
        //     $data['table_ref'] = 't_gajiberkala';
        //     $data['ref_id'] = $id_usul;
        //     $data['meta_view'] = "kepegawaian/layanan/V_DrafSkKgb";
        //     $data['nama_kolom_ds'] = "";
        //     $data['url_ds'] = $url2;
        //     $data['batch_id'] = $batchId;
        //     $data['id_m_jenis_layanan'] = 64;
        //     $data['status'] = "Menunggu DS oleh ".$pegawai['atasan']['nama_jabatan'];

        //     $this->db->insert('t_usul_ds', $data);
        //     $id_t_usul_ds = $this->db->insert_id();

        //     $usulDetail['id_t_usul_ds'] = $id_t_usul_ds;
        //     $usulDetail['url'] = $url1;
        //     $usulDetail['created_by'] = $this->general_library->getId();
        //     $usulDetail['filename'] = $file_pdf;
        //     $usulDetail['batch_id_detail'] = generateRandomString();

        //     $this->db->insert('t_usul_ds_detail', $usulDetail);
        //     $id_t_usul_ds_detail = $this->db->insert_id();

        //     $progress1['urutan'] = 1;
        //     $progress1['id_t_usul_ds_detail'] = $id_t_usul_ds_detail;
        //     $progress1['id_m_user_verif'] = $pegawai['atasan']['id'];
        //     $progress1['nama_jabatan'] = $pegawai['atasan']['nama_jabatan'];
        //     $progress1['flag_ds_now'] = 1;
        //     $this->db->insert('t_usul_ds_detail_progress', $progress1);

        //     $progress2['urutan'] = 2;
        //     $progress2['id_t_usul_ds_detail'] = $id_t_usul_ds_detail;
        //     $progress2['id_m_user_verif'] = $sekbkpsdm['id_m_user'];
        //     $progress2['nama_jabatan'] = $sekbkpsdm['nama_jabatan'];
        //     $progress2['flag_ds_now'] = 0;
        //     $this->db->insert('t_usul_ds_detail_progress', $progress2);

           
        //     $dataUpdate['nosk'] = $dataPost['nomor_surat_siladen'];
        //     $dataUpdate['tglsk'] = date('Y-m-d');

        //     $this->db->where('id', $id_usul)
        //         ->update('t_gajiberkala', $dataUpdate);

            $perihal = "SK KENAIKAN GAJI BERKALA a.n.".getNamaPegawaiFull($dataLayanan);

            $counter = qounterNomorSurat($tahun);
            $this->db->insert('t_nomor_surat', [
                            'perihal' => $perihal,
                            'counter' => $counter,
                            'nomor_surat' => $dataPost['nomor_surat_siladen'],
                            'created_by' => $this->general_library->getId(),
                            'tanggal_surat' => date('Y-m-d'),
                            'id_m_jenis_layanan' =>64
                        ]);
           

        if($this->db->trans_status() == FALSE && $result['code'] != 0){
            $result['done'] = false;
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        return $result;
    }

     public function updateJabatanGuruPppk()
    {
        $this->db->select('a.id_peg, a.nama, a.nipbaru_ws, b.nm_unitkerja, c.nama_jabatan, c.id_jabatanpeg')
            ->from('db_pegawai.pegawai a')
             ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
            ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg')
            ->where('c.id_jabatanpeg != ', '6000000J072')
            ->where('a.id_m_status_pegawai', 1)
            ->where_in('b.id_unitkerjamaster', ['8010000','8020000','8000000'])
            ->where('a.statuspeg', 3);
            
        $pegawai = $this->db->get()->result_array();
        // dd($pegawai);
       
        foreach ($pegawai as $peg) {  
         $this->db->where('id_peg', $peg['id_peg'])
         ->update('db_pegawai.pegawai', 
         ['jabatan' => '6000000J072']);
         }
    }


       public function updateGajiBerkalaBerikut()
    {
        $this->db->select('a.id_peg,a.statuspeg,a.tmtgjberkala,a.pangkat,a.tmtcpns')
            ->from('db_pegawai.pegawaix a')
            ->where('a.tmtgjberkalaberikut is null')
            ->where('a.id_m_status_pegawai', 1)
            ->where_in('a.statuspeg', [3])
            ->limit(1000);
            
        $pegawai = $this->db->get()->result_array();
       
        foreach ($pegawai as $peg) {  
          if($peg['statuspeg'] == "1" || $peg['statuspeg'] == "2"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+2 years', strtotime($peg['tmtgjberkala'])));
          }
           else if($peg['statuspeg'] == "3") {
            if($peg['pangkat'] == "55"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+1 years', strtotime($peg['tmtgjberkala'])));
            }
            if($peg['pangkat'] == "57"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+2 years', strtotime($peg['tmtgjberkala'])));
            }
            if($peg['pangkat'] == "59" || $peg['pangkat'] == "60"){
                $tmtgjberkalaberikut = date('Y-m-d', strtotime('+2 years', strtotime($peg['tmtgjberkala'])));
            }
          } 

        // dd($tmtgjberkalaberikut);
         $this->db->where('id_peg', $peg['id_peg'])
         ->update('db_pegawai.pegawai', 
         ['tmtgjberkalaberikut' => $tmtgjberkalaberikut]);
         }
    }

      public function tesss()
    {
        $this->db->select('nip')
            ->from('nip a');
        $pegawai = $this->db->get()->result_array();

        $data = null;
          foreach($pegawai as $peg){
            // dd($peg['nip']);
             $data[] = $peg['nip'];
        }

      
        $list = json_encode($data);
        // dd($data);

        $this->db->select('a.nipbaru_ws,a.nama')
            ->from('db_pegawai.pegawaix a')
             ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
             ->join('db_pegawai.unitkerjamaster c', 'b.id_unitkerjamaster = c.id_unitkerjamaster')
            ->where_in('b.id_unitkerjamaster', ['8000000','8010000','8020000'])
            ->where('a.id_m_status_pegawai', 1)
            ->where_not_in('a.nipbaru_ws ', $list);
        $pegawai2 = $this->db->get()->result_array();
        // dd($pegawai2);
       
    
    }

       public function laporanJumlahPegawaiPerKecamatan(){

          $unitkerjamaster = $this->db->select('*')
                                ->from('db_pegawai.unitkerjamaster')
                                 ->where_in('id_unitkerjamaster', ['5002000','5003000','5010001','5004000','5005000','5006000','5007000','5008000','5009000','5001000','5011001'])
                                ->get()->result_array();
            
            foreach($unitkerjamaster as $um){
                $result['unitkerjamaster'][$um['id_unitkerjamaster']]['nama'] = $um['nm_unitkerjamaster'];
                $result['unitkerjamaster'][$um['id_unitkerjamaster']]['laki'] = 0;
                $result['unitkerjamaster'][$um['id_unitkerjamaster']]['perempuan'] = 0;
            }
            

        $this->db->select('j.id_unitkerjamaster,j.nm_unitkerjamaster, a.jk')
            ->from('db_pegawai.pegawai a')
            ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
            // ->join('db_pegawai.agama d', 'a.agama = d.id_agama')
            // ->join('db_pegawai.pangkat e', 'a.pangkat = e.id_pangkat')
            // ->join('db_pegawai.statuspeg f', 'a.statuspeg = f.id_statuspeg')
            // ->join('db_pegawai.eselon g', 'c.eselon = g.nm_eselon','left')
            // ->join('m_status_pegawai h', 'a.id_m_status_pegawai = h.id')
            // ->join('db_pegawai.tktpendidikan i', 'a.pendidikan = i.id_tktpendidikan')
            ->join('db_pegawai.unitkerjamaster j', 'b.id_unitkerjamaster = j.id_unitkerjamaster')
             ->where_in('a.statuspeg', [1,2,3])
            ->where('a.id_m_status_pegawai', 1)
            ->where_not_in('b.id_unitkerja', [5, 9050030])
            ->where_in('j.id_unitkerjamaster', ['5002000','5003000','5010001','5004000','5005000','5006000','5007000','5008000','5009000','5001000','5011001']);
        $pegawai1 = $this->db->get()->result_array();

      

        foreach($pegawai1 as $peg){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['unitkerjamaster'][$peg['id_unitkerjamaster']]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['unitkerjamaster'][$peg['id_unitkerjamaster']]['perempuan']++;
        } 
           
        }
        return $result;
    }


    public function laporanJumlahPegawaiMenurutPendidikan(){
    $temp_pendidikan = $this->db->select('*')
                                ->from('db_pegawai.tktpendidikan')
                                ->get()->result_array();
    foreach($temp_pendidikan as $pend){
                $result['pendidikan'][$pend['id_tktpendidikan']] = $pend;
                $result['pendidikan'][$pend['id_tktpendidikan']]['nama'] = $pend['nm_tktpendidikan'];
                $result['pendidikan'][$pend['id_tktpendidikan']]['laki'] = 0;
                $result['pendidikan'][$pend['id_tktpendidikan']]['perempuan'] = 0;
                $result['pendidikan']['belum_terdata']['laki'] = 0;
                $result['pendidikan']['belum_terdata']['perempuan'] = 0;
    }
    
            

        $this->db->select('a.pendidikan,a.jk')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    //  ->where_in('a.statuspeg', [1,2,3])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();

        foreach($pegawai1 as $peg){
        if($peg['pendidikan'] == "0"){
            $peg['pendidikan'] = "0000"; 
        }

        if($peg['pendidikan']){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['pendidikan'][$peg['pendidikan']]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['pendidikan'][$peg['pendidikan']]['perempuan']++;
        } 
        } else {
        //  $result['pendidikan'][]['nama'] = "Belum Terdata";
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
         $result['pendidikan']['belum_terdata']['laki']++; 
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
         $result['pendidikan']['belum_terdata']['perempuan']++; 
        }
        }
        }
        return $result;
    }

    public function laporanJumlahPegawaiMenurutPendidikanPns(){
    $temp_pendidikan = $this->db->select('*')
                                ->from('db_pegawai.tktpendidikan')
                                ->get()->result_array();
    foreach($temp_pendidikan as $pend){
                $result['pendidikan'][$pend['id_tktpendidikan']] = $pend;
                $result['pendidikan'][$pend['id_tktpendidikan']]['nama'] = $pend['nm_tktpendidikan'];
                $result['pendidikan'][$pend['id_tktpendidikan']]['laki'] = 0;
                $result['pendidikan'][$pend['id_tktpendidikan']]['perempuan'] = 0;
                $result['pendidikan']['belum_terdata']['laki'] = 0;
                $result['pendidikan']['belum_terdata']['perempuan'] = 0;
    }
    
            

        $this->db->select('a.pendidikan,a.jk')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->where_in('a.statuspeg', [1,2])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();
        // dd($pegawai1);
        foreach($pegawai1 as $peg){
        if($peg['pendidikan'] == "0"){
            $peg['pendidikan'] = "0000"; 
        }

        if($peg['pendidikan']){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['pendidikan'][$peg['pendidikan']]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['pendidikan'][$peg['pendidikan']]['perempuan']++;
        } 
        } else {
        //  $result['pendidikan'][]['nama'] = "Belum Terdata";
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
         $result['pendidikan']['belum_terdata']['laki']++; 
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
         $result['pendidikan']['belum_terdata']['perempuan']++; 
        }
        }
        }
        return $result;
    }

    public function laporanJumlahPegawaiMenurutPendidikanPppk(){
    $temp_pendidikan = $this->db->select('*')
                                ->from('db_pegawai.tktpendidikan')
                                ->get()->result_array();
    foreach($temp_pendidikan as $pend){
                $result['pendidikan'][$pend['id_tktpendidikan']] = $pend;
                $result['pendidikan'][$pend['id_tktpendidikan']]['nama'] = $pend['nm_tktpendidikan'];
                $result['pendidikan'][$pend['id_tktpendidikan']]['laki'] = 0;
                $result['pendidikan'][$pend['id_tktpendidikan']]['perempuan'] = 0;
                $result['pendidikan']['belum_terdata']['laki'] = 0;
                $result['pendidikan']['belum_terdata']['perempuan'] = 0;
    }
    
            

        $this->db->select('a.pendidikan,a.jk')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->where_in('a.statuspeg', [3,6])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();
        // dd($pegawai1);
        foreach($pegawai1 as $peg){
        if($peg['pendidikan'] == "0"){
            $peg['pendidikan'] = "0000"; 
        }

        if($peg['pendidikan']){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['pendidikan'][$peg['pendidikan']]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['pendidikan'][$peg['pendidikan']]['perempuan']++;
        } 
        } else {
        //  $result['pendidikan'][]['nama'] = "Belum Terdata";
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
         $result['pendidikan']['belum_terdata']['laki']++; 
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
         $result['pendidikan']['belum_terdata']['perempuan']++; 
        }
        }
        }
        return $result;
    }

    public function laporanJumlahPegawaiMenurutGolongan(){

         $temp_pangkat = $this->db->select('*')
                                ->from('db_pegawai.pangkat')
                                ->where_not_in('id_pangkat', [18,19,20,52,0])
                                ->get()->result_array();
        foreach($temp_pangkat as $pang){
            $result['pangkat'][$pang['id_pangkat']] = $pang;
            $result['pangkat'][$pang['id_pangkat']]['nama'] = $pang['nm_pangkat'];
            $result['pangkat'][$pang['id_pangkat']]['laki'] = 0;
            $result['pangkat'][$pang['id_pangkat']]['perempuan'] = 0;
    }
    // dd($temp_pangkat);


        $this->db->select('a.pendidikan,a.jk,a.pangkat')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    // ->where_in('a.statuspeg', [1,2,3])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();
        // dd($pegawai1);
        
        foreach($pegawai1 as $peg){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['pangkat'][$peg['pangkat']]['laki']++;
        } else if($peg['jk'] == 'Perempuan' ||  $peg['jk'] == null) {
        $result['pangkat'][$peg['pangkat']]['perempuan']++;
        } 

        }
        return $result;
    }


    public function laporanJumlahPegawaiMenurutJabatan(){

            $result['jabatan'][1]['nama'] = 'Jabatan Pimpinan Tinggi Utama';
            $result['jabatan'][1]['laki'] = 0;
            $result['jabatan'][1]['perempuan'] = 0;


            $result['jabatan'][2]['nama'] = 'Jabatan Pimpinan Tinggi Madya';
            $result['jabatan'][2]['laki'] = 0;
            $result['jabatan'][2]['perempuan'] = 0;

            $result['jabatan'][3]['nama'] = 'Jabatan Pimpinan Tinggi Pratama';
            $result['jabatan'][3]['laki'] = 0;
            $result['jabatan'][3]['perempuan'] = 0;

            $result['jabatan'][4]['nama'] = 'Administrator';
            $result['jabatan'][4]['laki'] = 0;
            $result['jabatan'][4]['perempuan'] = 0;

            $result['jabatan'][5]['nama'] = 'Pengawas';
            $result['jabatan'][5]['laki'] = 0;
            $result['jabatan'][5]['perempuan'] = 0;

            $result['jabatan'][6]['nama'] = 'Eselon V';
            $result['jabatan'][6]['laki'] = 0;
            $result['jabatan'][6]['perempuan'] = 0;

            $result['jabatan'][7]['nama'] = 'Jabatan Fungsional Guru';
            $result['jabatan'][7]['laki'] = 0;
            $result['jabatan'][7]['perempuan'] = 0;

            $result['jabatan'][8]['nama'] = 'Jabatan Fungsional Medis';
            $result['jabatan'][8]['laki'] = 0;
            $result['jabatan'][8]['perempuan'] = 0;

            $result['jabatan'][9]['nama'] = 'Jabatan Fungsional Teknis';
            $result['jabatan'][9]['laki'] = 0;
            $result['jabatan'][9]['perempuan'] = 0;

            $result['jabatan'][10]['nama'] = 'Jabatan Fungsional Umum';
            $result['jabatan'][10]['laki'] = 0;
            $result['jabatan'][10]['perempuan'] = 0;
            $gurunakes = array("6000000","7005000","8010000","8020000","8000000");


        $this->db->select('a.jk,c.eselon,d.id_unitkerjamaster,c.jenis_jabatan, a.nipbaru_ws')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->join('db_pegawai.unitkerjamaster d', 'b.id_unitkerjamaster = d.id_unitkerjamaster')
                    // ->where_in('a.statuspeg', [1,2,3])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);

        $pegawai1 = $this->db->get()->result_array();
        foreach($pegawai1 as $peg){
        if($peg['eselon'] == "II A" || $peg['eselon'] == "II B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][3]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][3]['perempuan']++;
        } 
        } else if($peg['eselon'] == "III A" || $peg['eselon'] == "III B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][4]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][4]['perempuan']++;
        } 
        } else if($peg['eselon'] == "IV A" || $peg['eselon'] == "IV B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][5]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][5]['perempuan']++;
        } 
        } else if($peg['eselon'] == "V" || $peg['eselon'] == "V") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][6]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][6]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "8010000" || $peg['id_unitkerjamaster'] == "8020000" || $peg['id_unitkerjamaster'] == "8000000") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][7]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][7]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "6000000" || $peg['id_unitkerjamaster'] == "7005000" ) {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][8]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][8]['perempuan']++;
        } 
        } else if(!in_array($peg['id_unitkerjamaster'], $gurunakes)) { 
        if($peg['jenis_jabatan'] == "JFT"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][9]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][9]['perempuan']++;
        } 
        } else {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][10]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][10]['perempuan']++;
        } 
        }
        } 
        }
                  
        // $pegawai1 = $this->db->get()->result_array();
        // foreach($pegawai1 as $peg){
        // if($peg['eselon'] == "II A" || $peg['eselon'] == "II B") {
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][3]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][3]['perempuan']++;
        // } 
        // } else if($peg['eselon'] == "III A" || $peg['eselon'] == "III B") {
        
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][4]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][4]['perempuan']++;
        // } 
        // } else if($peg['eselon'] == "IV A" || $peg['eselon'] == "IV B") {
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][5]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][5]['perempuan']++;
        // } 
        // } else if($peg['eselon'] == "V" || $peg['eselon'] == "V") {
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][6]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][6]['perempuan']++;
        // } 
        // } else if($peg['id_unitkerjamaster'] == "8010000" || $peg['id_unitkerjamaster'] == "8020000" || $peg['id_unitkerjamaster'] == "8000000") {
        // if($peg['jenis_jabatan'] == "JFT"){
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][7]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][7]['perempuan']++;
        // } 
        // } else {
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][10]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][10]['perempuan']++;
        // } 
        // }
        // } else if($peg['id_unitkerjamaster'] == "6000000" || $peg['id_unitkerjamaster'] == "7005000" ) {
        // if($peg['jenis_jabatan'] == "JFT"){
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][8]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][8]['perempuan']++;
        // } 
        // } else {
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][10]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][10]['perempuan']++;
        // } 
        // }
   
        // } else if(!in_array($peg['id_unitkerjamaster'], $gurunakes)) { 
        // if($peg['jenis_jabatan'] == "JFT"){
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][9]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][9]['perempuan']++;
        // } 
        // } else {
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['jabatan'][10]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['jabatan'][10]['perempuan']++;
        // } 
        // }
        // } 

        // }
        return $result;
    }

    public function laporanJumlahPegawaiFungsionalMenurutKategori(){

        $result['jabatan'][1]['nama'] = 'Utama';
        $result['jabatan'][1]['laki'] = 0;
        $result['jabatan'][1]['perempuan'] = 0;
        $result['jabatan'][1]['list_pegawai'] = null;

        $result['jabatan'][2]['nama'] = 'Madya';
        $result['jabatan'][2]['laki'] = 0;
        $result['jabatan'][2]['perempuan'] = 0;
        $result['jabatan'][2]['list_pegawai'] = null;
        
        $result['jabatan'][3]['nama'] = 'Muda';
        $result['jabatan'][3]['laki'] = 0;
        $result['jabatan'][3]['perempuan'] = 0;
        $result['jabatan'][3]['list_pegawai'] = null;

        $result['jabatan'][4]['nama'] = 'Pertama';
        $result['jabatan'][4]['laki'] = 0;
        $result['jabatan'][4]['perempuan'] = 0;
        $result['jabatan'][4]['list_pegawai'] = null;

        $result['jabatan'][5]['nama'] = 'Penyelia';
        $result['jabatan'][5]['laki'] = 0;
        $result['jabatan'][5]['perempuan'] = 0;
        $result['jabatan'][5]['list_pegawai'] = null;

        $result['jabatan'][6]['nama'] = 'Mahir';
        $result['jabatan'][6]['laki'] = 0;
        $result['jabatan'][6]['perempuan'] = 0;
        $result['jabatan'][6]['list_pegawai'] = null;

        $result['jabatan'][7]['nama'] = 'Terampil';
        $result['jabatan'][7]['laki'] = 0;
        $result['jabatan'][7]['perempuan'] = 0;
        $result['jabatan'][7]['list_pegawai'] = null;

        $result['jabatan'][8]['nama'] = 'Pemula';
        $result['jabatan'][8]['laki'] = 0;
        $result['jabatan'][8]['perempuan'] = 0;
        $result['jabatan'][8]['list_pegawai'] = null;


        $result['jabatan'][9]['nama'] = 'Lainnya';
        $result['jabatan'][9]['laki'] = 0;
        $result['jabatan'][9]['perempuan'] = 0;
        $result['jabatan'][9]['list_pegawai'] = null;



        $this->db->select('a.nipbaru_ws,a.jk,c.eselon,d.id_unitkerjamaster,c.jenis_jabatan,c.nama_jabatan,a.pangkat')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->join('db_pegawai.unitkerjamaster d', 'b.id_unitkerjamaster = d.id_unitkerjamaster')
                    ->where('c.jenis_jabatan', 'JFT')
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
        $pegawai1 = $this->db->get()->result_array();
        // dd($pegawai1);
        foreach($pegawai1 as $peg){
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][1]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][1]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][1]['perempuan']++;
        } 
        } else if(substr($peg['nama_jabatan'], -5) == "Madya"){
        $result['jabatan'][2]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][2]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][2]['perempuan']++;
        } 
        } else if(substr($peg['nama_jabatan'], -4) == "Muda"){
        $result['jabatan'][3]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][3]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][3]['perempuan']++;
        } 
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama"){
        $result['jabatan'][4]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][4]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][4]['perempuan']++;
        } 
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia"){
        $result['jabatan'][5]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][5]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][5]['perempuan']++;
        } 
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir"){
        $result['jabatan'][6]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][6]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][6]['perempuan']++;
        } 
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil"){
        $result['jabatan'][7]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][7]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][7]['perempuan']++;
        } 
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula"){
        $result['jabatan'][8]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][8]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][8]['perempuan']++;
        } 
        } else {
        $result['jabatan'][9]['list_pegawai'][] = $peg;
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][9]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][9]['perempuan']++;
        } 
        } 
        }   
        return $result;
    }

    public function laporanJumlahPegawaiFungsionalMenurutGolKategori(){

            $result['jabatan'][1]['nama'] = 'IV/e';
            $result['jabatan'][1]['utama'] = 0;
            $result['jabatan'][1]['madya'] = 0;
            $result['jabatan'][1]['muda'] = 0;
            $result['jabatan'][1]['pertama'] = 0;
            $result['jabatan'][1]['penyelia'] = 0;
            $result['jabatan'][1]['mahir'] = 0;
            $result['jabatan'][1]['terampil'] = 0;
            $result['jabatan'][1]['pemula'] = 0;



            $result['jabatan'][2]['nama'] = 'IV/d';
            $result['jabatan'][2]['utama'] = 0;
            $result['jabatan'][2]['madya'] = 0;
            $result['jabatan'][2]['muda'] = 0;
            $result['jabatan'][2]['pertama'] = 0;
            $result['jabatan'][2]['penyelia'] = 0;
            $result['jabatan'][2]['mahir'] = 0;
            $result['jabatan'][2]['terampil'] = 0;
            $result['jabatan'][2]['pemula'] = 0;

            
            $result['jabatan'][3]['nama'] = 'IV/c';
            $result['jabatan'][3]['utama'] = 0;
            $result['jabatan'][3]['madya'] = 0;
            $result['jabatan'][3]['muda'] = 0;
            $result['jabatan'][3]['pertama'] = 0;
            $result['jabatan'][3]['penyelia'] = 0;
            $result['jabatan'][3]['mahir'] = 0;
            $result['jabatan'][3]['terampil'] = 0;
            $result['jabatan'][3]['pemula'] = 0;

            
            $result['jabatan'][4]['nama'] = 'IV/b';
            $result['jabatan'][4]['utama'] = 0;
            $result['jabatan'][4]['madya'] = 0;
            $result['jabatan'][4]['muda'] = 0;
            $result['jabatan'][4]['pertama'] = 0;
            $result['jabatan'][4]['penyelia'] = 0;
            $result['jabatan'][4]['mahir'] = 0;
            $result['jabatan'][4]['terampil'] = 0;
            $result['jabatan'][4]['pemula'] = 0;

            $result['jabatan'][5]['nama'] = 'IV/a';
            $result['jabatan'][5]['utama'] = 0;
            $result['jabatan'][5]['madya'] = 0;
            $result['jabatan'][5]['muda'] = 0;
            $result['jabatan'][5]['pertama'] = 0;
            $result['jabatan'][5]['penyelia'] = 0;
            $result['jabatan'][5]['mahir'] = 0;
            $result['jabatan'][5]['terampil'] = 0;
            $result['jabatan'][5]['pemula'] = 0;

            $result['jabatan'][6]['nama'] = 'III/d';
            $result['jabatan'][6]['utama'] = 0;
            $result['jabatan'][6]['madya'] = 0;
            $result['jabatan'][6]['muda'] = 0;
            $result['jabatan'][6]['pertama'] = 0;
            $result['jabatan'][6]['penyelia'] = 0;
            $result['jabatan'][6]['mahir'] = 0;
            $result['jabatan'][6]['terampil'] = 0;
            $result['jabatan'][6]['pemula'] = 0;

            $result['jabatan'][7]['nama'] = 'III/c';
            $result['jabatan'][7]['utama'] = 0;
            $result['jabatan'][7]['madya'] = 0;
            $result['jabatan'][7]['muda'] = 0;
            $result['jabatan'][7]['pertama'] = 0;
            $result['jabatan'][7]['penyelia'] = 0;
            $result['jabatan'][7]['mahir'] = 0;
            $result['jabatan'][7]['terampil'] = 0;
            $result['jabatan'][7]['pemula'] = 0;

            $result['jabatan'][8]['nama'] = 'III/b';
            $result['jabatan'][8]['utama'] = 0;
            $result['jabatan'][8]['madya'] = 0;
            $result['jabatan'][8]['muda'] = 0;
            $result['jabatan'][8]['pertama'] = 0;
            $result['jabatan'][8]['penyelia'] = 0;
            $result['jabatan'][8]['mahir'] = 0;
            $result['jabatan'][8]['terampil'] = 0;
            $result['jabatan'][8]['pemula'] = 0;

            $result['jabatan'][9]['nama'] = 'III/a';
            $result['jabatan'][9]['utama'] = 0;
            $result['jabatan'][9]['madya'] = 0;
            $result['jabatan'][9]['muda'] = 0;
            $result['jabatan'][9]['pertama'] = 0;
            $result['jabatan'][9]['penyelia'] = 0;
            $result['jabatan'][9]['mahir'] = 0;
            $result['jabatan'][9]['terampil'] = 0;
            $result['jabatan'][9]['pemula'] = 0;

            $result['jabatan'][10]['nama'] = 'II/d';
            $result['jabatan'][10]['utama'] = 0;
            $result['jabatan'][10]['madya'] = 0;
            $result['jabatan'][10]['muda'] = 0;
            $result['jabatan'][10]['pertama'] = 0;
            $result['jabatan'][10]['penyelia'] = 0;
            $result['jabatan'][10]['mahir'] = 0;
            $result['jabatan'][10]['terampil'] = 0;
            $result['jabatan'][10]['pemula'] = 0;

            $result['jabatan'][11]['nama'] = 'II/c';
            $result['jabatan'][11]['utama'] = 0;
            $result['jabatan'][11]['madya'] = 0;
            $result['jabatan'][11]['muda'] = 0;
            $result['jabatan'][11]['pertama'] = 0;
            $result['jabatan'][11]['penyelia'] = 0;
            $result['jabatan'][11]['mahir'] = 0;
            $result['jabatan'][11]['terampil'] = 0;
            $result['jabatan'][11]['pemula'] = 0;

            $result['jabatan'][12]['nama'] = 'II/b';
            $result['jabatan'][12]['utama'] = 0;
            $result['jabatan'][12]['madya'] = 0;
            $result['jabatan'][12]['muda'] = 0;
            $result['jabatan'][12]['pertama'] = 0;
            $result['jabatan'][12]['penyelia'] = 0;
            $result['jabatan'][12]['mahir'] = 0;
            $result['jabatan'][12]['terampil'] = 0;
            $result['jabatan'][12]['pemula'] = 0;

            $result['jabatan'][13]['nama'] = 'II/a';
            $result['jabatan'][13]['utama'] = 0;
            $result['jabatan'][13]['madya'] = 0;
            $result['jabatan'][13]['muda'] = 0;
            $result['jabatan'][13]['pertama'] = 0;
            $result['jabatan'][13]['penyelia'] = 0;
            $result['jabatan'][13]['mahir'] = 0;
            $result['jabatan'][13]['terampil'] = 0;
            $result['jabatan'][13]['pemula'] = 0;

            $result['jabatan'][14]['nama'] = 'I/d';
            $result['jabatan'][14]['utama'] = 0;
            $result['jabatan'][14]['madya'] = 0;
            $result['jabatan'][14]['muda'] = 0;
            $result['jabatan'][14]['pertama'] = 0;
            $result['jabatan'][14]['penyelia'] = 0;
            $result['jabatan'][14]['mahir'] = 0;
            $result['jabatan'][14]['terampil'] = 0;
            $result['jabatan'][14]['pemula'] = 0;

            $result['jabatan'][15]['nama'] = 'I/c';
            $result['jabatan'][15]['utama'] = 0;
            $result['jabatan'][15]['madya'] = 0;
            $result['jabatan'][15]['muda'] = 0;
            $result['jabatan'][15]['pertama'] = 0;
            $result['jabatan'][15]['penyelia'] = 0;
            $result['jabatan'][15]['mahir'] = 0;
            $result['jabatan'][15]['terampil'] = 0;
            $result['jabatan'][15]['pemula'] = 0;

            $result['jabatan'][16]['nama'] = 'I/b';
            $result['jabatan'][16]['utama'] = 0;
            $result['jabatan'][16]['madya'] = 0;
            $result['jabatan'][16]['muda'] = 0;
            $result['jabatan'][16]['pertama'] = 0;
            $result['jabatan'][16]['penyelia'] = 0;
            $result['jabatan'][16]['mahir'] = 0;
            $result['jabatan'][16]['terampil'] = 0;
            $result['jabatan'][16]['pemula'] = 0;
            $result['jabatan'][16]['total_jft'] = 0;


            $result['jabatan'][17]['nama'] = 'I/a';
            $result['jabatan'][17]['utama'] = 0;
            $result['jabatan'][17]['madya'] = 0;
            $result['jabatan'][17]['muda'] = 0;
            $result['jabatan'][17]['pertama'] = 0;
            $result['jabatan'][17]['penyelia'] = 0;
            $result['jabatan'][17]['mahir'] = 0;
            $result['jabatan'][17]['terampil'] = 0;
            $result['jabatan'][17]['pemula'] = 0;
            $result['jabatan'][17]['total_jft'] = 0;


            $result['jabatan'][18]['nama'] = 'XI';
            $result['jabatan'][18]['utama'] = 0;
            $result['jabatan'][18]['madya'] = 0;
            $result['jabatan'][18]['muda'] = 0;
            $result['jabatan'][18]['pertama'] = 0;
            $result['jabatan'][18]['penyelia'] = 0;
            $result['jabatan'][18]['mahir'] = 0;
            $result['jabatan'][18]['terampil'] = 0;
            $result['jabatan'][18]['pemula'] = 0;
            $result['jabatan'][18]['total_jft'] = 0;


            $result['jabatan'][19]['nama'] = 'X';
            $result['jabatan'][19]['utama'] = 0;
            $result['jabatan'][19]['madya'] = 0;
            $result['jabatan'][19]['muda'] = 0;
            $result['jabatan'][19]['pertama'] = 0;
            $result['jabatan'][19]['penyelia'] = 0;
            $result['jabatan'][19]['mahir'] = 0;
            $result['jabatan'][19]['terampil'] = 0;
            $result['jabatan'][19]['pemula'] = 0;
            $result['jabatan'][19]['total_jft'] = 0;


            $result['jabatan'][20]['nama'] = 'IX';
            $result['jabatan'][20]['utama'] = 0;
            $result['jabatan'][20]['madya'] = 0;
            $result['jabatan'][20]['muda'] = 0;
            $result['jabatan'][20]['pertama'] = 0;
            $result['jabatan'][20]['penyelia'] = 0;
            $result['jabatan'][20]['mahir'] = 0;
            $result['jabatan'][20]['terampil'] = 0;
            $result['jabatan'][20]['pemula'] = 0;
            $result['jabatan'][20]['total_jft'] = 0;


            $result['jabatan'][21]['nama'] = 'VII';
            $result['jabatan'][21]['utama'] = 0;
            $result['jabatan'][21]['madya'] = 0;
            $result['jabatan'][21]['muda'] = 0;
            $result['jabatan'][21]['pertama'] = 0;
            $result['jabatan'][21]['penyelia'] = 0;
            $result['jabatan'][21]['mahir'] = 0;
            $result['jabatan'][21]['terampil'] = 0;
            $result['jabatan'][21]['pemula'] = 0;
            $result['jabatan'][21]['total_jft'] = 0;


            $result['jabatan'][22]['nama'] = 'V';
            $result['jabatan'][22]['utama'] = 0;
            $result['jabatan'][22]['madya'] = 0;
            $result['jabatan'][22]['muda'] = 0;
            $result['jabatan'][22]['pertama'] = 0;
            $result['jabatan'][22]['penyelia'] = 0;
            $result['jabatan'][22]['mahir'] = 0;
            $result['jabatan'][22]['terampil'] = 0;
            $result['jabatan'][22]['pemula'] = 0;
            $result['jabatan'][22]['total_jft'] = 0;


            $result['jabatan'][23]['nama'] = 'IV';
            $result['jabatan'][23]['utama'] = 0;
            $result['jabatan'][23]['madya'] = 0;
            $result['jabatan'][23]['muda'] = 0;
            $result['jabatan'][23]['pertama'] = 0;
            $result['jabatan'][23]['penyelia'] = 0;
            $result['jabatan'][23]['mahir'] = 0;
            $result['jabatan'][23]['terampil'] = 0;
            $result['jabatan'][23]['pemula'] = 0;
            $result['jabatan'][23]['total_jft'] = 0;


            $result['jabatan'][24]['nama'] = 'III';
            $result['jabatan'][24]['utama'] = 0;
            $result['jabatan'][24]['madya'] = 0;
            $result['jabatan'][24]['muda'] = 0;
            $result['jabatan'][24]['pertama'] = 0;
            $result['jabatan'][24]['penyelia'] = 0;
            $result['jabatan'][24]['mahir'] = 0;
            $result['jabatan'][24]['terampil'] = 0;
            $result['jabatan'][24]['pemula'] = 0;
            $result['jabatan'][24]['total_jft'] = 0;


            $result['jabatan'][25]['nama'] = 'II';
            $result['jabatan'][25]['utama'] = 0;
            $result['jabatan'][25]['madya'] = 0;
            $result['jabatan'][25]['muda'] = 0;
            $result['jabatan'][25]['pertama'] = 0;
            $result['jabatan'][25]['penyelia'] = 0;
            $result['jabatan'][25]['mahir'] = 0;
            $result['jabatan'][25]['terampil'] = 0;
            $result['jabatan'][25]['pemula'] = 0;
            $result['jabatan'][25]['total_jft'] = 0;


            $result['jabatan'][26]['nama'] = 'I';
            $result['jabatan'][26]['utama'] = 0;
            $result['jabatan'][26]['madya'] = 0;
            $result['jabatan'][26]['muda'] = 0;
            $result['jabatan'][26]['pertama'] = 0;
            $result['jabatan'][26]['penyelia'] = 0;
            $result['jabatan'][26]['mahir'] = 0;
            $result['jabatan'][26]['terampil'] = 0;
            $result['jabatan'][26]['pemula'] = 0;
            $result['jabatan'][26]['total_jft'] = 0;


            $result['jabatan'][27]['nama'] = '-';
            $result['jabatan'][27]['utama'] = 0;
            $result['jabatan'][27]['madya'] = 0;
            $result['jabatan'][27]['muda'] = 0;
            $result['jabatan'][27]['pertama'] = 0;
            $result['jabatan'][27]['penyelia'] = 0;
            $result['jabatan'][27]['mahir'] = 0;
            $result['jabatan'][27]['terampil'] = 0;
            $result['jabatan'][27]['pemula'] = 0;

            $result['jabatan'][28]['nama'] = 'JFT Lainnya';
            $result['jabatan'][28]['utama'] = 0;
            $result['jabatan'][28]['madya'] = 0;
            $result['jabatan'][28]['muda'] = 0;
            $result['jabatan'][28]['pertama'] = 0;
            $result['jabatan'][28]['penyelia'] = 0;
            $result['jabatan'][28]['mahir'] = 0;
            $result['jabatan'][28]['terampil'] = 0;
            $result['jabatan'][28]['pemula'] = 0;
            $result['jabatan'][28]['total_jft'] = 0;
            $result['jabatan'][28]['list_pegawai'] = null;



        $this->db->select('a.jk,c.eselon,d.id_unitkerjamaster,c.jenis_jabatan,c.nama_jabatan,a.pangkat')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->join('db_pegawai.unitkerjamaster d', 'b.id_unitkerjamaster = d.id_unitkerjamaster')
                    ->where('c.jenis_jabatan', 'JFT')
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();
        // dd($pegawai1);
        foreach($pegawai1 as $peg){
        if($peg['pangkat'] == "45" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][1]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][1]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][1]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][1]['pertama']++;
        }  else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "44" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][2]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][2]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][2]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][2]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][2]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][2]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][2]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][2]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "43" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][3]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][3]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][3]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][3]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][3]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][3]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][3]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][3]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "42" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][4]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][4]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][4]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][4]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][4]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][4]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][4]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][4]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "41" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][5]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][5]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][5]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][5]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][5]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][5]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][5]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][5]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "34" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][6]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][6]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][6]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][6]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][6]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][6]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][6]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][6]['pemula']++;
        }else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "33" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][7]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][7]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][7]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][7]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][7]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][7]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][7]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][7]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "32" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][8]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][8]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][8]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][8]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][8]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][8]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][8]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][8]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "31" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][9]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][9]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][9]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][9]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][9]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][9]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][9]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][9]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "24" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][10]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][10]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][10]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][10]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][10]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][10]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][10]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][10]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "23" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][11]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][11]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][11]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][11]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][11]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][11]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][11]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][11]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "22" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][12]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][12]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][12]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][12]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][12]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][12]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][12]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][12]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "21" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][13]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][13]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][13]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][13]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][13]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][13]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][13]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][13]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "14" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][14]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][14]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][14]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][14]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][14]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][14]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][14]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][14]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "13" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][15]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][15]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][15]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][15]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][15]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][15]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][15]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][15]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "12" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][16]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][16]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][16]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][16]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][16]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][16]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][16]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][16]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "11" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][17]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][17]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][17]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][17]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][17]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][17]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][17]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][17]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "60" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][19]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][19]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][19]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][19]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][19]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][19]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][19]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][19]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "59" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][20]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][20]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][20]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][20]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][20]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][20]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][20]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][20]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "57" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][21]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][21]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][21]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][21]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][21]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][21]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][21]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][21]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "55" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][22]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][22]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][22]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][22]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][22]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][22]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][22]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][22]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "54" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][23]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][23]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][23]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][23]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][23]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][23]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][23]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][23]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "53" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][24]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][24]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][24]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][24]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][24]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][24]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][24]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][24]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "52" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][25]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][25]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][25]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][25]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][25]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][25]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][25]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][25]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "51" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][26]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][26]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][26]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][26]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][26]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][26]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][26]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][26]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } else if($peg['pangkat'] == "50" ) {
        if(substr($peg['nama_jabatan'], -5) == "Utama"){
        $result['jabatan'][27]['utama']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Madya") {
        $result['jabatan'][27]['madya']++;
        } else if(substr($peg['nama_jabatan'], -4) == "Muda") {
        $result['jabatan'][27]['muda']++;
        } else if(substr($peg['nama_jabatan'], -7) == "Pertama") {
        $result['jabatan'][27]['pertama']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Penyelia") {
        $result['jabatan'][27]['penyelia']++;
        } else if(substr($peg['nama_jabatan'], -5) == "Mahir") {
        $result['jabatan'][27]['mahir']++;
        } else if(substr($peg['nama_jabatan'], -8) == "Terampil") {
        $result['jabatan'][27]['terampil']++;
        } else if(substr($peg['nama_jabatan'], -6) == "Pemula") {
        $result['jabatan'][27]['pemula']++;
        } else  {
        $result['jabatan'][28]['total_jft']++;
        } 
        } 

  
        }   
        
        return $result;
    }

    public function laporanJumlahPegawaiMenurutJabatanPns(){

            $result['jabatan'][1]['nama'] = 'Jabatan Pimpinan Tinggi Utama';
            $result['jabatan'][1]['laki'] = 0;
            $result['jabatan'][1]['perempuan'] = 0;


            $result['jabatan'][2]['nama'] = 'Jabatan Pimpinan Tinggi Madya';
            $result['jabatan'][2]['laki'] = 0;
            $result['jabatan'][2]['perempuan'] = 0;

            $result['jabatan'][3]['nama'] = 'Jabatan Pimpinan Tinggi Pratama';
            $result['jabatan'][3]['laki'] = 0;
            $result['jabatan'][3]['perempuan'] = 0;

            $result['jabatan'][4]['nama'] = 'Administrator';
            $result['jabatan'][4]['laki'] = 0;
            $result['jabatan'][4]['perempuan'] = 0;

            $result['jabatan'][5]['nama'] = 'Pengawas';
            $result['jabatan'][5]['laki'] = 0;
            $result['jabatan'][5]['perempuan'] = 0;

            $result['jabatan'][6]['nama'] = 'Eselon V';
            $result['jabatan'][6]['laki'] = 0;
            $result['jabatan'][6]['perempuan'] = 0;

            $result['jabatan'][7]['nama'] = 'Jabatan Fungsional Guru ';
            $result['jabatan'][7]['laki'] = 0;
            $result['jabatan'][7]['perempuan'] = 0;

            $result['jabatan'][8]['nama'] = 'Jabatan Fungsional Medis';
            $result['jabatan'][8]['laki'] = 0;
            $result['jabatan'][8]['perempuan'] = 0;

            $result['jabatan'][9]['nama'] = 'Jabatan Fungsional Teknis';
            $result['jabatan'][9]['laki'] = 0;
            $result['jabatan'][9]['perempuan'] = 0;

            $result['jabatan'][10]['nama'] = 'Jabatan Fungsional Umum';
            $result['jabatan'][10]['laki'] = 0;
            $result['jabatan'][10]['perempuan'] = 0;
            $gurunakes = array("6000000","7005000","8010000","8020000","8000000");


        $this->db->select('a.jk,c.eselon,d.id_unitkerjamaster,c.jenis_jabatan')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->join('db_pegawai.unitkerjamaster d', 'b.id_unitkerjamaster = d.id_unitkerjamaster')
                    ->where_in('a.statuspeg', [1,2])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();
        foreach($pegawai1 as $peg){
        if($peg['eselon'] == "II A" || $peg['eselon'] == "II B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][3]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][3]['perempuan']++;
        } 
        } else if($peg['eselon'] == "III A" || $peg['eselon'] == "III B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][4]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][4]['perempuan']++;
        } 
        } else if($peg['eselon'] == "IV A" || $peg['eselon'] == "IV B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][5]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][5]['perempuan']++;
        } 
        } else if($peg['eselon'] == "V" || $peg['eselon'] == "V") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][6]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][6]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "8010000" || $peg['id_unitkerjamaster'] == "8020000" || $peg['id_unitkerjamaster'] == "8000000") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][7]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][7]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "6000000" || $peg['id_unitkerjamaster'] == "7005000" ) {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][8]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][8]['perempuan']++;
        } 
        } else if(!in_array($peg['id_unitkerjamaster'], $gurunakes)) { 
        if($peg['jenis_jabatan'] == "JFT"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][9]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][9]['perempuan']++;
        } 
        } else {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][10]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][10]['perempuan']++;
        } 
        }
        } 

        }
        return $result;
    }


    public function laporanJumlahPegawaiMenurutJabatanPppk(){

            $result['jabatan'][1]['nama'] = 'Jabatan Pimpinan Tinggi Utama';
            $result['jabatan'][1]['laki'] = 0;
            $result['jabatan'][1]['perempuan'] = 0;


            $result['jabatan'][2]['nama'] = 'Jabatan Pimpinan Tinggi Madya';
            $result['jabatan'][2]['laki'] = 0;
            $result['jabatan'][2]['perempuan'] = 0;

            $result['jabatan'][3]['nama'] = 'Jabatan Pimpinan Tinggi Pratama';
            $result['jabatan'][3]['laki'] = 0;
            $result['jabatan'][3]['perempuan'] = 0;

            $result['jabatan'][4]['nama'] = 'Administrator';
            $result['jabatan'][4]['laki'] = 0;
            $result['jabatan'][4]['perempuan'] = 0;

            $result['jabatan'][5]['nama'] = 'Pengawas';
            $result['jabatan'][5]['laki'] = 0;
            $result['jabatan'][5]['perempuan'] = 0;

            $result['jabatan'][6]['nama'] = 'Eselon V';
            $result['jabatan'][6]['laki'] = 0;
            $result['jabatan'][6]['perempuan'] = 0;

            $result['jabatan'][7]['nama'] = 'Jabatan Fungsional Guru ';
            $result['jabatan'][7]['laki'] = 0;
            $result['jabatan'][7]['perempuan'] = 0;

            $result['jabatan'][8]['nama'] = 'Jabatan Fungsional Medis';
            $result['jabatan'][8]['laki'] = 0;
            $result['jabatan'][8]['perempuan'] = 0;

            $result['jabatan'][9]['nama'] = 'Jabatan Fungsional Teknis';
            $result['jabatan'][9]['laki'] = 0;
            $result['jabatan'][9]['perempuan'] = 0;

            $result['jabatan'][10]['nama'] = 'Jabatan Fungsional Umum';
            $result['jabatan'][10]['laki'] = 0;
            $result['jabatan'][10]['perempuan'] = 0;
            $gurunakes = array("6000000","7005000","8010000","8020000","8000000");


        $this->db->select('a.jk,c.eselon,d.id_unitkerjamaster,c.jenis_jabatan')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->join('db_pegawai.unitkerjamaster d', 'b.id_unitkerjamaster = d.id_unitkerjamaster')
                    ->where_in('a.statuspeg', [3,6])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();
        foreach($pegawai1 as $peg){
        if($peg['eselon'] == "II A" || $peg['eselon'] == "II B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][3]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][3]['perempuan']++;
        } 
        } else if($peg['eselon'] == "III A" || $peg['eselon'] == "III B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][4]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][4]['perempuan']++;
        } 
        } else if($peg['eselon'] == "IV A" || $peg['eselon'] == "IV B") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][5]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][5]['perempuan']++;
        } 
        } else if($peg['eselon'] == "V" || $peg['eselon'] == "V") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][6]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][6]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "8010000" || $peg['id_unitkerjamaster'] == "8020000" || $peg['id_unitkerjamaster'] == "8000000") {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][7]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][7]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "6000000" || $peg['id_unitkerjamaster'] == "7005000" ) {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][8]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][8]['perempuan']++;
        } 
        } else if(!in_array($peg['id_unitkerjamaster'], $gurunakes)) { 
        if($peg['jenis_jabatan'] == "JFT"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][9]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][9]['perempuan']++;
        } 
        } else {
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['jabatan'][10]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['jabatan'][10]['perempuan']++;
        } 
        }
        } 

        }
        return $result;
    }

    public function laporanJumlahPegawaiMenurutSkpd(){
         $temp_skpd = $this->db->select('*')
                                ->from('db_pegawai.unitkerja a')
                                ->join('db_pegawai.unitkerja b', 'a.id_unitkerjamaster = b.id_unitkerjamaster')
                                ->where_not_in('b.id_unitkerjamaster', ['9050000','','0000000','6000000','8010000','8020000','8000000','5002000','5003000','5010001','5004000','5005000','5006000','5007000','5008000','5009000','5001000','5011001'])
                                // ->where_not_in('b.id_unitkerjamaster', ['6000000','8010000','8020000','8000000','5001000'])
                                // ->where_not_in('b.id_unitkerjamaster', ['5001000'])
                                // ->where_not_in('b.id_unitkerja', [5, 9050030])
                                ->order_by('b.id_unitkerjamaster', 'ASC')
                                ->order_by('b.id_unitkerja', 'ASC')

                                ->get()->result_array();
                                // dd($temp_skpd);
        foreach($temp_skpd as $skpd){
            $result['skpd'][$skpd['id_unitkerja']] = $skpd;
            $result['skpd'][$skpd['id_unitkerja']]['nama'] = $skpd['nm_unitkerja'];
            $result['skpd'][$skpd['id_unitkerja']]['laki'] = 0;
            $result['skpd'][$skpd['id_unitkerja']]['perempuan'] = 0;
        }

        $result['skpd'][5001000]['nama'] = 'Kecamatan Bunaken';
        $result['skpd'][5001000]['laki'] = 0;
        $result['skpd'][5001000]['perempuan'] = 0;

        $result['skpd'][5002000]['nama'] = 'Kecamatan Tuminting';
        $result['skpd'][5002000]['laki'] = 0;
        $result['skpd'][5002000]['perempuan'] = 0;

        $result['skpd'][5003000]['nama'] = 'Kecamatan Singkil';
        $result['skpd'][5003000]['laki'] = 0;
        $result['skpd'][5003000]['perempuan'] = 0;
        
        $result['skpd'][5004000]['nama'] = 'Kecamatan Wenang';
        $result['skpd'][5004000]['laki'] = 0;
        $result['skpd'][5004000]['perempuan'] = 0;

        $result['skpd'][5005000]['nama'] = 'Kecamatan Tikala';
        $result['skpd'][5005000]['laki'] = 0;
        $result['skpd'][5005000]['perempuan'] = 0;

        $result['skpd'][5006000]['nama'] = 'Kecamatan Sario';
        $result['skpd'][5006000]['laki'] = 0;
        $result['skpd'][5006000]['perempuan'] = 0;

        $result['skpd'][5007000]['nama'] = 'Kecamatan Wanea';
        $result['skpd'][5007000]['laki'] = 0;
        $result['skpd'][5007000]['perempuan'] = 0;

        $result['skpd'][5008000]['nama'] = 'Kecamatan Mapanget';
        $result['skpd'][5008000]['laki'] = 0;
        $result['skpd'][5008000]['perempuan'] = 0;

        $result['skpd'][5009000]['nama'] = 'Kecamatan Malalayang';
        $result['skpd'][5009000]['laki'] = 0;
        $result['skpd'][5009000]['perempuan'] = 0;

        $result['skpd'][5010001]['nama'] = 'Kecamatan Paal Dua';
        $result['skpd'][5010001]['laki'] = 0;
        $result['skpd'][5010001]['perempuan'] = 0;

        $result['skpd'][5011001]['nama'] = 'Kecamatan Bunaken Kepulauan';
        $result['skpd'][5011001]['laki'] = 0;
        $result['skpd'][5011001]['perempuan'] = 0;

        $result['skpd'][6000000]['nama'] = 'Puskesmas/Gudang Farmasi';
        $result['skpd'][6000000]['laki'] = 0;
        $result['skpd'][6000000]['perempuan'] = 0;

        $result['skpd'][8000000]['nama'] = 'Taman Kanak-kanak';
        $result['skpd'][8000000]['laki'] = 0;
        $result['skpd'][8000000]['perempuan'] = 0;


        $result['skpd'][8010000]['nama'] = 'Sekolah Dasar';
        $result['skpd'][8010000]['laki'] = 0;
        $result['skpd'][8010000]['perempuan'] = 0;

        $result['skpd'][8020000]['nama'] = 'Sekolah Menengah Pertama';
        $result['skpd'][8020000]['laki'] = 0;
        $result['skpd'][8020000]['perempuan'] = 0;


        $this->db->select('b.id_unitkerja,a.jk,b.id_unitkerjamaster')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    //  ->where_in('a.statuspeg', [1,2,3])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
        $pegawai1 = $this->db->get()->result_array();
        // dd($pegawai1);
        foreach($pegawai1 as $peg){

        // if($peg['id_unitkerjamaster'] == "5001000"){
        // if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        // $result['skpd'][5001000]['laki']++;
        // } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        // $result['skpd'][5001000]['perempuan']++;
        // } 
        // } 

        if($peg['id_unitkerjamaster'] == "6000000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][6000000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][6000000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "8010000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][8010000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][8010000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "8020000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][8020000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][8020000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "8000000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][8000000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][8000000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5001000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5001000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5001000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5002000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5002000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5002000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5003000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5003000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5003000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5004000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5004000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5004000]['perempuan']++;
        } 
        }else if($peg['id_unitkerjamaster'] == "5005000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5005000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5005000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5006000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5006000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5006000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5007000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5007000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5007000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5008000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5008000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5008000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5009000"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5009000]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5009000]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5010001"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5010001]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5010001]['perempuan']++;
        } 
        } else if($peg['id_unitkerjamaster'] == "5011001"){
        if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][5011001]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][5011001]['perempuan']++;
        } 
        } else if($peg['jk'] == 'Laki-Laki' || $peg['jk'] == 'Laki-laki'){
        $result['skpd'][$peg['id_unitkerja']]['laki']++;
        } else if($peg['jk'] == 'Perempuan' || $peg['jk'] == null) {
        $result['skpd'][$peg['id_unitkerja']]['perempuan']++;
        } 

        }
        return $result;
    }

    public function laporanJumlahPegawaiMenurutStatusPegawai(){

            $temp_statuspeg = $this->db->select('*')
                                ->from('db_pegawai.statuspeg')
                                ->get()->result_array();
            foreach($temp_statuspeg as $sp){
                $result['statuspeg'][$sp['id_statuspeg']] = $sp;
                $result['statuspeg'][$sp['id_statuspeg']]['nama'] = $sp['nm_statuspeg'];
                $result['statuspeg'][$sp['id_statuspeg']]['jumlah'] = 0;
            }


        $this->db->select('a.pendidikan,a.jk,a.pangkat,a.statuspeg')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    // ->where_in('a.statuspeg', [3])
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);
                  
        $pegawai1 = $this->db->get()->result_array();
         $result['total'] = count($pegawai1);
         $result['total'] = count($pegawai1);
        foreach($pegawai1 as $peg){
        if($peg['statuspeg'] != null){
                    $result['statuspeg'][$peg['statuspeg']]['jumlah']++;
        }

        }
        return $result;
    }

    public function insertUsulLayananMutasiAsn($id_m_layanan)
	{
    //    dd($_FILES);

        $this->db->trans_begin();
        $cek =  $this->db->select('*')
        ->from('t_layanan a')
        ->where('a.id_m_user', $this->input->post('pegawai'))
        ->where('a.flag_active', 1)
        ->where('a.id_m_layanan', $id_m_layanan)
        ->where_in('a.status', [0,2])
        ->get()->result_array();

        if($cek){
            $res = array('msg' => 'Sudah ada usul layanan', 'success' => false);
        } else {
            $nip = $this->input->post('nip');
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
                $nama_file = "rekom_$nip"."_$random_number";
                $target_dir	= './dokumen_layanan/mutasiasn';
           

            // $file2 = null;
            $filepj = null;

            $this->load->library('upload');
            if(isset($_FILES['file2']['name'])){
                $filepj =  "peta_jab_$nip"."_$random_number".".pdf";
                $target_dir_hd	= './dokumen_layanan/mutasiasn';
            }

            
          
            $config['upload_path']          = $target_dir;
            $config['allowed_types']        = 'pdf';
            $config['encrypt_name']			= FALSE;
            $config['overwrite']			= TRUE;
            $config['detect_mime']			= TRUE;
            $config['file_name']            = "$nama_file.pdf";
            // $this->load->library('upload', $config);
            $this->upload->initialize($config);


            // coba upload file		
            if (!$this->upload->do_upload('file')) {
                $data['error']    = strip_tags($this->upload->display_errors());
                $data['token']    = $this->security->get_csrf_hash();
                $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                return $res;
            } else {
                    $dataFile 			= $this->upload->data();
                    $dataUsul['id_m_user']      = $this->input->post('pegawai');
                    $dataUsul['created_by']      = $this->general_library->getId();
                    $dataUsul['id_m_layanan']      = $id_m_layanan;
                    $dataUsul['file_pengantar']      = "$nama_file.pdf";
                    $dataUsul['peta_jabatan']      = $filepj;
                    $this->db->insert('db_efort.t_layanan', $dataUsul);
                    $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }

            if(isset($_FILES['file2']['name'])){
                $config_hd['upload_path']       = $target_dir;
                $config_hd['allowed_types']     = 'pdf';
                $config_hd['encrypt_name']		= FALSE;
                $config_hd['overwrite']			= TRUE;
                $config_hd['detect_mime']		= TRUE;
                $config_hd['file_name']         = $filepj;
                $this->upload->initialize($config_hd);
                if (!$this->upload->do_upload('file2')) {
                    $data['error']    = strip_tags($this->upload->display_errors());
                    $data['token']    = $this->security->get_csrf_hash();
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
                    return $res;
                } else {
                    $dataFile 			= $this->upload->data();
                }
            }

            
        }

    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

    function getRiwayatLayananMutasiAsn($id){
        $this->db->select('*, a.created_date as tanggal_usul, a.id as id_t_layanan')
                       ->from('t_layanan a')
                       ->join('m_user b', 'a.id_m_user = b.id')
                    //    ->where('a.id_m_user', $this->general_library->getId())
                       ->where('a.id_m_layanan', $id)
                       ->where('a.flag_active', 1)
                       ->order_by('a.id','desc');

                       $query = $this->db->get()->result_array();
                       return $query;
   }

   public function submitTambahkebutuhanJf(){
    
                $datapost = $this->input->post();
                
                $this->db->trans_begin();
            
                // $data["id_sub_unsur_penilaian"] = $datapost["sub_unsur_penilaian"];
                // $data["nm_indikator"] = $datapost["indikator"];
                // $data["bobot"] = $datapost["bobot"];
                
                 $this->db->select('*')
                       ->from('t_kebutuhan_fungsional a')
                       ->where('a.id_jabatan', $datapost["id_jabatan"])
                       ->where('a.id_unitkerja', $datapost["id_unitkerja"])
                       ->where('a.flag_active', 1);
                         $cek = $this->db->get()->result_array();
                if($cek){
                $res = array('msg' => 'Sudah data kebutuhan', 'false' => true);
                } else {
                $this->db->insert('t_kebutuhan_fungsional', $datapost);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
                }
               

            
            
                if($this->db->trans_status() == FALSE){
                    $this->db->trans_rollback();
                    // $res['code'] = 1;
                    // $res['message'] = 'Terjadi Kesalahan';
                    // $res['data'] = null;
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false);
                } else {
                    $this->db->trans_commit();
                }
            
                return $res;
            }

    public function submitTambahKegiatanDispensasi(){
    
                $datapost = $this->input->post();
                
                $this->db->trans_begin();
           
                $this->db->insert('t_kegiatan_dispensasi', $datapost);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            
                if($this->db->trans_status() == FALSE){
                    $this->db->trans_rollback();
                    // $res['code'] = 1;
                    // $res['message'] = 'Terjadi Kesalahan';
                    // $res['data'] = null;
                    $res = array('msg' => 'Data gagal disimpan', 'success' => false);
                } else {
                    $this->db->trans_commit();
                }
            
                return $res;
            }
            

    public function loadListkebutuhanJf(){
                return $this->db->select('*')
                                ->from('t_kebutuhan_fungsional a')  
                                ->join('db_pegawai.jabatan b', 'a.id_jabatan = b.id_jabatanpeg')
                                ->join('db_pegawai.unitkerja c', 'a.id_unitkerja = c.id_unitkerja')
                                ->where('a.flag_active', 1)
                                ->order_by('b.nama_jabatan', 'asc')
                                ->get()->result_array();
        }

        public function editKebutuhanJf($id){
            $data['kebutuhan'] = $this->input->post('kebutuhan');

            $this->db->where('id', $id)
                    ->update('t_kebutuhan_fungsional', $data);
                    $res = array('msg' => 'Data berhasil diubah', 'success' => true);
        return $res;

        }

        public function rincianAsn($id_unitkerja){
        $result = null;
        $temp_skpd = $this->db->select('*')
                                ->from('db_pegawai.unitkerja a')
                                ->join('db_pegawai.unitkerja b', 'a.id_unitkerjamaster = b.id_unitkerjamaster')
                                ->where_not_in('b.id_unitkerjamaster', ['9050000','','0000000','6000000','8010000','8020000','8000000','5002000','5003000','5010001','5004000','5005000','5006000','5007000','5008000','5009000','5001000','5011001'])
                                ->order_by('b.id_unitkerjamaster', 'ASC')
                                ->order_by('b.id_unitkerja', 'ASC')

                                ->get()->result_array();
                                // dd($temp_skpd);
        foreach($temp_skpd as $skpd){
            $result['skpd'][$skpd['id_unitkerja']] = $skpd;
            $result['skpd'][$skpd['id_unitkerja']]['nama'] = $skpd['nm_unitkerja'];
        }

        $result['skpd'][5001000]['nama'] = 'Kecamatan Bunaken';
        $result['skpd'][5002000]['nama'] = 'Kecamatan Tuminting';
        $result['skpd'][5003000]['nama'] = 'Kecamatan Singkil';
        $result['skpd'][5004000]['nama'] = 'Kecamatan Wenang';
        $result['skpd'][5005000]['nama'] = 'Kecamatan Tikala';
        $result['skpd'][5006000]['nama'] = 'Kecamatan Sario';
        $result['skpd'][5007000]['nama'] = 'Kecamatan Wanea';
        $result['skpd'][5008000]['nama'] = 'Kecamatan Mapanget';
        $result['skpd'][5009000]['nama'] = 'Kecamatan Malalayang';
        $result['skpd'][5010001]['nama'] = 'Kecamatan Paal Dua';
        $result['skpd'][5011001]['nama'] = 'Kecamatan Bunaken Kepulauan';
        $result['skpd'][6000000]['nama'] = 'Puskesmas/Gudang Farmasi';
        $result['skpd'][8000000]['nama'] = 'Taman Kanak-kanak';
        $result['skpd'][8010000]['nama'] = 'Sekolah Dasar';
        $result['skpd'][8020000]['nama'] = 'Sekolah Menengah Pertama';
     

        $this->db->select('a.skpd,b.nm_unitkerja, b.id_unitkerjamaster, c.jenis_jabatan, count(c.jenis_jabatan) as total')
            ->from('db_pegawai.pegawai a')
            ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
            ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
            ->where('a.id_m_status_pegawai', 1)
            // ->where('a.skpd', 4018000)
            ->where_not_in('c.id_unitkerja', [5, 9050030])
            ->group_by('a.skpd, c.jenis_jabatan');
        $pegawai = $this->db->get()->result_array();

       for($x=1;$x<=15;$x++){
        $result['total_struktural'][$x] = 0; 
        $result['total_jft'][$x] = 0; 
        $result['total_pelaksana'][$x] = 0; 
        }
      
        


            foreach($pegawai as $peg){
            
            if($peg['id_unitkerjamaster'] == "6000000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][6000000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][6000000]['total_struktural'] =  $result['total_struktural'][1] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][6000000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][6000000]['total_jft'] =   $result['total_jft'][1] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][6000000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][6000000]['total_pelaksana'] = $result['total_pelaksana'][1] += $peg['total'];
            }
            } 
            else if($peg['id_unitkerjamaster'] == "8010000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][8010000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8010000]['total_struktural'] =  $result['total_struktural'][2] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][8010000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8010000]['total_jft'] =   $result['total_jft'][2] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][8010000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8010000]['total_pelaksana'] =  $result['total_pelaksana'][2] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "8020000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][8020000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8020000]['total_struktural'] =    $result['total_struktural'][3] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][8020000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8020000]['total_jft'] =    $result['total_jft'][3] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][8020000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8020000]['total_pelaksana'] =   $result['total_pelaksana'][3] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "8000000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][8000000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8000000]['total_struktural'] =   $result['total_struktural'][4] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][8000000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8000000]['total_jft'] =   $result['total_jft'][4] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][8000000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][8000000]['total_pelaksana'] =  $result['total_pelaksana'][4] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5001000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5001000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5001000]['total_struktural'] =   $result['total_struktural'][5] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5001000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5001000]['total_jft'] =   $result['total_jft'][5] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5001000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5001000]['total_pelaksana'] =  $result['total_pelaksana'][5] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5002000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5002000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5002000]['total_struktural'] =   $result['total_struktural'][6] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5002000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5002000]['total_jft'] =   $result['total_jft'][6] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5002000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5002000]['total_pelaksana'] =  $result['total_pelaksana'][6] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5003000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5003000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5003000]['total_struktural'] =   $result['total_struktural'][7] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5003000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5003000]['total_jft'] =   $result['total_jft'][7] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5003000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5003000]['total_pelaksana'] =  $result['total_pelaksana'][7] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5004000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5004000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5004000]['total_struktural'] =   $result['total_struktural'][8] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5004000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5004000]['total_jft'] =   $result['total_jft'][8] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5004000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5004000]['total_pelaksana'] =  $result['total_pelaksana'][8] += $peg['total'];
            }
            }else if($peg['id_unitkerjamaster'] == "5005000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5005000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5005000]['total_struktural'] =   $result['total_struktural'][9] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5005000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5005000]['total_jft'] =   $result['total_jft'][9] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5005000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5005000]['total_pelaksana'] =  $result['total_pelaksana'][9] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5006000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5006000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5006000]['total_struktural'] =   $result['total_struktural'][10] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5006000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5006000]['total_jft'] =   $result['total_jft'][10] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5006000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5006000]['total_pelaksana'] =  $result['total_pelaksana'][10] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5007000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5007000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5007000]['total_struktural'] =   $result['total_struktural'][11] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5007000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5007000]['total_jft'] =   $result['total_jft'][11] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5007000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5007000]['total_pelaksana'] =  $result['total_pelaksana'][11] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5008000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5008000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5008000]['total_struktural'] =   $result['total_struktural'][12] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5008000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5008000]['total_jft'] =   $result['total_jft'][12] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5008000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5008000]['total_pelaksana'] =  $result['total_pelaksana'][12] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5009000"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5009000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5009000]['total_struktural'] =   $result['total_struktural'][13] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5009000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5009000]['total_jft'] =   $result['total_jft'][13] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5009000]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5009000]['total_pelaksana'] =  $result['total_pelaksana'][13] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5010001"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5010001]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5010001]['total_struktural'] =   $result['total_struktural'][14] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5010001]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5010001]['total_jft'] =   $result['total_jft'][14] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5010001]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5010001]['total_pelaksana'] =  $result['total_pelaksana'][14] += $peg['total'];
            }
            } else if($peg['id_unitkerjamaster'] == "5011001"){
            if($peg['jenis_jabatan'] == "Struktural"){
            $result['skpd'][5011001]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5011001]['total_struktural'] =   $result['total_struktural'][15] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
            $result['skpd'][5011001]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5011001]['total_jft'] =   $result['total_jft'][15] += $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
            $result['skpd'][5011001]['jenis_jabatan'] =  $peg['jenis_jabatan'];
            $result['skpd'][5011001]['total_pelaksana'] =  $result['total_pelaksana'][15] += $peg['total'];
            }
            }
             else {
            if($peg['jenis_jabatan'] == "Struktural"){
                $result['skpd'][$peg['skpd']]['nama'] = $peg['nm_unitkerja'];
                $result['skpd'][$peg['skpd']]['jenis_jabatan'] = $peg['jenis_jabatan'];
                $result['skpd'][$peg['skpd']]['total_struktural'] = $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFT"){
                $result['skpd'][$peg['skpd']]['nama'] = $peg['nm_unitkerja'];
                $result['skpd'][$peg['skpd']]['jenis_jabatan'] = $peg['jenis_jabatan'];
                $result['skpd'][$peg['skpd']]['total_jft'] = $peg['total'];
            }
            if($peg['jenis_jabatan'] == "JFU"){
                $result['skpd'][$peg['skpd']]['nama'] = $peg['nm_unitkerja'];
                $result['skpd'][$peg['skpd']]['jenis_jabatan'] = $peg['jenis_jabatan'];
                $result['skpd'][$peg['skpd']]['total_pelaksana'] = $peg['total'];
            }
            }
            }
            return $result;
        }

        public function cekLayananSelesai(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['layanan'] = null;
        
        $id_user = $this->general_library->getId();
       
        $this->db->trans_begin();
            $getLayananPangkat = $this->db->select('*')
            ->from('t_layanan a')
            ->join('m_layanan b', 'a.id_m_layanan = b.id')
            ->where('a.id_m_user', $id_user)
            ->where('a.reference_id_dok is not null')
            ->where_in('a.id_m_layanan', [6,7,8,9,29])
            ->where('a.flag_active', 1)
            ->order_by('a.id', 'desc')
            ->limit(1)
            ->get()->row_array();
         
            if($getLayananPangkat) {
              $res['code'] = 1;
              $res['message'] = 'ok';
              $res['layanan'] = $getLayananPangkat['nama_layanan'];
            }
    
        if($this->db->trans_status() == FALSE){
            $this->db->trans_rollback();
            $res['code'] = 0;
            $res['message'] = 'Terjadi Kesalahan';
            $res['data'] = null;
        } else {
            $this->db->trans_commit();
        }
    
        return $res;
    }

          public function getListUploadBangkomSkpd(){

        

            $bulan = $this->input->post('bulan');
            $tahun = $this->input->post('tahun');
            $filter = $this->input->post('status');
            
            if($filter != 1){
                                $this->db->select('a.nipbaru_ws,a.statuspeg,a.nama, a.gelar1, a.gelar2, b.nm_unitkerja, c.id, c.status, sum(c.jam) as total_jp')
                                ->from('db_pegawai.pegawai a')
                                ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                                ->join('db_pegawai.pegdiklat c', '(a.id_peg = c.id_pegawai AND MONTH(c.tglsttpp) = "'.$bulan.'" and YEAR(c.tglsttpp) = "'.$tahun.'" and c.status = 2 and c.flag_active = 1)', 'left')
                                // ->where('a.skpd', $id_unitkerja)
                                ->where('id_m_status_pegawai', 1)
                                ->where_not_in('b.id_unitkerja', [5, 9050030])
                                ->order_by('b.nm_unitkerja')
                                ->group_by('a.id_peg');

                                if($this->input->post('unitkerja') != 0){
                                if($this->input->post('unitkerja') == 991){
                                    $this->db->where('b.id_unitkerjamaster', '8010000');
                                } else if($this->input->post('unitkerja') == 992){
                                    $this->db->where('b.id_unitkerjamaster', '8020000');
                                } else if($this->input->post('unitkerja') == 990){
                                    $this->db->where('b.id_unitkerjamaster', '8000000');
                                } else if($this->input->post('unitkerja') == 993){
                                    $this->db->where_in('b.id_unitkerjamaster', ['6000000','7005000']);
                                } else if($this->input->post('unitkerja') == 994){
                                    $this->db->where_not_in('b.id_unitkerjamaster', ['6000000','7005000','8010000','8020000','8000000']);
                                }  else if($this->input->post('unitkerja') == '5001001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5001000']);
                                } else if($this->input->post('unitkerja') == '5002001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5002000']);
                                } else if($this->input->post('unitkerja') == '5003001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5003000']);
                                } else if($this->input->post('unitkerja') == '5004001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5004000']);
                                } else if($this->input->post('unitkerja') == '5005001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5005000']);
                                } else if($this->input->post('unitkerja') == '5006001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5006000']);
                                } else if($this->input->post('unitkerja') == '5007001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5007000']);
                                }else if($this->input->post('unitkerja') == '5008001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5008000']);
                                } else if($this->input->post('unitkerja') == '5009001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5009000']);
                                } else if($this->input->post('unitkerja') == '5010001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5010001']);
                                } else if($this->input->post('unitkerja') == '5011001'){
                                    $this->db->where_in('b.id_unitkerjamaster', ['5011001']);
                                }  else {
                                $this->db->where('a.skpd', $this->input->post('unitkerja'));
                                }
                                }
                                $result = $this->db->get()->result_array();
            } else {
            $month = $bulan;
            $formattedMonth = str_pad($month, 2, "0", STR_PAD_LEFT);
            $list_pegawai = null;
             if($this->input->post('unitkerja') != 0){
             $this->db->select('*')
                                ->from('db_pegawai.pegawai a')
                                ->join('db_pegawai.unitkerja c', 'a.skpd = c.id_unitkerja')
                                ->where('a.id_m_status_pegawai', 1);
                            if($this->input->post('unitkerja') != 0){
                                if($this->input->post('unitkerja') == 991){
                                    $this->db->where('c.id_unitkerjamaster', '8010000');
                                } else if($this->input->post('unitkerja') == 992){
                                    $this->db->where('c.id_unitkerjamaster', '8020000');
                                } else if($this->input->post('unitkerja') == 990){
                                    $this->db->where('c.id_unitkerjamaster', '8000000');
                                } else if($this->input->post('unitkerja') == 993){
                                    $this->db->where_in('c.id_unitkerjamaster', ['6000000','7005000']);
                                } else if($this->input->post('unitkerja') == 994){
                                    $this->db->where_not_in('c.id_unitkerjamaster', ['6000000','7005000','8010000','8020000','8000000']);
                                }  else if($this->input->post('unitkerja') == '5001001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5001000']);
                                } else if($this->input->post('unitkerja') == '5002001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5002000']);
                                } else if($this->input->post('unitkerja') == '5003001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5003000']);
                                } else if($this->input->post('unitkerja') == '5004001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5004000']);
                                } else if($this->input->post('unitkerja') == '5005001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5005000']);
                                } else if($this->input->post('unitkerja') == '5006001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5006000']);
                                } else if($this->input->post('unitkerja') == '5007001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5007000']);
                                }else if($this->input->post('unitkerja') == '5008001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5008000']);
                                } else if($this->input->post('unitkerja') == '5009001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5009000']);
                                } else if($this->input->post('unitkerja') == '5010001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5010001']);
                                } else if($this->input->post('unitkerja') == '5011001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5011001']);
                                }  else {
                                $this->db->where('a.skpd', $this->input->post('unitkerja'));
                                }
                                }

            $list_pegawai = $this->db->get()->result_array();
             }
            //  dd($list_pegawai);
            if($list_pegawai) {
            foreach($list_pegawai as $peg){
               
              $this->db->select('a.*, b.gelar1, b.nama, b.gelar2, b.statuspeg,c.nm_unitkerja, a.jumlah_jp as total_jp')
                                ->from('t_cek_bangkom a')
                                ->join('db_pegawai.pegawai b', 'a.nip = b.nipbaru_ws')
                                ->join('db_pegawai.unitkerja c', 'b.skpd = c.id_unitkerja')
                                ->where('a.flag_active', 1)
                                ->where('b.id_m_status_pegawai', 1)
                                ->where('a.nip', $peg['nipbaru_ws'])
                                ->where('bulan =', $formattedMonth)
                                ->where('tahun =', $tahun)
                                ->group_by('b.nipbaru_ws');
                 $cekJikaAdaData = $this->db->get()->result_array();  
                //  if(!$cekJikaAdaData){
                //          $this->db->insert('t_cek_bangkom', [
                //         'bulan' => $formattedMonth,
                //         'tahun' => $tahun,
                //         'nip' => $peg['nipbaru_ws'],
                //         'bulan_tahun' => $tahun."-".$formattedMonth."-01"
                //     ]);
                //  }             
            }
            }

            $this->db->select('a.*, b.gelar1, b.nama, b.gelar2, b.statuspeg,c.nm_unitkerja, a.jumlah_jp as total_jp')
                                ->from('t_cek_bangkom a')
                                ->join('db_pegawai.pegawai b', 'a.nip = b.nipbaru_ws')
                                ->join('db_pegawai.unitkerja c', 'b.skpd = c.id_unitkerja')
                                ->where('a.flag_ditebus', 0)
                                ->where('a.flag_terpenuhi', 0)
                                // ->where('a.flag_exception', 0)
                                ->where('a.flag_active', 1)
                                ->where('b.id_m_status_pegawai', 1)
                                ->order_by('a.bulan', 'desc')
                                ->group_by('b.nipbaru_ws');
                                
                                if($this->input->post('unitkerja') == 0){
                                    $this->db->where('bulan =', $formattedMonth);
                                    $this->db->where('tahun =', $tahun);
                                } else {
                                    $this->db->where('bulan_tahun <=', $tahun."-".$formattedMonth."-01");
                                     $this->db->where('tahun', $tahun);
                                }
                                // ->where('b.skpd', $this->input->post('unitkerja'));

                                if($this->input->post('unitkerja') != 0){
                                if($this->input->post('unitkerja') == 991){
                                    $this->db->where('c.id_unitkerjamaster', '8010000');
                                } else if($this->input->post('unitkerja') == 992){
                                    $this->db->where('c.id_unitkerjamaster', '8020000');
                                } else if($this->input->post('unitkerja') == 990){
                                    $this->db->where('c.id_unitkerjamaster', '8000000');
                                } else if($this->input->post('unitkerja') == 993){
                                    $this->db->where_in('c.id_unitkerjamaster', ['6000000','7005000']);
                                } else if($this->input->post('unitkerja') == 994){
                                    $this->db->where_not_in('c.id_unitkerjamaster', ['6000000','7005000','8010000','8020000','8000000']);
                                }  else if($this->input->post('unitkerja') == '5001001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5001000']);
                                } else if($this->input->post('unitkerja') == '5002001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5002000']);
                                } else if($this->input->post('unitkerja') == '5003001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5003000']);
                                } else if($this->input->post('unitkerja') == '5004001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5004000']);
                                } else if($this->input->post('unitkerja') == '5005001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5005000']);
                                } else if($this->input->post('unitkerja') == '5006001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5006000']);
                                } else if($this->input->post('unitkerja') == '5007001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5007000']);
                                }else if($this->input->post('unitkerja') == '5008001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5008000']);
                                } else if($this->input->post('unitkerja') == '5009001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5009000']);
                                } else if($this->input->post('unitkerja') == '5010001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5010001']);
                                } else if($this->input->post('unitkerja') == '5011001'){
                                    $this->db->where_in('c.id_unitkerjamaster', ['5011001']);
                                }  else {
                                $this->db->where('b.skpd', $this->input->post('unitkerja'));
                                }
                                }
                              
                                 $result = $this->db->get()->result_array();

                                 
                                 if($result) {
                                    foreach($result as $res){
                                    $this->db->select('a.nip,a.id,a.bulan,a.jumlah_jp,a.flag_exception,a.flag_terpenuhi,a.flag_ditebus')
                                                    ->from('t_cek_bangkom a')
                                                    ->join('db_pegawai.pegawai b', 'a.nip = b.nipbaru_ws')
                                                    ->where('a.flag_active', 1)
                                                    ->where('tahun', $tahun)
                                                    // ->where('bulan_tahun <=', $tahun."-".$formattedMonth."-01")
                                                    ->where('a.nip', $res['nip'])
                                                    ->where('b.id_m_status_pegawai', 1)
                                                    ->order_by('a.bulan', 'desc');

                                    $dataBangkom = $this->db->get()->result_array();
                                    $res += ["riwayat" => $dataBangkom];
                                    $data[] = $res;
                                }
                                }
                                if(isset($data)){
                                $result = $data;
                                }
            }
            return $result;
        }

    public function getAllPegawaiGuru(){
            return $this->db->select('a.*, c.id as id_m_user')
                    ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('m_user c', 'a.nipbaru_ws = c.username')
                    ->where('a.id_m_status_pegawai', 1)
                    ->where('c.flag_active', 1)
                    ->order_by('a.nama')
                    ->where_in('b.id_unitkerjamaster', ['8010000','8020000','8000000'])
                    ->get()->result_array();
        }


    function getListGuru($searchTerm=""){
            $this->db->select('*');
            $this->db->where("a.nama like '%".$searchTerm."%' ");
            $this->db->where('b.flag_active', 1);
            $this->db->where('a.id_m_status_pegawai', 1);
            $this->db->where_in('b.id_unitkerjamaster', ['8010000','8020000','8000000']);
            $this->db->join('m_user b', 'b.username = a.nipbaru_ws');
            $this->db->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja');
            $fetched_records = $this->db->get('db_pegawai.pegawai as a');
            $jabatan = $fetched_records->result_array();
            $data = array();
            foreach($jabatan as $jabatan){
                $data[] = array("id"=>$jabatan['id'], "text"=>$jabatan['nama']);
            }
            return $data;
        }



    public function submitPltKepsek()
	{

        $this->db->trans_begin();

               

        $target_dir						= './arsippltkepsek/';
        
        $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
        $filename = str_replace(' ', '', $random_number.$_FILES['file']['name']);
		
		$config['upload_path']          = $target_dir;
		$config['allowed_types']        = 'pdf';
		$config['encrypt_name']			= FALSE;
		$config['overwrite']			= TRUE;
		$config['detect_mime']			= TRUE;
        $config['file_name']            = "$filename";
		$this->load->library('upload', $config);
		// coba upload file		
		if (!$this->upload->do_upload('file')) {
			$data['error']    = strip_tags($this->upload->display_errors());
			$data['token']    = $this->security->get_csrf_hash();
            $res = array('msg' => 'Data gagal disimpan', 'success' => false, 'error' =>$data['error']);
            return $res;
		} else {
			$dataFile 			= $this->upload->data();
            $random_number = intval( "0" . rand(1,9) . rand(0,9) . rand(0,9) . rand(0,9) . rand(0,9) );
            $file_tmp = $_FILES['file']['tmp_name'];
            $data_file = file_get_contents($file_tmp);
            $base64 = 'data:file/pdf;base64,' . base64_encode($data_file);
            $path = substr($target_dir,2);

            $sekolah = explode("|", $this->input->post('id_unitkerja'));
            $id_sekolah = $sekolah[0];
            $nama_sekolah = $sekolah[1];

         
            $dataInsert['id_m_user']     = $this->input->post('id_m_user');
            $dataInsert['id_sekolah']      = $id_sekolah;
            $dataInsert['nm_sekolah']      = $nama_sekolah;
            $dataInsert['tanggal_mulai']      = $this->input->post('tanggal_mulai');
            $dataInsert['tanggal_akhir']      = $this->input->post('tanggal_akhir');
            $dataInsert['file_sk']         = $filename;
            $dataInsert['created_by']      = $this->general_library->getId();
            $dataInsert['updated_by']      = $this->general_library->getId();
  
            $result = $this->db->insert('t_plt_kepsek', $dataInsert);
            $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
		}
    if($this->db->trans_status() == FALSE){
        $this->db->trans_rollback();
        $rs['code'] = 1;
        $rs['message'] = 'Terjadi Kesalahan';
    } else {
        $this->db->trans_commit();
    }

    return $res;
        
	}

       public function getPltKepsek()
    {
        $this->db->select('c.*, a.*, d.nm_unitkerja as sekolah_def,  a.id as id_plt')
        ->from('db_efort.t_plt_kepsek as a')
        ->join('db_efort.m_user b', 'a.id_m_user  = b.id')
        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
        ->join('db_pegawai.unitkerja d', 'c.skpd = d.id_unitkerja')
        // ->join('db_pegawai.unitkerja e', 'a.id_sekolah = e.id_unitkerja')
        ->where('a.flag_active', 1)
        ->order_by('a.id', 'desc');
        return $this->db->get()->result_array(); 
    }

        public function getDataPltKepsek($id_user){
            // dd(date('Y-m-d'));
        $this->db->select('a.nm_sekolah, a.tanggal_mulai, a.tanggal_akhir')
        ->from('db_efort.t_plt_kepsek as a')
        ->join('db_efort.m_user b', 'a.id_m_user  = b.id')
        ->join('db_pegawai.pegawai c', 'b.username = c.nipbaru_ws')
        ->join('db_pegawai.unitkerja d', 'c.skpd = d.id_unitkerja')
        ->where('a.id_m_user', $id_user)
        ->where('a.flag_active', 1)
        ->where('a.tanggal_mulai <=', date('Y-m-d'))
        ->where('a.tanggal_akhir >=', date('Y-m-d'))
        ->order_by('a.id', 'desc');
        return $this->db->get()->row_array(); 
    }

        public function getSertifikatLatsar()
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('jenjang_diklat', 10)
         ->where('status !=', 3)
        ->from('db_pegawai.pegdiklat');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getSertifikatLatsarAdmin($id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->where('jenjang_diklat', 10)
        ->where('status !=', 3)
        ->from('db_pegawai.pegdiklat');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getBangkomPegawai($nip,$tahun,$bulan)
    {
       $formattedMonth = str_pad($bulan, 2, "0", STR_PAD_LEFT);

       
       $this->db->select('a.bulan,a.jumlah_jp,b.nipbaru_ws')
         ->from('t_cek_bangkom a')
         ->join('db_pegawai.pegawai b', 'a.nip = b.nipbaru_ws')
         ->where('a.flag_active', 1)
         ->where('tahun', $tahun)
         ->where('bulan', $bulan)
         ->where('a.nip', $nip)
         ->where('b.id_m_status_pegawai', 1)
         ->where('a.flag_active', 1)
         ->where('b.id_m_status_pegawai', 1);
         $cekBulanPilih = $this->db->get()->result_array();

       if(!$cekBulanPilih){
           $this->db->insert('t_cek_bangkom', [
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'nip' => $nip,
                        'bulan_tahun' => $tahun."-".$formattedMonth."-01"
                    ]);
       }


       $this->db->select('a.bulan,a.jumlah_jp')
         ->from('t_cek_bangkom a')
         ->join('db_pegawai.pegawai b', 'a.nip = b.nipbaru_ws')
         ->where('a.flag_active', 1)
         ->where('tahun', $tahun)
         ->where('bulan_tahun <=', $tahun."-".$formattedMonth."-01")
         ->where('a.nip', $nip)
         ->where('b.id_m_status_pegawai', 1)
         ->where('a.flag_ditebus', 0)
         ->where('a.flag_terpenuhi', 0)
         ->where('a.flag_exception', 0)
         ->where('a.flag_active', 1)
         ->where('a.bulan >', '1')
         ->where('b.id_m_status_pegawai', 1);
         $dataBangkom = $this->db->get()->result_array();

       

        return $dataBangkom;  
    }

      public function getDokumenSatyalancana($id)
    {
        $this->db->select('*')
        ->where('id_pegawai', $this->general_library->getIdPegSimpeg())
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->where('id_m_satyalencana', $id)
        ->order_by('id', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegpenghargaan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function getDokumenSatyalancanaAdmin($id,$id_peg)
    {
        $this->db->select('*')
        ->where('id_pegawai', $id_peg)
        ->where('flag_active', 1)
        ->where('status !=', 3)
        ->where('id_m_satyalencana', $id)
        ->order_by('id', 'desc')
        ->limit(1)
        ->from('db_pegawai.pegpenghargaan');
        $query = $this->db->get()->row_array();
        return $query;  
    }

    public function insertUsulLayananSatyalancana($id_m_layanan){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        $this->db->trans_begin();
   
            $cek =  $this->db->select('*')
                ->from('t_layanan a')
                ->where('a.id_m_user', $this->general_library->getId())
                ->where('a.flag_active', 1)
                ->where('a.id_m_layanan', $id_m_layanan)
                ->where('a.status', 0)
                ->get()->result_array();
        // dd($cek);
            if($cek){
                $res = array('msg' => 'Masih ada usul layanan yang belum disetujui', 'success' => false);
            } else {
                $dataUsul['id_m_user']      = $this->general_library->getId();
                $dataUsul['created_by']      = $this->general_library->getId();
                $dataUsul['id_m_layanan']      = $id_m_layanan;
                $this->db->insert('db_efort.t_layanan', $dataUsul);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }
   
        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
        }
        return $res;

       
    }

    public function insertUsulLayananPangkatOtomatis(){
        $res['code'] = 0;
        $res['message'] = 'ok';
        $res['data'] = null;
        $this->db->trans_begin();
        $datapost = $this->input->post();
            $cek =  $this->db->select('*')
                ->from('t_layanan a')
                ->where('a.id_m_user', $datapost['id_user'])
                ->where('a.flag_active', 1)
                ->where('a.id_m_layanan',41)
                ->where('a.status', 7)
                ->get()->result_array();
        // dd($cek);
            if($cek){
                $res = array('msg' => 'Sudah masuk daftar Layanan Pangkat Otomatis', 'success' => false);
            } else {
                $dataUsul['id_m_user']      = $this->general_library->getId();
                $dataUsul['created_by']      = $this->general_library->getId();
                $dataUsul['id_m_layanan']      = 41;
                $dataUsul['id_m_user']      = $datapost['id_user'];
                $dataUsul['status']      = 7;

                $this->db->insert('db_efort.t_layanan', $dataUsul);
                $res = array('msg' => 'Data berhasil disimpan', 'success' => true);
            }
   
        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
        }
        return $res;

       
    }

    public function laporanDetailListPegawai($param){

        $this->db->select('a.statuspeg,a.gelar1,a.gelar2,a.nama,a.nipbaru_ws,a.jk,c.eselon,d.id_unitkerjamaster,c.jenis_jabatan,
        c.nama_jabatan,a.pangkat, b.nm_unitkerja')
            ->from('db_pegawai.pegawai a')
                    ->join('db_pegawai.unitkerja b', 'a.skpd = b.id_unitkerja')
                    ->join('db_pegawai.jabatan c', 'a.jabatan = c.id_jabatanpeg', 'left')
                    ->join('db_pegawai.unitkerjamaster d', 'b.id_unitkerjamaster = d.id_unitkerjamaster')
                    ->where('c.jenis_jabatan', 'JFT')
                    ->where('a.id_m_status_pegawai', 1)
                    ->where_not_in('c.id_unitkerja', [5, 9050030]);

        if($param == 'Utama'){
            $this->db->where('RIGHT(c.nama_jabatan, 5) =', 'Utama');
        } 

        if($param == 'Madya'){
            $this->db->where('RIGHT(c.nama_jabatan, 5) =', 'Madya');
        } 

          if($param == 'Muda'){
            $this->db->where('RIGHT(c.nama_jabatan, 4) =', 'Muda');
        } 

          if($param == 'Pertama'){
            $this->db->where('RIGHT(c.nama_jabatan, 7) =', 'Pertama');
        } 

          if($param == 'Penyelia'){
            $this->db->where('RIGHT(c.nama_jabatan, 8) =', 'Penyelia');
        } 

          if($param == 'Mahir'){
            $this->db->where('RIGHT(c.nama_jabatan, 5) =', 'Mahir');
        } 

          if($param == 'Terampil'){
            $this->db->where('RIGHT(c.nama_jabatan, 8) =', 'Terampil');
        } 

          if($param == 'Pemula'){
            $this->db->where('RIGHT(c.nama_jabatan, 6) =', 'Pemula');
        } 
         if($param == 'Lainnya'){
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 5)', ['Utama']);
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 5)', ['Madya']);
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 4)', ['Muda']);
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 7)', ['Pertama']);
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 8)', ['Penyelia']);
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 5)', ['Mahir']);
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 8)', ['Terampil']);
            $this->db->where_not_in('RIGHT(c.nama_jabatan, 6)', ['Pemula']);
        } 

        $pegawai1 = $this->db->get()->result_array();
         
        return $pegawai1;
    }

    public function getKegiatanDispensasi(){
                return $this->db->select('a.*')
                                ->from('t_kegiatan_dispensasi a')  
                                ->where('a.flag_active', 1)
                                ->get()->result_array();
            }


    public function loadListKegiatanDispensasi(){
                return $this->db->select('*')
                                ->from('t_kegiatan_dispensasi a')  
                                ->where('a.flag_active', 1)
                                ->get()->result_array();
        }


    public function checkDetailKegiatanDispensasi(){
        $result['code'] = 0;
        $result['message'] = '';
        $result['data'] = '';

        $param = $this->input->post();
    
       $this->db->select('a.tanggal_mulai_kegiatan, a.tanggal_selesai_kegiatan')
    ->from('t_kegiatan_dispensasi a')
    ->where('a.flag_active', 1)
    ->where('a.id', $param['id_kegiatan']);
    return $this->db->get()->row_array(); 
   

    }

    public function syncDataUtamaSiasn($nip){
        $result['code'] = 0;
        $result['message'] = '';
        $result['data'] = '';

        $res = $this->siasnlib->getDataUtamaPnsByNip($nip);
        if($res['code'] == 0){
            $data = json_decode($res['data'], true);
            if($data['code'] == 1){
                $this->db->where('nipbaru_ws', $nip)
                        ->update('db_pegawai.pegawai', [
                            'id_pns_siasn' => $data['data']['id']
                        ]);
            } else {
                $result['code'] = 1;
                $result['message'] = json_encode($data);
            }
        } else {
            $result['code'] = 1;
            $result['message'] = "Terjadi Kesalahan";
        }

        return $result;
    }

//     public function getDetailKegiatanDispensasi($id_kegiatan)
// {
//     $this->db->select('*')
//     ->from('t_kegiatan_dispensasi a')
//     ->join('m_kecamatan b', 'a.kecamatan_kegiatan = b.id')
//     ->join('m_kabupaten_kota c', 'a.kota_kab_kegiatan = c.id')
//     ->join('m_provinsi d', 'a.provinsi_kegiatan = d.id')

//     ->where('a.flag_active', 1)
//     ->where('a.id', $id_kegiatan);
//     return $this->db->get()->row_array(); 
// }

public function updateEmail()
    {
        $this->db->select('*')
            ->from('email a');
        $pegawai = $this->db->get()->result_array();
       
       
        foreach ($pegawai as $peg) {  
         $this->db->where('nipbaru_ws', $peg['nip'])
         ->update('db_pegawai.pegawai', 
         ['email' => $peg['email']]);
         }
    }






    
    

}
