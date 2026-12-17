<?php
/**
 * Comments list and form.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="h4 mb-4">
			<?php
			printf(
				/* translators: %s: number of comments. */
				esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'elev8' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="comment-list list-unstyled">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'class' => 'd-flex justify-content-between my-4',
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="text-body-secondary"><?php esc_html_e( 'Comments are closed.', 'elev8' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	$elev8_req = get_option( 'require_name_email' ) ? ' required' : '';

	comment_form(
		array(
			'class_container'      => 'comment-respond mt-5',
			'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title h4">',
			'title_reply_after'    => '</h2>',
			'class_submit'         => 'btn btn-primary',
			'comment_field'        => '<div class="mb-3"><label class="form-label" for="comment">' . esc_html__( 'Comment', 'elev8' ) . '</label><textarea class="form-control" id="comment" name="comment" rows="6" required></textarea></div>',
			'fields'               => array(
				'author' => '<div class="mb-3"><label class="form-label" for="author">' . esc_html__( 'Name', 'elev8' ) . '</label><input class="form-control" id="author" name="author" type="text" autocomplete="name"' . $elev8_req . '></div>',
				'email'  => '<div class="mb-3"><label class="form-label" for="email">' . esc_html__( 'Email', 'elev8' ) . '</label><input class="form-control" id="email" name="email" type="email" autocomplete="email"' . $elev8_req . '></div>',
				'url'    => '<div class="mb-3"><label class="form-label" for="url">' . esc_html__( 'Website', 'elev8' ) . '</label><input class="form-control" id="url" name="url" type="url" autocomplete="url"></div>',
			),
			'comment_notes_before' => '<p class="small text-body-secondary">' . esc_html__( 'Your email address will not be published.', 'elev8' ) . '</p>',
		)
	);
	?>

</section>
