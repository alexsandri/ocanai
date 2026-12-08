  <div class="InnerContainer">
    <section class="Services">
      <div class="container">
        <div class="container section">
                      <h1 class="PageTitle">Our Clients</h1>
          <div class="clear"></div>
        </div>
      </div>
    </section>
    <div class="container">
      <section class="ClientSection" style="background-color:#FFF;">
          <div class="container section">
              <div class="scranimate" data-scranimate-at="10">
                <p>Website development, graphic design, Software Applications development (Web base, Mobile & Desktop), IT Solutions and Maintenance services.</p>
              </div>
              <div class="ClientLogoDiv animate" data-scranimate-at="20">

                          <ul class="circul">
                            <?php foreach($data['client'] as $client): ?>
                          <li>
                          <div title="The Lighthouse">
                              <div class="circuldiv circuldiv1">
                                  <b class="ClientImgDiv">
                                      <b class="ClientImg">
                                      <img class="lazy" data-original="<?php echo PATH; ?>/resources/images/banner/<?php echo $client->image; ?>" alt="<?php echo $client->nama; ?>" src="<?php echo PATH; ?>/resources/images/banner/<?php echo $client->image; ?>" title="<?php echo $client->nama; ?>">
                                      </b>
                                  </b>
                              </div>
                          </div>
                      	</li>
                      <?php endforeach; ?>
                  </ul>


              </div>
              <div class="clear"></div>
          </div>
      </section>
</div>
</div>
