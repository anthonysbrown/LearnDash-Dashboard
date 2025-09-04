
<div class="id-filter-box">
  <form class="form-inline" id="id-filter-form">
    <div class="form-group col-sm">
      <div class="id-inner">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input placeholder="Search by name" type="text" class="form-control id-search-name">
        </div>
      </div>
      <div class="id-inner">
        <?php if (count($groups)> 0) : ?>
          <label for="iris-dashboard-group-dropdown">School Group</label>
          <select id="iris-dashboard-group-dropdown" class="form-select" data-nonce="<?php echo wp_create_nonce('ajax-nonce'); ?>">
            <?php foreach($groups as $group) : ?>
              <option value="<?php echo $group->ID; ?>" data-title="<?php echo $group->post_title; ?>"><?php echo $group->post_title; ?></option>
            <?php endforeach; ?>
          </select>

          <label for="iris-dashboard-sub-group-dropdown">School</label>
          <select class="form-select" id="iris-dashboard-sub-group-dropdown">
            <option value="<?php echo $groups[0]->ID; ?>">All <?php echo $groups[0]->post_title; ?></option>
              <?php foreach($groups[0]->children as $group) : ?>
                <option value="<?php echo $group->ID; ?>" data-title="<?php echo $group->post_title; ?>"><?php echo $group->post_title; ?></option>
              <?php endforeach; ?>
          </select> 
        <?php else : ?>
          <select class="form-select" id="iris-dashboard-sub-group-dropdown">
            <?php foreach($owned_groups as $group) : ?>
              <option value="<?php echo $group['ID']; ?>" data-title="<?php echo $group['title']; ?>"><?php echo $group['title']; ?></option>
            <?php endforeach; ?>
          </select> 
        <?php endif; ?>

   
      </div>

      <div class="accordion" id="filter-status">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-status" aria-expanded="true" aria-controls="accordion-status">
              Status
            </button>
          </h2>
          <div id="accordion-status" class="accordion-collapse collapse show">
            <div class="accordion-body">
                <div class="id-inner is-filter-block grid">
                  <div class="id-status-filters">
                    <div class="id-filter-check">
                      <label for="status-not-started">
                        <input class="id-filter-status" type="checkbox" value="data-not-started" id="status-not-started">Not Started
                      </label>
                    </div>
                    <div class="id-filter-check">
                      <label for="status-in-progress">
                        <input class="id-filter-status" type="checkbox" value="data-in-progress" id="status-in-progress">In Progress
                      </label>
                    </div>
                    <div class="id-filter-check">
                      <label for="status-completed">
                        <input class="id-filter-status" type="checkbox" value="data-completed" id="status-completed">Complete
                      </label>
                    </div>
                  </div>
                </div><!-- .id-inner -->
            </div><!-- .accordion-body -->
          </div><!-- .accordion-collapse -->
        </div><!-- .accordion-item -->

        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-module" aria-expanded="true" aria-controls="accordion-module">
              Module
            </button>
          </h2>
          <div id="accordion-module" class="accordion-collapse collapse">
            <div class="accordion-body">
              <div class="id-inner">
                <div class="group-modules-filter"></div>
              </div><!-- .id-inner -->
            </div><!-- .accordion-body -->
          </div><!-- .accordion-collapse -->
        </div><!-- .accordion-item -->
      </div><!-- .accordion -->

    </div>

  </form>
</div>