<?php

/**
 * Template Name: Front Page
 * Description: The Theme Homepage
 */

declare(strict_types=1);

use Timber\Timber;

$context = Timber::context();
$context['post'] = Timber::get_post();

Timber::render('pages/front-page.twig', $context);
