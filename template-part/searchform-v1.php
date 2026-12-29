<?php $unique_id = esc_attr(uniqid('search-form-')); ?>

<form method="get" action="<?php echo esc_url(home_url('/')); ?>" class="search-form-v1">
    <input class="ajax-v1 form-control" id="searchInput"
           onkeyup="fetchResults()" type="text" name="s" placeholder="<?php _e('Search in sigmaplus', 'sigma-theme'); ?>"
           class="search">
    <?php if (is_home()) {

    } else { ?>
        <a class="search_advanced" href="#" data-toggle="modal" data-target="#search_advanced"><i class="fa fal-search" title="<?php echo _e('Advanced search', 'sigma-theme'); ?>"></i></a>
    <?php } ?>
    <button class="btn-search-v1"><i class="fa fa-search" aria-hidden="true"></i>
    </button>
    <div id="datafetch"></div>
</form>

<?php
if (is_home()) {

} else { ?>
    <div class="modal fade bd-example-modal-lg" id="search_advanced" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="modal-title" id="exampleModalLongTitle"><?php _e('Advanced search', 'sigma-theme'); ?></h5>
                </div>
                <div class="modal-body">
                    <form class="form__holder_v3" id="thf_ajax_search">
                        <div class="input_search row">
                            <ul class="row">
                                <li class="col-lg-5">
                                    <div class="row h-100">
                                        <div class="col-sm-6 px-0">
                                            <select name="post_type" id="thf_type">
                                                <option value="" disabled hidden
                                                        selected><?php _e('Search type', 'sigma-theme'); ?></option>
                                                <option value="all"><?php _e('all', 'sigma-theme'); ?></option>
                                                <option value="post"><?php _e('Posts', 'sigma-theme'); ?></option>
                                                <option value="product"><?php _e('Products', 'sigma-theme'); ?></option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 px-0">
                                            <select name="cat" id="thf_cat">
                                                <option value="" disabled hidden
                                                        selected><?php _e('Select category', 'sigma-theme'); ?></option>
                                                <?php $cats = thf_get_cats(); ?>
                                                <?php foreach ($cats as $cat): ?>
                                                    <option value="<?= $cat->cat_ID ?>"><?= $cat->name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </li>
                                <li class="col-lg-5 px-0">
                                    <input type="search" value="" name="s" id="thf_input"
                                           placeholder="<?php _e('Search in sigmaplus', 'sigma-theme'); ?>" autocomplete="off" required>
                                </li>
                                <li class="col-lg-2">
                                    <input type="button" class="search-submit-home" id="thf_btn"
                                           value="<?php _e('Search', 'sigma-theme'); ?>">
                                </li>
                            </ul>
                        </div>
                        <div id="thf_result" class="mt-4">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php } ?>