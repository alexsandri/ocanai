		<div>
      <h3>List Pendaftaran</h3>
			<table class="table table-bordered table-condensed table-striped">
        <tr>
          <th><div align="center">No</div></th>
          <th><div align="center">Nama</div></th>
          <th><div align="center">No. Kupon</div></th>
          <th><div align="center">Pelatihan</div></th>
          <th><div align="center">Tgl. Registrasi</div></th>
        </tr>
        <?php $no=1; foreach($data['dt'] as $dt): ?>
        <tr>
          <td><div align="center"><?php echo $no; ?></div></td>
          <td><?php echo $dt->nama; ?></td>
          <td><?php echo $dt->kupon; ?></td>
          <td><?php echo $dt->jenis; ?></td>
          <td><?php echo $dt->createdate; ?></td>
        </tr>
      <?php $no++; endforeach; ?>

			</table>
		</div>
<hr>
<div align="center">2020</div>
