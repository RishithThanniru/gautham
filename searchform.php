<form role="search" method="get" class="ge-blog-search" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="screen-reader-text" for="s">Search</label>
  <input type="search" id="s" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search articles…">
  <input type="hidden" name="post_type" value="post">
  <button type="submit" aria-label="Search"><?php echo ge_lucide_icon('search'); ?></button>
</form>
