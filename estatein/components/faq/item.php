<?php
/** FAQ accordion item. Args: question, answer, answer_html. */

$question = isset( $args['question'] ) ? $args['question'] : '';
$answer   = isset( $args['answer'] ) ? $args['answer'] : '';
?>
<details class="fcard">
	<summary class="fcard__q"><?php echo esc_html( $question ); ?></summary>
	<?php if ( ! empty( $args['answer_html'] ) ) : ?>
		<div class="fcard__a"><?php echo $answer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pre-filtered post content. ?></div>
	<?php else : ?>
		<p class="fcard__a"><?php echo esc_html( $answer ); ?></p>
	<?php endif; ?>
</details>
