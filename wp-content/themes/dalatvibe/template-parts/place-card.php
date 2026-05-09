<?php
/**
 * Place Card Template Part
 *
 * Usage: set $place_data array before including, or pass via set_query_var().
 *   $place_data = dalatvibe_get_place_data( $post_id );
 *   include( locate_template( 'template-parts/place-card.php' ) );
 *
 * @package DalatVibe
 */

if ( ! isset( $place_data ) || ! $place_data ) {
	return;
}

$card_id    = 'place-card-' . $place_data['id'];
$detail_url = home_url( '/place/' . $place_data['id'] . '/' );
?>
<a href="<?php echo esc_url( $detail_url ); ?>" class="dv-place-card" id="<?php echo esc_attr( $card_id ); ?>" data-place-id="<?php echo esc_attr( $place_data['id'] ); ?>">
	<div class="dv-place-card__image">
		<img
			src="<?php echo esc_url( $place_data['imagePath'] ); ?>"
			alt="<?php echo esc_attr( $place_data['title'] ); ?>"
			loading="lazy"
		/>
		<div class="dv-place-card__overlay"></div>

		<?php if ( ! empty( $place_data['category']['name'] ) ) : ?>
			<span class="dv-place-card__category"><?php echo esc_html( $place_data['category']['name'] ); ?></span>
		<?php endif; ?>

		<button class="dv-place-card__fav" data-place-id="<?php echo esc_attr( $place_data['id'] ); ?>" aria-label="Toggle favorite" onclick="event.preventDefault();event.stopPropagation();DalatVibeCards.toggleFavorite(this);">
			<i data-lucide="heart" class="dv-icon-sm"></i>
		</button>

		<div class="dv-place-card__content">
			<h3 class="font-tenor dv-place-card__title" data-title-en="<?php echo esc_attr( $place_data['title'] ); ?>" data-title-vi="<?php echo esc_attr( $place_data['titleVi'] ); ?>"><?php echo esc_html( $place_data['title'] ); ?></h3>
			<div class="dv-place-card__location">
				<i data-lucide="map-pin" class="dv-icon-xs"></i>
				<span data-location-en="<?php echo esc_attr( $place_data['location'] ); ?>" data-location-vi="<?php echo esc_attr( $place_data['locationVi'] ); ?>"><?php echo esc_html( $place_data['location'] ); ?></span>
			</div>
		</div>
	</div>
</a>
