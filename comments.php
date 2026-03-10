<?php
/**
 * comments.php — Comments Template
 * Called via comments_template() in single.php
 */

if (post_password_required()) {
    echo '<p class="text-slate-400 text-sm italic">This post is password protected. Enter the password to view comments.</p>';
    return;
}
?>

<section id="comments" class="mt-12">

  <?php if (have_comments()) : ?>
    <h2 class="text-2xl font-black text-white mb-8">
      <?php comments_number('No Comments', '1 Comment', '% Comments'); ?>
    </h2>

    <ol class="space-y-6 list-none p-0 m-0">
      <?php
      wp_list_comments([
        'style'       => 'ol',
        'short_ping'  => true,
        'avatar_size' => 48,
        'callback'    => 'nexgen_comment_callback',
      ]);
      ?>
    </ol>

    <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
      <nav class="mt-8 flex justify-between text-sm text-slate-400">
        <div><?php previous_comments_link('← Older Comments'); ?></div>
        <div><?php next_comments_link('Newer Comments →'); ?></div>
      </nav>
    <?php endif; ?>

  <?php endif; // have_comments() ?>

  <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
    <p class="text-slate-500 italic text-sm mt-6">Comments are closed.</p>
  <?php endif; ?>

  <!-- Comment Form -->
  <?php
  comment_form([
    'title_reply'          => '<span class="text-2xl font-black text-white">Leave a Comment</span>',
    'title_reply_to'       => '<span class="text-2xl font-black text-white">Reply to %s</span>',
    'cancel_reply_link'    => 'Cancel Reply',
    'label_submit'         => 'Post Comment',
    'submit_button'        => '<button type="submit" class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold px-6 py-3 rounded-xl hover:opacity-90 transition-opacity cursor-pointer">%4$s</button>',
    'submit_field'         => '<div class="mt-4">%1$s %2$s</div>',
    'comment_field'        => '<div class="mt-4"><label for="comment" class="block text-sm font-semibold text-slate-300 mb-2">Comment <span class="text-red-400">*</span></label>
                               <textarea id="comment" name="comment" rows="6" required
                                 class="w-full bg-slate-900 border border-slate-700 text-white placeholder-slate-500 px-4 py-3 rounded-xl focus:outline-none focus:border-cyan-500 transition-colors resize-none"></textarea></div>',
    'fields'               => [
      'author' => '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                   <div><label for="author" class="block text-sm font-semibold text-slate-300 mb-2">Name <span class="text-red-400">*</span></label>
                   <input type="text" id="author" name="author" required
                     class="w-full bg-slate-900 border border-slate-700 text-white placeholder-slate-500 px-4 py-3 rounded-xl focus:outline-none focus:border-cyan-500 transition-colors"></div>',
      'email'  => '<div><label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email <span class="text-red-400">*</span></label>
                   <input type="email" id="email" name="email" required
                     class="w-full bg-slate-900 border border-slate-700 text-white placeholder-slate-500 px-4 py-3 rounded-xl focus:outline-none focus:border-cyan-500 transition-colors"></div></div>',
      'url'    => '',  // hide website field
    ],
  ]);
  ?>

</section>

<?php
// Custom comment callback to style comments on-brand
if (!function_exists('nexgen_comment_callback')) :
function nexgen_comment_callback($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    $is_author = (get_the_author_meta('ID') === $comment->user_id && $comment->user_id > 0);
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class('group'); ?>>
      <div class="flex gap-4 p-5 bg-slate-900 rounded-2xl border border-slate-800 <?php echo $is_author ? 'border-cyan-500/30' : ''; ?>">
        <div class="flex-shrink-0">
          <?php echo get_avatar($comment, 48, '', '', ['class' => 'rounded-full']); ?>
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-3 flex-wrap mb-2">
            <span class="font-bold text-white"><?php comment_author(); ?></span>
            <?php if ($is_author) : ?>
              <span class="text-xs text-cyan-400 bg-cyan-400/10 px-2 py-0.5 rounded-full font-semibold">Author</span>
            <?php endif; ?>
            <time class="text-xs text-slate-500" datetime="<?php comment_date('c'); ?>">
              <?php comment_date(); ?> at <?php comment_time(); ?>
            </time>
            <?php comment_reply_link(array_merge($args, [
              'depth'     => $depth,
              'max_depth' => $args['max_depth'],
              'before'    => '<span class="ml-auto">',
              'after'     => '</span>',
              'reply_text'=> '<span class="text-xs text-cyan-400 hover:text-cyan-300 transition-colors cursor-pointer">Reply</span>',
            ])); ?>
          </div>
          <?php if ($comment->comment_approved === '0') : ?>
            <p class="text-xs text-amber-400 mb-2 italic">Your comment is awaiting moderation.</p>
          <?php endif; ?>
          <div class="text-slate-300 text-sm leading-relaxed">
            <?php comment_text(); ?>
          </div>
        </div>
      </div>
    </li>
    <?php
}
endif;
?>
