<?php if($result){ ?>
  <div class="row">
    <div class="card-body table-responsive">
        
      <table class="table table-hover datatable" style="width:100%;">
        <thead>
          <th class="text-left">No</th>
          <th class="text-left">Tanggal Pengajuan</th>
          <th class="text-left">Status</th>
          <th class="text-left">Keterangan</th>
          <?php if($m_layanan == 25 || $m_layanan == 26 || $m_layanan == 28) { ?>
          <th class="text-left">Surat Permohonan</th>
          <?php } else if($m_layanan == 40) { ?>
           <th class="text-left">Surat Rekomendasi</th>
            <th class="text-left">SKP</th>
           <?php } else { ?>
          <th class="text-left" style="width:25%;">Surat Pengantar</th>
          <?php } ?>
          <?php if($m_layanan == 12 || $m_layanan == 13 || $m_layanan == 23 || $m_layanan == 25 || $m_layanan == 26 || $m_layanan == 28) { ?>
          <th class="text-left" style="width:25%;">Surat Pernyataan tidak sedang Hukuman Disiplin</th>
          <?php } ?>
          <?php if($m_layanan == 23) { ?>
          <th class="text-left" style="width:25%;">Surat Pernyataan tidak sedang menjalani proses pidana</th>
          <?php } ?>
          <?php if($m_layanan == 10) { ?>
          <th class="text-left">SK Perbaikan Data</th>
          <?php } ?>
          <?php if($m_layanan == 21) { ?>
          <th class="text-left">SK Peningkatan Pendidikan / Penambahan Gelar</th>
          <?php } ?>
           <?php if($m_layanan == 25 || $m_layanan == 26) { ?>
          <th class="text-left">Surat Pernyataan tidak sedang Cuti Luar Tanggungan Negara</th>
          <?php } ?>
            <?php if($m_layanan == 34) { ?>
          <th class="text-left">Formulir Cuti</th>
          <?php } ?>
           <?php if($m_layanan == 39) { ?>
          <th class="text-left">Surat Kegiatan</th>
          <th class="text-left">Surat Dispensasi</th>
          <?php } ?>
           <?php if($m_layanan == 28) { ?>
          <th class="text-left">Surat Rekomendasi dari Perangkat Daerah Asal</th>
          <th class="text-left">Surat Rekomendasi dari Perangkat Daerah Tujuan</th>
          <th class="text-left">Rekomendasi Dari Dinas Kesehatan/Dinas Pendidikan dan Kebudayaan</th>

          <?php } ?>
          <th style="width:40%;"></th>
        </thead>
        <tbody>
          <?php $no = 1; foreach($result as $rs){ ?>
            <tr>
              <td class="text-left"><?=$no++;?> </td>
              <td class="text-left"><?= formatDateNamaBulan($rs['tanggal_usul'])?></td>
              <td class="text-left">
                 <?php if($m_layanan == 10 || $m_layanan == 24) { ?>
             <span class="badge badge-<?php if($rs['status'] == '1' || $rs['status'] == '4') echo "success"; else if($rs['status'] == '2' || $rs['status'] == '5' || $rs['status'] == '7') echo "danger"; else echo "primary";?>"><?php if($rs['status'] == '1') echo "Diterima"; else if($rs['status'] == '2') echo "Ditolak"; else if($rs['status'] == '3') echo "Selesai"; else echo "Menunggu Verifikasi BKPSDM" ?>
             <?php } else if($m_layanan == 6 || $m_layanan == 7 || $m_layanan == 8 || $m_layanan == 9) { ?>
             <span class="badge badge-<?php if($rs['status'] == '0' || $rs['status'] == '1' || $rs['status'] == '3' || $rs['status'] == '4' || $rs['status'] == '7' || $rs['status'] == '8' || $rs['status'] == '10') echo "success"; else  echo "danger"; ?>"><?=$rs['status_verif'];?>
            <?php } else if($m_layanan == 12 || $m_layanan == 13 || $m_layanan == 14 || $m_layanan == 15 ||  $m_layanan == 16 ||  $m_layanan == 30) { ?>
             <span class="badge badge-<?php if($rs['status'] == '5' || $rs['status'] == '7') echo "danger"; else  echo "success"; ?>"><?=$rs['status_verif'];?>
            <?php } else if($m_layanan == 21 || $m_layanan == 39) { ?>
            <span class="badge badge-<?php if($rs['status'] == '0' || $rs['status'] == '1' || $rs['status'] == '3' || $rs['status'] == '4' || $rs['status'] == '7' || $rs['status'] == '8') echo "success"; else  echo "danger"; ?>"><?php if($rs['status'] == '1') echo "Diterima"; else if($rs['status'] == '2') echo "Tolak Siladen";  else if($rs['status'] == '6')  echo "Tolak BKN"; else if($rs['status'] == '7') echo "ACC BKN"; else if($rs['status'] == '3') echo "Selesai";  else echo "Menunggu Verifikasi BKPSDM" ?>
            <?php } else { ?>
            <span class="badge badge-<?php if($rs['status'] == '1' || $rs['status'] == '4') echo "success"; else if($rs['status'] == '2' || $rs['status'] == '5' || $rs['status'] == '7') echo "danger"; else echo "primary";?>"><?php if($rs['status'] == '1') echo "Diterima"; else if($rs['status'] == '2') echo "Ditolak"; else if($rs['status'] == '3') echo "Usul BKAD"; else if($rs['status'] == '4')  echo "Diterima BKAD"; else if($rs['status'] == '5') echo "BTL / Berkas Tidak Lengkap"; else if($rs['status'] == '7') echo "TMS / Tidak Memenuhi Syarat"; else echo "Menunggu Verifikasi BKPSDM" ?>

          <?php } ?>

             </td>
             <?php if($m_layanan == 6 || $m_layanan == 7 || $m_layanan == 8 || $m_layanan == 9) { ?>
                  <td class="text-left">
                    <?php if($rs['status_id'] == 0 || $rs['status_id'] == 1 || $rs['status_id'] == 2 || $rs['status_id'] == 3 || $rs['status_id'] == 7 || $rs['status_id'] == 8  || $rs['status_id'] == 6) echo $rs['keterangan']; else echo $rs['keterangan_bkad']; ?>
                  </td>
              <?php } else { ?>
                  <td class="text-left"><?=$rs['keterangan']?></td>
              <?php } ?>
            <td class="text-left">
            <?php if($rs['file_pengantar']) { ?>
            <button href="#modal_view_file" onclick="openFilePengantar('<?=$rs['file_pengantar']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
            <i class="fa fa-file-pdf"></i></button>
             <button
                data-id_m_layanan = <?=$rs['id_m_layanan'];?>
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahSp">
                <i class="fa fa-edit"></i> Ubah   
                </button>
            <?php } ?>
            </td>
          <?php if($m_layanan == 12 || $m_layanan == 13 || $m_layanan == 23 || $m_layanan == 25 || $m_layanan == 26 || $m_layanan == 28 || $m_layanan == 39) { ?>
          <td class="text-left">
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['surat_pernyataan_tidak_hd']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
            <button
                data-id_m_layanan = <?=$rs['id_m_layanan'];?>
                data-id="<?=$rs['id_t_layanan'];?>"
                data-surat_pernyataan_tidak_hd="<?=$rs['surat_pernyataan_tidak_hd'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahspth">
                <i class="fa fa-edit"></i> Ubah   
                </button>
          </td>
          <?php } ?>
            <?php if($m_layanan == 23) { ?>
          <td class="text-left">
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['surat_pernyataan_tidak_pidana']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          
                 <button
                data-id_m_layanan = <?=$rs['id_m_layanan'];?>
                data-id="<?=$rs['id_t_layanan'];?>"
                data-surat_pernyataan_tidak_pidana="<?=$rs['surat_pernyataan_tidak_pidana'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahsptp">
                <i class="fa fa-edit"></i> Ubah   
                </button>

          </td>
          <?php } ?>
            <?php if($m_layanan == 39) { ?>
             <?php if($rs['status'] == 3) { ?>
          <td class="text-left">
          <button href="#modal_view_file" onclick="openSuratDispensasi('<?=$rs['surat_pernyataan_tidak_pidana']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          </td>
            <?php } ?>
          <?php } ?>

              <?php if($m_layanan == 40) { ?>
          <td class="text-left">
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['surat_pernyataan_tidak_hd']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          </td>
          <?php } ?>


          <?php if($m_layanan == 28) { ?>
          <td class="text-left">
          <?php if($rs['surat_rekom_asal'] != null) { ?>
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['surat_rekom_asal']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          <?php } ?>
          </td>

          <td class="text-left">
            <?php if($rs['surat_rekom_tujuan'] != null) { ?>
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['surat_rekom_tujuan']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          <?php } ?>
          </td>

          <td class="text-left">
            <?php if($rs['rekomendasi'] != null) { ?>
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['rekomendasi']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          <?php } ?>
          </td>

        
          <?php } ?>

            <?php if($m_layanan == 10 || $m_layanan == 21) { ?>
          <td class="text-left">
          <?php if($rs['dokumen_layanan'] != null) { ?>
          <button href="#modal_view_file" onclick="openFileSK('<?=$rs['dokumen_layanan']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          <?php } ?>
          </td>
          <?php } ?>
           <?php if($m_layanan == 25 || $m_layanan == 26) { ?>
          <td class="text-left">
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['surat_pernyataan_tidak_cltn']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          </td>
          <?php } ?>
            <?php if($m_layanan == 34) { ?>
          <td class="text-left">
          <button href="#modal_view_file" onclick="openSuratKeterangan('<?=$rs['surat_pernyataan_tidak_hd']?>')" data-toggle="modal" class="btn btn-sm btn-navy-outline">
          <i class="fa fa-file-pdf"></i></button>
          </td>
          <?php } ?>
              <td>
              <?php if($rs['status'] == 0) { ?>
              <button title="Hapus" onclick="deleteData('<?=$rs['id_t_layanan']?>')" class="btn btn-sm btn-danger"> <i class="fa fa-trash"></i></button> 
              <?php } ?>
              <?php if($rs['id_m_layanan'] == 12 || $rs['id_m_layanan'] == 13 || $rs['id_m_layanan'] == 14 || $rs['id_m_layanan'] == 15 || $rs['id_m_layanan'] == 16 || $rs['id_m_layanan'] == 30 || $rs['id_m_layanan'] == 31) { ?>
               
                <?php if($rs['status'] == 5 || $rs['status'] == 7) { ?>
                <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                <div class="btn-group mr-2" role="group" aria-label="First group">
                <!-- <button
                data-id_m_layanan = <?=$rs['id_m_layanan'];?>
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahSp">
                <i class="fa fa-edit"></i> Ubah Surat Pengantar  
                </button> -->
                </div>
                <div class="btn-group mr-2" role="group" aria-label="Second group">
                <button onclick="ajukanKembali('<?=$rs['id_t_layanan']?>')" class="btn btn-sm btn-primary">Ajukan Kembali <i class="fa fa-arrow-right"></i></button> 

                </div>
                
              </div>
              
                 <?php if($m_layanan == 12 || $m_layanan == 13 || $m_layanan == 23) { ?>
                <!-- <button
                    data-id_m_layanan = <?=$rs['id_m_layanan'];?>
                data-id="<?=$rs['id_t_layanan'];?>"
                data-surat_pernyataan_tidak_hd="<?=$rs['surat_pernyataan_tidak_hd'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2 mt-2" data-toggle="modal" data-target="#modalUbahSuket">
                <i class="fa fa-edit"></i> Ubah Surat Pernyataan 
                </button> -->
                 <?php } ?>
              <?php } ?>
              <?php } else if($rs['id_m_layanan'] == 6 || $rs['id_m_layanan'] == 7 || $rs['id_m_layanan'] == 8 || $rs['id_m_layanan'] == 9 || $rs['id_m_layanan'] == 29) { ?>
               <?php if($status_layanan['status'] == 1) { ?>
                <?php if($rs['status'] == 2 || $rs['status'] == 6) { ?>
                <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                <div class="btn-group mr-2" role="group" aria-label="First group">
                <!-- <button
                data-id_m_layanan="<?=$rs['id_m_layanan'];?>"
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahSp">
                <i class="fa fa-edit"></i> Ubah Surat Pengantar
                </button> -->
                </div>
                <div class="btn-group mr-2" role="group" aria-label="Second group">
                <button onclick="ajukanKembali('<?=$rs['id_t_layanan']?>')" class="btn btn-sm btn-primary">Ajukan Kembali <i class="fa fa-arrow-right"></i></button> 
                </div>
              </div>
              <?php } ?>
                <?php } else { ?>
                <?php if($rs['status'] == 6) { ?>
                <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                <div class="btn-group mr-2" role="group" aria-label="First group">
                <!-- <button
                data-id_m_layanan="<?=$rs['id_m_layanan'];?>"
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahSp">
                <i class="fa fa-edit"></i> Ubah Surat Pengantar 
                </button> -->
                </div>
                <div class="btn-group mr-2" role="group" aria-label="Second group">
                <button onclick="ajukanKembali('<?=$rs['id_t_layanan']?>')" class="btn btn-sm btn-primary">Ajukan Kembali <i class="fa fa-arrow-right"></i></button> 
                </div>
              </div>
              
              <?php } ?>
              
                <?php } ?>
         
                <?php } else { ?>
              
                <?php if($rs['status'] == 2 || $rs['status'] == 6) { ?>

                <?php if($m_layanan == 40) { ?>
                 <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                <div class="btn-group mr-2" role="group" aria-label="First group">
                <button
                data-id_m_layanan="<?=$rs['id_m_layanan'];?>"
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahSp">
                <i class="fa fa-edit"></i> Ubah Surat Rekomendasi
                </button>
                <?php } else { ?>
                <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                <div class="btn-group mr-2" role="group" aria-label="First group">
                <!-- <button
                data-id_m_layanan="<?=$rs['id_m_layanan'];?>"
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahSp">
                <i class="fa fa-edit"></i> Ubah Surat Pengantar 
                </button> -->
                <?php } ?>


                
                
            
                <?php if($rs['id_m_layanan'] == 34) { ?>
                <button
                data-id_m_layanan="<?=$rs['id_m_layanan'];?>"
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahFormcuti">
                <i class="fa fa-edit"></i> Ubah Form Cuti
                </button>
                <?php } ?>

                <?php if($rs['id_m_layanan'] == 40) { ?>
                <button
                data-id_m_layanan="<?=$rs['id_m_layanan'];?>"
                data-id="<?=$rs['id_t_layanan'];?>"
                data-file_pengantar="<?=$rs['file_pengantar'];?>" 
                id="btn_verifikasi" type="button" class="btn btn-sm btn-info ml-2" data-toggle="modal" data-target="#modalUbahFormcuti">
                <i class="fa fa-edit"></i> Ubah SKP
                </button>
                <?php } ?>
                
                </div>
                <div class="btn-group mr-2" role="group" aria-label="Second group">
                <button onclick="ajukanKembali('<?=$rs['id_t_layanan']?>')" class="btn btn-sm btn-primary">Ajukan Kembali <i class="fa fa-arrow-right"></i></button> 
                </div>
              </div>
              <?php } ?>
                             
              <?php } ?>
              
            </td>
           
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

  
 
<div class="modal fade" id="modal_view_file" >
<div id="modal-dialog" class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          </div>
        <div class="modal-body">
           <div id="modal_view_file_content">
            <h5  class="text-center iframe_loader"><i class="fa fa-spin fa-spinner"></i> LOADING...</h5>
            <iframe style="display: none; width: 100%; height: 80vh;" type="application/pdf"  id="iframe_view_file"  frameborder="0" ></iframe>	

          </div>
        </div>
      </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="modalUbahSp" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="post" id="form_ubah_surat_pengantar" enctype="multipart/form-data" >
        <input type="hidden" name="id_pengajuan" id="id_pengajuan">
        <input type="hidden" name="file_pengantar" id="file_pengantar">
        <input type="hidden" name="id_m_layanan" id="id_m_layanan" >
        <div class="form-group">
        <label>Surat Pengantar</label>
        <input  class="form-control my-image-field" type="file" id="pdf_surat_pengantar_ubah" name="file"   />
        <span style="color:red;">* Maksimal Ukuran File : 1 MB</span><br>
      </div>
    
      <button id="btn_submit_sp" class="btn btn-primary" style="float: right;">Simpan</button>
    </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalUbahsptp" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="post" id="form_ubah_surat_pernyataan_tidak_pidana" enctype="multipart/form-data" >
        <input type="hidden" name="id_pengajuan" id="id_pengajuan">
        <input type="hidden" name="surat_pernyataan_tidak_pidana" id="surat_pernyataan_tidak_pidana">
        <input type="hidden" name="id_m_layanan" id="id_m_layanan" >
        <div class="form-group">
        <label>
          Surat Pernyataan tidak sedang menjalani proses pidana penjara berdasarkan putusan pengadilan yang berkekuatan hukum tetap (bermaterai Rp. 10.000) </label>
        <input  class="form-control my-image-field" type="file" id="pdf_surat_pengantar_ubah_suket_pidana" name="file"   />
        <span style="color:red;">* Maksimal Ukuran File : 1 MB</span><br>
      </div>
    
      <button id="btn_submit_sp" class="btn btn-primary" style="float: right;">Simpan</button>
    </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalUbahspth" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="post" id="form_ubah_surat_pernyataan_tidak_hd" enctype="multipart/form-data" >
        <input type="hidden" name="id_pengajuan" id="id_pengajuan">
        <input type="hidden" name="surat_pernyataan_tidak_hd" id="surat_pernyataan_tidak_hd">
        <input type="hidden" name="id_m_layanan" id="id_m_layanan" >
        <div class="form-group">
        <label>
           <?php if($rs['id_m_layanan'] == 39) { ?>
           Surat Kegiatan 
           <?php } else { ?>
           Surat Pernyataan Tidak Pernah Dijatuhi Hukuman Disiplin dari Perangkat Daerah 
           <?php } ?>
         
        </label>
        <input  class="form-control my-image-field" type="file" id="pdf_surat_pengantar_ubah_suket_hd" name="file"   />
        <span style="color:red;">* Maksimal Ukuran File : 1 MB</span><br>
      </div>
    
      <button id="btn_submit_sp" class="btn btn-primary" style="float: right;">Simpan</button>
    </form>
      </div>
    </div>
  </div>
</div>



<!-- Modal -->
<div class="modal fade" id="modalUbahFormcuti" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="post" id="form_ubah_form_cuti" enctype="multipart/form-data" >
        <input type="hidden" name="id_pengajuan" id="id_pengajuan">
        <input type="hidden" name="file_pengantar" id="file_pengantar">
        <input type="hidden" name="id_m_layanan" id="ubah_form_id_m_layanan" >
        <div class="form-group">
        <label>File</label>
        <input  class="form-control my-image-field" type="file" id="pdf_surat_pengantar_ubah" name="file"   />
        <span style="color:red;">* Maksimal Ukuran File : 1 MB</span><br>
      </div>
    
      <button id="btn_submit_sp" class="btn btn-primary" style="float: right;">Simpan</button>
    </form>
      </div>
    </div>
  </div>
</div>





<!-- Modal -->
<div class="modal fade" id="modalUbahSuket" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="post" id="form_ubah_surat_keterangan" enctype="multipart/form-data" >
        <input type="hidden" name="id_pengajuan" id="id_pengajuan">
        <input type="hidden" name="surat_pernyataan_tidak_hd" id="surat_pernyataan_tidak_hd">
        <input type="hidden" name="id_m_layanan" id="id_m_layanan" >
        <div class="form-group">
        <label>Surat keterangan tidak sedang hukuman disiplin dari atasan langsung</label>
        <input  class="form-control my-image-field" type="file" id="pdf_surat_keterangan_ubah" name="file"   />
        <span style="color:red;">* Maksimal Ukuran File : 1 MB</span><br>
      </div>
    
      <button id="btn_submit_sp" class="btn btn-primary" style="float: right;">Simpan</button>
    </form>
      </div>
    </div>
  </div>
</div>

<script>
  $(function(){ 
    $('.datatable').dataTable()
  })

  function deleteData(id){
                  var id_layanan = "<?=$m_layanan;?>"
                   if(confirm('Apakah Anda yakin ingin menghapus data?')){
                       $.ajax({
                           url: '<?=base_url("kepegawaian/C_Kepegawaian/deleteRiwayatLayanan/")?>'+id,
                           method: 'post',
                           data: null,
                           success: function(){
                               successtoast('Data sudah terhapus')
                               if(id_layanan == 6 || id_layanan == 7 || id_layanan == 8 || id_layanan == 9){
                               loadListRiwayatLayananPangkat()
                               }
                               if(id_layanan == 10){
                                loadListRiwayatPerbaikanData()
                               }
                               if(id_layanan == 18 || id_layanan == 19 || id_layanan == 20){
                                loadListRiwayatUjianDinas()
                               }
                               if(id_layanan == 21){
                                loadListRiwayatPeningkatanPenambahanGelar()
                               }
                               if(id_layanan == 12 || id_layanan == 13 || id_layanan == 14 || id_layanan == 15 || id_layanan == 16 || id_layanan == 30){
                                loadListRiwayatLayananJabfung()
                               }
                              if(id_layanan == 23){
                                loadListRiwayatSuratPidana()
                               }
                                 if(id_layanan == 27){
                                loadListRiwayatSuratMasukPt()
                               }
                                if(id_layanan == 25 || id_layanan == 26){
                                loadListRiwayatTugasBelajar()
                               }
                                if(id_layanan == 34){
                                loadListRiwayatCutiBesar()
                               }
                               if(id_layanan == 35){
                                loadListRiwayatCpnsPns()
                               }
                               if(id_layanan == 28){
                                loadListRiwayatMutasiPidahMasuk()
                               }
                                if(id_layanan == 39){
                                loadListRiwayatCutiBesar()
                               }

                               
                               
                               
                           }, error: function(e){
                               errortoast('Terjadi Kesalahan')
                           }
                       })
                   }
               }

async function openFilePengantar(filename){
 var id_layanan = "<?=$m_layanan;?>"
$('#iframe_view_file').hide()
$('.iframe_loader').show()  

var number = Math.floor(Math.random() * 2000);
if(id_layanan == 6 || id_layanan == 7 || id_layanan == 8 || id_layanan == 9 || id_layanan == 29){
  $link = "<?=base_url();?>dokumen_layanan/pangkat/"+filename+"?v="+number;
} else if(id_layanan == 10){
  $link = "<?=base_url();?>dokumen_layanan/perbaikan_data/"+filename+"?v="+number;
} else if(id_layanan == 11){
  $link = "<?=base_url();?>dokumen_layanan/permohonan_salinan_sk/"+filename+"?v="+number;
} else if(id_layanan == 18 || id_layanan == 19 || id_layanan == 20){
  $link = "<?=base_url();?>dokumen_layanan/ujian_dinas/"+filename+"?v="+number;
} else if(id_layanan == 12 || id_layanan == 13 || id_layanan == 14 || id_layanan == 15 || id_layanan == 16 || id_layanan == 30 || id_layanan == 31){
  $link = "<?=base_url();?>dokumen_layanan/jabatan_fungsional/"+filename+"?v="+number;
} else if(id_layanan == 21){
  $link = "<?=base_url();?>dokumen_layanan/peningkatan_penambahan_gelar/"+filename+"?v="+number;
} else if(id_layanan == 23){
  $link = "<?=base_url();?>dokumen_layanan/suratpidanahukdis/"+filename+"?v="+number;
} else if(id_layanan == 24){
  $link = "<?=base_url();?>dokumen_layanan/suratkettidaktubel/"+filename+"?v="+number;
} else if(id_layanan == 27){
  $link = "<?=base_url();?>dokumen_layanan/suratrekompt/"+filename+"?v="+number;
} else if(id_layanan == 25){
  $link = "<?=base_url();?>dokumen_layanan/tugasbelajar/"+filename+"?v="+number;
} else if(id_layanan == 26){
  $link = "<?=base_url();?>dokumen_layanan/tugasbelajarmandiri/"+filename+"?v="+number;
} else if(id_layanan == 28){
  $link = "<?=base_url();?>dokumen_layanan/mutasi_pindah_masuk/"+filename+"?v="+number;
} else if(id_layanan == 32){
  $link = "<?=base_url();?>dokumen_layanan/peninjauan_masa_kerja/"+filename+"?v="+number;
} else if(id_layanan == 34){
  $link = "<?=base_url();?>dokumen_layanan/cuti_besar/"+filename+"?v="+number;
} else if(id_layanan == 35){
  $link = "<?=base_url();?>dokumen_layanan/cpns_pns/"+filename+"?v="+number;
} else if(id_layanan == 39){
  $link = "<?=base_url();?>dokumen_layanan/dispensasi/"+filename+"?v="+number;
}else if(id_layanan == 40){
  $link = "<?=base_url();?>dokumen_layanan/kontrak_pppk_pw/"+filename+"?v="+number;
}

$('#iframe_view_file').attr('src', $link)
$('#iframe_view_file').on('load', function(){
  $('.iframe_loader').hide()
  $(this).show()
})
}

async function openSuratKeterangan(filename){
 var id_layanan = "<?=$m_layanan;?>"
$('#iframe_view_file').hide()
$('.iframe_loader').show()  

var number = Math.floor(Math.random() * 2000);
if(id_layanan == 12 || id_layanan == 13){
  $link = "<?=base_url();?>dokumen_layanan/jabatan_fungsional/surat_ket_hd/"+filename+"?v="+number;
} else if(id_layanan == 25){
  $link = "<?=base_url();?>dokumen_layanan/tugasbelajar/"+filename+"?v="+number;
} else if(id_layanan == 26){
  $link = "<?=base_url();?>dokumen_layanan/tugasbelajarmandiri/"+filename+"?v="+number;
} else if(id_layanan == 28){
  $link = "<?=base_url();?>dokumen_layanan/mutasi_pindah_masuk/"+filename+"?v="+number;
} else if(id_layanan == 34){
  $link = "<?=base_url();?>dokumen_layanan/cuti_besar/"+filename+"?v="+number;
}  else if(id_layanan == 35){
  $link = "<?=base_url();?>dokumen_layanan/cpns_pns/"+filename+"?v="+number;
}  else if(id_layanan == 39){
  $link = "<?=base_url();?>dokumen_layanan/dispensasi/"+filename+"?v="+number;
} else if(id_layanan == 40){
  $link = "<?=base_url();?>dokumen_layanan/kontrak_pppk_pw/"+filename+"?v="+number;
}   else {
  $link = "<?=base_url();?>dokumen_layanan/suratpidanahukdis/"+filename+"?v="+number;
}


$('#iframe_view_file').attr('src', $link)
$('#iframe_view_file').on('load', function(){
  $('.iframe_loader').hide()
  $(this).show()
})
}

async function openFileSK(filename){
 var id_layanan = "<?=$m_layanan;?>"
$('#iframe_view_file').hide()
$('.iframe_loader').show()  
var number = Math.floor(Math.random() * 2000);
if(id_layanan == 10){
  $link = "<?=base_url();?>arsipperbaikandata/"+filename+"?v="+number;
} else {
  $link = "<?=base_url();?>arsippeningkatanpenambahangelar/"+filename+"?v="+number;
}
$('#iframe_view_file').attr('src', $link)
$('#iframe_view_file').on('load', function(){
  $('.iframe_loader').hide()
  $(this).show()
})
}

function ajukanKembali(id){
                  var id_layanan = "<?=$m_layanan;?>"
                   if(confirm('Ajukan kembali layanan ?')){
                       $.ajax({
                           url: '<?=base_url("kepegawaian/C_Kepegawaian/ajukanKembaliLayananPangkat/")?>'+id,
                           method: 'post',
                           data: null,
                           success: function(){
                               successtoast('Layanan diajukan kembali')
                               if(id_layanan == 6 || id_layanan == 7 || id_layanan == 8 || id_layanan == 9 || id_layanan == 29){
                               loadListRiwayatLayananPangkat()
                               }
                               if(id_layanan == 10){
                                loadListRiwayatPerbaikanData()
                               }
                               if(id_layanan == 18 || id_layanan == 19 || id_layanan == 20){
                                loadListRiwayatUjianDinas()
                               }
                               if(id_layanan == 21){
                                loadListRiwayatPeningkatanPenambahanGelar()
                               }
                               if(id_layanan == 12 || id_layanan == 13 || id_layanan == 14 || id_layanan == 15 || id_layanan == 16 || id_layanan == 30){
                                loadListRiwayatLayananJabfung()
                               }
                               if(id_layanan == 25 || id_layanan == 26){
                                loadListRiwayatTugasBelajar()
                               }
                                if(id_layanan == 27){
                                loadListRiwayatSuratRekomPt()
                               }
                               if(id_layanan == 28){
                                loadListRiwayatMutasiPidahMasuk()
                               }
                                if(id_layanan == 34){
                                loadListRiwayatCutiBesar()
                               }
                               if(id_layanan == 35){
                                loadListRiwayatCpnsPns()
                               }
                               if(id_layanan == 40){
                                loadListRiwayatCutiBesar()
                               }
                               if(id_layanan == 23){
                                loadListRiwayatSuratPidana()
                               }
                               if(id_layanan == 36 || id_layanan == 37 || id_layanan == 38){
                                loadListRiwayatSatyalancana()
                               }

                               
                           }, error: function(e){
                               errortoast('Terjadi Kesalahan')
                           }
                       })
                   }
               }

               $("#pdf_surat_pengantar_ubah").change(function (e) {

                var doc = pdf_surat_pengantar_ubah.value.split('.')
                var extension = doc[doc.length - 1]

                var fileSize = this.files[0].size/1024;
                var MaxSize = 2048;

                if (extension != "pdf"){
                  errortoast("Harus File PDF")
                  $(this).val('');
                }

                if (fileSize > MaxSize ){
                  errortoast("Maksimal Ukuran File 1 MB")
                  $(this).val('');
                }

                });


                $('#modalUbahSp').on('show.bs.modal', function (event) {
    
                var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan
                var modal = $(this)
                modal.find('#file_pengantar').attr("value",div.data('file_pengantar'));
                modal.find('#id_pengajuan').attr("value",div.data('id'));
                modal.find('#id_m_layanan').attr("value",div.data('id_m_layanan'));
                
            });

              $('#modalUbahsptp').on('show.bs.modal', function (event) {
    
                var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan
                var modal = $(this)
                modal.find('#surat_pernyataan_tidak_pidana').attr("value",div.data('surat_pernyataan_tidak_pidana'));
                modal.find('#id_pengajuan').attr("value",div.data('id'));
                modal.find('#id_m_layanan').attr("value",div.data('id_m_layanan'));
                
            });

            $('#modalUbahspth').on('show.bs.modal', function (event) {
    
                var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan
                var modal = $(this)
                modal.find('#surat_pernyataan_tidak_hd').attr("value",div.data('surat_pernyataan_tidak_hd'));
                modal.find('#id_pengajuan').attr("value",div.data('id'));
                modal.find('#id_m_layanan').attr("value",div.data('id_m_layanan'));
                
            });

            $('#modalUbahSuket').on('show.bs.modal', function (event) {
    
                var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan
                var modal = $(this)
                modal.find('#surat_pernyataan_tidak_hd').attr("value",div.data('surat_pernyataan_tidak_hd'));
                modal.find('#id_pengajuan').attr("value",div.data('id'));
                modal.find('#id_m_layanan').attr("value",div.data('id_m_layanan'));
                
            });

             $('#modalUbahFormcuti').on('show.bs.modal', function (event) {
    
                var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan
                var modal = $(this)
                modal.find('#file_pengantar').attr("value",div.data('file_pengantar'));
                modal.find('#id_pengajuan').attr("value",div.data('id'));
                modal.find('#id_m_layanan').attr("value",div.data('id_m_layanan'));
                
            });

    $('#form_ubah_surat_pengantar').on('submit', function(e){  
     
     e.preventDefault();
     var formvalue = $('#form_ubah_surat_pengantar');
     var form_data = new FormData(formvalue[0]);
     var ins = document.getElementById('pdf_surat_pengantar_ubah').files.length;
     var id_layanan = "<?=$m_layanan;?>"
    //  document.getElementById('btn_submit_sp').disabled = true;
    //  $('#btn_submit_sp').html('Loading.... <i class="fas fa-spinner fa-spin"></i>')
   
     $.ajax({  
     url:"<?=base_url("kepegawaian/C_Kepegawaian/submitEditSPLayanan")?>",
     method:"POST",  
     data:form_data,  
     contentType: false,  
     cache: false,  
     processData:false,  
     // dataType: "json",
     success:function(res){ 
         console.log(res)
         var result = JSON.parse(res); 
         console.log(result)
         if(result.success == true){
             successtoast(result.msg)
             if(id_layanan == 6 || id_layanan == 7 || id_layanan == 8 || id_layanan == 9){
                // loadListRiwayatLayananPangkat()
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatLayananPangkat, 2000);
             } 
             if(id_layanan == 21){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatPeningkatanPenambahanGelar, 2000);
             }
             if(id_layanan == 10){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatPerbaikanData, 2000);
             }
             if(id_layanan == 18 || id_layanan == 19 || id_layanan == 20){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatUjianDinas, 2000);
             }
             if(id_layanan == 12 || id_layanan == 13 || id_layanan == 14 || id_layanan == 15 || id_layanan == 16 || id_layanan == 30){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatLayananJabfung, 2000);
             }
             if(id_layanan == 25 || id_layanan == 26){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatTugasBelajar, 2000);
             }
             if(id_layanan == 27){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatSuratRekomPt, 2000);
             }
              if(id_layanan == 28){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatMutasiPidahMasuk, 2000);
             }
             if(id_layanan == 23){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatSuratPidana, 2000);
             }

           } else {
             errortoast(result.msg)
             return false;
           } 
         
     }  
     });  
       
     });
     
     $('#form_ubah_surat_keterangan').on('submit', function(e){  
     
     e.preventDefault();
     var formvalue = $('#form_ubah_surat_keterangan');
     var form_data = new FormData(formvalue[0]);
     var ins = document.getElementById('pdf_surat_keterangan_ubah').files.length;
     var id_layanan = "<?=$m_layanan;?>"
    //  document.getElementById('btn_submit_sp').disabled = true;
    //  $('#btn_submit_sp').html('Loading.... <i class="fas fa-spinner fa-spin"></i>')
   
     $.ajax({  
     url:"<?=base_url("kepegawaian/C_Kepegawaian/submitEditSuketLayanan")?>",
     method:"POST",  
     data:form_data,  
     contentType: false,  
     cache: false,  
     processData:false,  
     // dataType: "json",
     success:function(res){ 
         console.log(res)
         var result = JSON.parse(res); 
         console.log(result)
         if(result.success == true){
             successtoast(result.msg)
             if(id_layanan == 6 || id_layanan == 7 || id_layanan == 8 || id_layanan == 9){
                // loadListRiwayatLayananPangkat()
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatLayananPangkat, 2000);
             } 
             if(id_layanan == 21){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatPeningkatanPenambahanGelar, 2000);
             }
             if(id_layanan == 10){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatPerbaikanData, 2000);
             }
             if(id_layanan == 18 || id_layanan == 19 || id_layanan == 20){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatUjianDinas, 2000);
             }
             if(id_layanan == 12 || id_layanan == 13 || id_layanan == 14 || id_layanan == 15 || id_layanan == 16 || id_layanan == 30){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                setTimeout(function() {$("#modalUbahSuket").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatLayananJabfung, 2000);
             }

              if(id_layanan == 23){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                setTimeout(function() {$("#modalUbahSuket").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatSuratPidana, 2000);
             }

               if(id_layanan == 35){
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                setTimeout(function() {$("#modalUbahSuket").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatCpnsPns, 2000);
             }

           } else {
             errortoast(result.msg)
             return false;
           } 
         
     }  
     });  
       
     }); 



     $('#form_ubah_form_cuti').on('submit', function(e){  
     
     e.preventDefault();
     var formvalue = $('#form_ubah_form_cuti');
     var form_data = new FormData(formvalue[0]);
     var ins = document.getElementById('pdf_surat_keterangan_ubah').files.length;
     var id_layanan = "<?=$m_layanan;?>"
    //  document.getElementById('btn_submit_sp').disabled = true;
    //  $('#btn_submit_sp').html('Loading.... <i class="fas fa-spinner fa-spin"></i>')
   
     $.ajax({  
     url:"<?=base_url("kepegawaian/C_Kepegawaian/submitEditFormCuti")?>",
     method:"POST",  
     data:form_data,  
     contentType: false,  
     cache: false,  
     processData:false,  
     // dataType: "json",
     success:function(res){ 
         console.log(res)
         var result = JSON.parse(res); 
         console.log(result)
         if(result.success == true){
             successtoast(result.msg)
                setTimeout(function() {$("#modalUbahFormcuti").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatCutiBesar, 2000);
           } else {
             errortoast(result.msg)
             return false;
           } 
         
     }  
     });  
       
     }); 

     $('#form_ubah_surat_pernyataan_tidak_pidana').on('submit', function(e){  
     
     e.preventDefault();
     var formvalue = $('#form_ubah_surat_pernyataan_tidak_pidana');
     var form_data = new FormData(formvalue[0]);
     var ins = document.getElementById('pdf_surat_pengantar_ubah_suket_pidana').files.length;
     var id_layanan = "<?=$m_layanan;?>"
    //  document.getElementById('btn_submit_sp').disabled = true;
    //  $('#btn_submit_sp').html('Loading.... <i class="fas fa-spinner fa-spin"></i>')
   
     $.ajax({  
     url:"<?=base_url("kepegawaian/C_Kepegawaian/submitEditSuketTidakPidana")?>",
     method:"POST",  
     data:form_data,  
     contentType: false,  
     cache: false,  
     processData:false,  
     // dataType: "json",
     success:function(res){ 
         console.log(res)
         var result = JSON.parse(res); 
         console.log(result)
         if(result.success == true){
             successtoast(result.msg)
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                 setTimeout(function() {$("#modalUbahsptp").trigger( "click" );}, 1000);
                 setTimeout(function() {$("#modalUbahspth").trigger( "click" );}, 1000);
                setTimeout(function() {$("#modalUbahSuket").trigger( "click" );}, 1000);
                const myTimeout = setTimeout(loadListRiwayatSuratPidana, 2000);
           } else {
             errortoast(result.msg)
             return false;
           } 
         
     }  
     });  
       
     });


$('#form_ubah_surat_pernyataan_tidak_hd').on('submit', function(e){  
     
     e.preventDefault();
     var formvalue = $('#form_ubah_surat_pernyataan_tidak_hd');
     var form_data = new FormData(formvalue[0]);
     var ins = document.getElementById('pdf_surat_pengantar_ubah_suket_hd').files.length;
     var id_layanan = "<?=$m_layanan;?>"
    //  document.getElementById('btn_submit_sp').disabled = true;
    //  $('#btn_submit_sp').html('Loading.... <i class="fas fa-spinner fa-spin"></i>')
   
     $.ajax({  
     url:"<?=base_url("kepegawaian/C_Kepegawaian/submitEditSuketTidakHd")?>",
     method:"POST",  
     data:form_data,  
     contentType: false,  
     cache: false,  
     processData:false,  
     // dataType: "json",
     success:function(res){ 
         console.log(res)
         var result = JSON.parse(res); 
         console.log(result)
         if(result.success == true){
             successtoast(result.msg)
                setTimeout(function() {$("#modalUbahSp").trigger( "click" );}, 1000);
                 setTimeout(function() {$("#modalUbahsptp").trigger( "click" );}, 1000);
                 setTimeout(function() {$("#modalUbahspth").trigger( "click" );}, 1000);
                setTimeout(function() {$("#modalUbahSuket").trigger( "click" );}, 1000);

          if(id_layanan == 23){
                const myTimeout = setTimeout(loadListRiwayatSuratPidana, 2000);
          }

          if(id_layanan == 12 || id_layanan == 13 || id_layanan == 14 || id_layanan == 15 || id_layanan == 16 || id_layanan == 30){
          const myTimeout = setTimeout(loadListRiwayatLayananJabfung, 2000);
          }

          if(id_layanan == 25 || id_layanan == 26){
           const myTimeout = setTimeout(loadListRiwayatTugasBelajar, 2000);
          }
          if(id_layanan == 39){
           const myTimeout = setTimeout(loadListRiwayatCutiBesar, 2000);
          }

           } else {
             errortoast(result.msg)
             return false;
           } 
         
     }  
     });  
       
     });

</script>
<?php } else { ?>
  <div class="row">
    <div class="col-lg-12 text-center">
      <h4>TIDAK ADA RIWAYAT LAYANAN <i class="fa fa-exclamation"></i></h4>
    </div>
  </div>
<?php } ?>