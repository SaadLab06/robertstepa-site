<?php
/**
 * Template de repli générique (requis par WordPress).
 *
 * Les pages réelles utilisent front-page.php et page-{slug}.php. Ce fichier sert
 * uniquement de modèle de secours pour tout contenu sans template dédié.
 *
 * @package robert-stepa
 */

get_header();
?>
<div class="container" style="padding-top:56px;padding-bottom:56px;">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<?php the_title( '<h1 class="section-head">', '</h1>' ); ?>
				<div class="prose">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
	else :
		?>
		<p>Brak treści do wyświetlenia.</p>
		<?php
	endif;
	?>
</div>
<?php
get_footer();
