<?php
global $sigma;
if ($sigma['socials_box'] == 'inherit') {
?>
<div class="socialfix">
    <?php if ($sigma['telegram_show'] == 'inline-block') { ?>
        <a target="_blank" class="telegram"
           href="<?php echo $sigma['heaader_v1_044']; ?>"><i class="<?php echo $sigma['heaader_v1_039']; ?>"></i></a>
    <?php }
    if ($sigma['instagram_show'] == 'inline-block') { ?>
        <a target="_blank" class="instagram"
           href="<?php echo $sigma['heaader_v1_046']; ?>"><i class="<?php echo $sigma['heaader_v1_038']; ?>"></i></a>
    <?php }
    if ($sigma['facebook_show'] == 'inline-block') { ?>
        <a target="_blank" class="facebook"
           href="<?php echo $sigma['heaader_v1_043']; ?>"><i class="<?php echo $sigma['heaader_v1_037']; ?>"></i></a>
    <?php }
    if ($sigma['twitter_show'] == 'inline-block') { ?>
        <a target="_blank" class="twitter"
           href="<?php echo $sigma['heaader_v1_045']; ?>"><i class="<?php echo $sigma['heaader_v1_041']; ?>"></i></a>
    <?php }
    if ($sigma['youtube_show'] == 'inline-block') { ?>
        <a target="_blank" class="youtube"
           href="<?php echo $sigma['heaader_v1_042']; ?>"><i class="<?php echo $sigma['heaader_v1_040']; ?>"></i></a>
    <?php } ?>
</div>
<?php } ?>