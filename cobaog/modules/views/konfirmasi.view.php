<?php
if(isset($data["error"]) && count($data["error"]) > 0) {
  ?>
              <div class="alert alert-danger" role="alert">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <ul class="list-square">
                      <?php
                      foreach($data["error"] as $error) {
                          ?>
                          <li>
                              <?php echo $error; ?>
                          </li>
                      <?php } ?>

                  </ul>
              </div>
          <?php
}else if(isset($data["success"])) {
    ?>
    <div class="alert alert-success">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <?php echo $data["success"]; ?>
    </div>
		<div>
			<table>
					<tr>
						<td width="200"><b>Nama </b></td><td width="5">:</td><td width="200"><?php echo $data['nama']; ?></td>
					</tr>
					<tr>
						<td width="200"><b>No. Kupon </b></td><td width="5">:</td><td width="200"><?php echo $data['kupon']; ?></td>
					</tr>
					<tr>
						<td width="200"><b>Pelatihan </b></td><td width="5">:</td><td width="200"><?php echo $data['jenis']; ?></td>
					</tr>
			</table>
		</div>
    <!-- <meta http-equiv="refresh" content="1;url=<?php echo PATH."/opini"; ?>"> -->

<?php } ?>
<hr>
<div align="center">2020</div>
