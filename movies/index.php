<?php
	const PREFERRED_LANG = 'de';
	const IS_WORKTRANSLATION_NAME_VISIBLE = TRUE;
	const IS_WORKTRANSLATION_DATEPUBLISHED_VISIBLE = FALSE;
	const IS_DIRECTOR_VISIBLE = FALSE;
	const IS_AUTHOR_VISIBLE = FALSE;

	const STARFLEET_LOGO = '../starfleet.svg';
	const FAVICON = STARFLEET_LOGO;
	const APPLE_TOUCH_ICON = '../apple-touch-icon.png';
	const STYLESHEET = '../style.css?date=2026-09-30T17:06Z';
	const SCRIPT = '../script.js';

	$json = file_get_contents('movies.jsonld');
	$data = json_decode($json, TRUE);

	function initial($name) {
		if ($name == 'The Art of Storytelling') {
			return 'AS';
		}
		if ($name == 'Andrew Ti') {
			return 'AT';
		}
		if ($name == 'Ellie Littlechild') {
			return 'EL';
		}
		if ($name == 'Jessie Gender') {
			return 'JG';
		}
		if ($name == 'Larry Nemecek') {
			return 'LN';
		}
		if ($name == 'Mr. Know-It-All') {
			return 'KA';
		}
		if ($name == 'Nerdzika') {
			return 'NG';
		}
		if ($name == 'OrangeRiver') {
			return 'OR';
		}
		if ($name == 'Outside Views Books') {
			return 'OV';
		}
		if ($name == 'Seán Ferrick') {
			return 'SF';
		}
		if ($name == 'Starter Trek') {
			return 'ST';
		}
		if ($name == 'Steve Shives') {
			return 'SV';
		}
		if ($name == 'TrekCulture') {
			return 'TC';
		}
		if ($name == 'Tawny Newsome') {
			return 'TN';
		}
		if ($name == 'Tom Roberts-Finn') {
			return 'TR';
		}
		if ($name == 'Trek Welten') {
			return 'TW';
		}
		if (str_starts_with($name, 'Mr. ')) {
			return $name[4];
		}
		if (str_starts_with($name, 'The ')) {
			return $name[4];
		}
		if (str_starts_with($name, 'An ')) {
			return $name[3];
		}
		if (str_starts_with($name, 'A ')) {
			return $name[2];
		}
		return $name[0];
	}
?>
<!DOCTYPE html>
<html
	id="movies"
	lang="<?= htmlSpecialChars($data['inLanguage']) ?>"
	vocab="<?= htmlSpecialChars($data['@context']['@vocab'] ?? $data['@context']) ?>"
>
	<head>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title><?= htmlSpecialChars($data['name']) ?> movies</title>
		<link rel="icon" href="<?= htmlSpecialChars(FAVICON) ?>"/>
		<link rel="mask-icon" href="<?= htmlSpecialChars(FAVICON) ?>"/>
		<link rel="apple-touch-icon" href="<?= htmlSpecialChars(APPLE_TOUCH_ICON) ?>"/>
		<link rel="stylesheet" href="<?= htmlSpecialChars(STYLESHEET) ?>"/>
	</head>
	<body>
		<header>
			<nav>
				<ol>
					<li>
						<a
							title="Star Trek"
							aria-label="Star Trek"
							href="/startrek"
						>
							<?php readfile(STARFLEET_LOGO); ?>
						</a>
					</li>
					<li>
						<a href="#main" aria-current="page">movies</a>
					</li>
				</ol>
			</nav>
		</header>
		<main typeof="<?= htmlSpecialChars($data['@type']) ?>" id="main">
			<h1>Movies</h1>
			<table>
				<?php
					$columnsBeforeReview = 3;
					if (IS_WORKTRANSLATION_NAME_VISIBLE) { $columnsBeforeReview++; }
					if (IS_WORKTRANSLATION_DATEPUBLISHED_VISIBLE) { $columnsBeforeReview++; }
					if (IS_DIRECTOR_VISIBLE) { $columnsBeforeReview++; }
					if (IS_AUTHOR_VISIBLE) { $columnsBeforeReview++; }
					if ($data['identifier'] == 'VST') { $columnsBeforeReview++; }
				?>
				<?php foreach ($data['hasPart'] as $era): ?>
					<tbody
						<?php if ($era['@type']): ?>
							property="hasPart" typeof="<?= htmlSpecialChars($era['@type']) ?>"
						<?php endif; ?>
					>
						<?php foreach ($era['hasPart'] as $movie): ?>
							<?php // $translationCount = ($movie['workTranslation'] && $movie['workTranslation']['name']) ? NULL : sizeof($movie['workTranslation']); ?>
							<?php $translation = $movie['workTranslation'][1] ?? $movie['workTranslation'][0] ?? $movie['workTranslation']; ?>
							<tr property="hasPart" typeof="<?= htmlSpecialChars($movie['@type']) ?>">
								<?php $movie['@identifier'] = uniqid(); ?>
								<td property="name" id="<?= htmlSpecialChars($movie['@identifier']) ?>"
									<?php if (is_array($movie['name'])): ?>
										lang="<?= htmlSpecialChars($movie['name']['@language'] ?? 'und') ?>"
									<?php endif; ?>
								>
									<?= htmlSpecialChars($movie['name']['@value'] ?? $movie['name']) ?>
								</td>
								<?php if (IS_WORKTRANSLATION_NAME_VISIBLE): ?>
									<?php if ($translation): ?>
										<td
											property="workTranslation"
											typeof="<?= htmlSpecialChars($translation['@type']) ?>"
											lang="<?= htmlSpecialChars($translation['inLanguage']) ?>"
											resource="_:<?= htmlSpecialChars($movie['@identifier']) ?><?= htmlSpecialChars($translation['inLanguage']) ?>"
											id="<?= htmlSpecialChars($movie['@identifier']) ?><?= htmlSpecialChars($translation['inLanguage']) ?>"
										>
											<span property="name"
												<?php if (is_array($translation['name'])): ?>
													lang="<?= htmlSpecialChars($translation['name']['@language'] ?? 'und') ?>"
												<?php endif; ?>
											>
												<?= htmlSpecialChars($translation['name']['@value'] ?? $translation['name']) ?>
											</span>
										</td>
									<?php else: ?>
										<td></td>
									<?php endif; // ($translation) ?>
								<?php endif; // (IS_WORKTRANSLATION_NAME_VISIBLE) ?>
								<td>
									<time property="datePublished"><?= htmlSpecialChars($movie['datePublished']) ?></time>
								</td>
								<?php if (IS_WORKTRANSLATION_DATEPUBLISHED_VISIBLE): ?>
									<?php if ($translation): ?>
										<td
											resource="_:<?= htmlSpecialChars($movie['@identifier']) ?><?= htmlSpecialChars($translation['inLanguage']) ?>"
										>
											<time property="datePublished">
												<?= htmlSpecialChars($translation['datePublished']) ?>
											</time>
										</td>
									<?php else: ?>
										<td></td>
									<?php endif; // ($translation) ?>
								<?php endif; // (IS_WORKTRANSLATION_DATEPUBLISHED_VISIBLE) ?>
								<?php if (IS_DIRECTOR_VISIBLE): ?>
									<?php if ($movie['director']): ?>
										<?php if ($movie['director']['name']): ?>
											<td
												property="director"
												typeof="<?= htmlSpecialChars($movie['director']['@type']) ?>"
												resource="<?= htmlSpecialChars($movie['director']['@id']) ?>"
											>
												<span property="name"><?= htmlSpecialChars($movie['director']['name']) ?></span>
											</td>
										<?php else: ?>
											<td>
												<ul>
													<?php foreach ($movie['director'] as $director): ?>
														<li
															property="director"
															typeof="<?= htmlSpecialChars($director['@type']) ?>"
															resource="<?= htmlSpecialChars($director['@id']) ?>"
														>
															<span property="name"><?= htmlSpecialChars($director['name']) ?></span>
														</li>
													<?php endforeach; ?>
												</ul>
											</td>
										<?php endif; ?>
									<?php endif; ?>
								<?php endif; // (IS_DIRECTOR_VISIBLE) ?>
								<?php if (IS_AUTHOR_VISIBLE): ?>
									<?php if ($movie['author']): ?>
										<td>
											<dl>
												<?php if ($movie['contributor']): ?>
													<div>
														<dt>story by</dt>
														<?php if ($movie['contributor']['name']): ?>
															<dd
																property="contributor"
																typeof="<?= htmlSpecialChars($movie['contributor']['@type']) ?>"
																resource="<?= htmlSpecialChars($movie['contributor']['@id']) ?>"
															>
																<span property="name"><?= htmlSpecialChars($movie['contributor']['name']) ?></span>
															</dd>
														<?php else: ?>
															<dd>
																<ul>
																	<?php foreach ($movie['contributor'] as $contributor): ?>
																		<li
																			property="contributor"
																			typeof="<?= htmlSpecialChars($contributor['@type']) ?>"
																			resource="<?= htmlSpecialChars($contributor['@id']) ?>"
																		>
																			<span property="name"><?= htmlSpecialChars($contributor['name']) ?></span>
																		</li>
																	<?php endforeach; ?>
																</ul>
															</dd>
														<?php endif; // ($movie['contributor']['name']) ?>
													</div>
												<?php endif; // ($movie['contributor'])?>
												<div>
													<dt>
														<?php if ($movie['contributor']): ?>
															screenplay by
														<?php else: ?>
															<span class="visually-hidden">written by</span>
														<?php endif; ?>
													</dt>
													<?php if ($movie['author']['name']): ?>
														<dd
															property="author"
															typeof="<?= htmlSpecialChars($movie['author']['@type']) ?>"
															resource="<?= htmlSpecialChars($movie['author']['@id']) ?>"
														>
															<span property="name"><?= htmlSpecialChars($movie['author']['name']) ?></span>
														</dd>
													<?php else: ?>
														<dd>
															<ul>
																<?php foreach ($movie['author'] as $author): ?>
																	<li
																		property="author"
																		typeof="<?= htmlSpecialChars($author['@type']) ?>"
																		resource="<?= htmlSpecialChars($author['@id']) ?>"
																	>
																		<span property="name"><?= htmlSpecialChars($author['name']) ?></span>
																	</li>
																<?php endforeach; ?>
															</ul>
														</dd>
													<?php endif; // ($movie['author']['name']) ?>
												</div>
												<?php if ($movie['isBasedOn'] && $movie['isBasedOn']['author']): ?>
													<div property="isBasedOn" typeof="<?= htmlSpecialChars($movie['isBasedOn']['@type']) ?>">
														<dt>based on material by</dt>
														<?php if ($movie['isBasedOn']['author']['name']): ?>
															<dd
																property="author"
																typeof="<?= htmlSpecialChars($movie['isBasedOn']['author']['@type']) ?>"
																resource="<?= htmlSpecialChars($movie['isBasedOn']['author']['@id']) ?>"
															>
																<span property="name"><?= htmlSpecialChars($movie['isBasedOn']['author']['name']) ?></span>
															</dd>
														<?php else: ?>
															<dd>
																<ul>
																	<?php foreach ($movie['isBasedOn']['author'] as $author): ?>
																		<li
																			property="author"
																			typeof="<?= htmlSpecialChars($author['@type']) ?>"
																			resource="<?= htmlSpecialChars($author['@id']) ?>"
																		>
																			<span property="name"><?= htmlSpecialChars($author['name']) ?></span>
																		</li>
																	<?php endforeach; ?>
																</ul>
															</dd>
														<?php endif; // ($movie['isBasedOn']['author']['name']): ?>
													</div>
												<?php endif; // ($movie['isBasedOn'] && $movie['isBasedOn']['author']) ?>
											</dl>
										</td>
									<?php else: ?>
										<td></td>
									<?php endif; // ($movie['author']) ?>
								<?php endif; // (IS_AUTHOR_VISIBLE) ?>
								<?php if ($movie['description'] || $movie['abstract'] || $movie['subjectOf']): ?>
									<?php
										$hasPlot = ($movie['description'] || $movie['abstract']);
										if ($hasPlot) {
											$plotType = ($movie['description']) ? 'description' : 'abstract';
											if ($movie[$plotType]['@value']) {
												$plotValue = $movie[$plotType]['@value'];
												$plotLang = $movie[$plotType]['@language'];
											}
											elseif (is_array($movie[$plotType])) {
												$plotArray = array_filter($movie[$plotType], function ($entry) {
													return $entry['@language'] == PREFERRED_LANG;
												});
												if (!count($plotArray)) {
													$plotArray = $movie[$plotType];
												}
												$firstKey = array_key_first($plotArray);
												$plotValue = $plotArray[$firstKey]['@value'];
												$plotLang = $plotArray[$firstKey]['@language'];
											}
										}
									?>
									<td>
										<details lang="<?= htmlSpecialChars($plotLang) ?>">
											<summary aria-describedby="<?= htmlSpecialChars($movie['@identifier']) ?><?= ($plotLang == 'de' && $translation) ? 'de' : '' ?>">
												<?php if ($hasPlot): ?>
													<?php if ($plotLang == 'de'): ?>
														Handlung
													<?php else: ?>
														Plot
													<?php endif; ?>
												<?php else: ?>
													Links
												<?php endif; ?>
											</summary>
											<?php if ($hasPlot): ?>
												<p property="<?= htmlSpecialChars($plotType) ?>">
													<?= htmlSpecialChars($plotValue) ?>
												</p>
											<?php endif; ?>
											<?php if ($movie['subjectOf']): ?>
												<p>
													<?php if ($plotLang == 'de'): ?>
														siehe auch:
													<?php else: ?>
														see also:
													<?php endif; ?>
													<?php if ($movie['subjectOf']['url']): ?>
														<span property="subjectOf" typeof="Webpage">
															<a
																property="url"
																href="<?= htmlSpecialChars($movie['subjectOf']['url']) ?>"
															>
																<?= htmlSpecialChars($movie['subjectOf']['publisher']['name']) ?>
																(<?= htmlSpecialChars($movie['subjectOf']['inLanguage']) ?>)
															</a>
														</span>
													<?php else: ?>
														<?php foreach ($movie['subjectOf'] as $index => $source): ?>
															<?php if ($index): ?>
																&amp;
															<?php endif; ?>
															<span property="subjectOf" typeof="Webpage">
																<a
																	property="url"
																	href="<?= htmlSpecialChars($source['url']) ?>"
																>
																	<?= htmlSpecialChars($source['publisher']['name']) ?>
																	(<?= htmlSpecialChars($source['inLanguage']) ?>)
																</a>
															</span>
														<?php endforeach; ?>
													<?php endif; ?>
												</p>
											<?php endif; // ($movie['subjectOf']) ?>
										</details>
									</td>
								<?php else: ?>
									<td></td>
								<?php endif; // ($movie['description'] || $movie['abstract'] || $movie['subjectOf']) ?>
								<?php if ($movie['review']): ?>
									<?php if ($movie['review']['video']): ?>
										<td property="review" typeof="Review">
											<details lang="en" name="review-season-<?= htmlSpecialChars($data['name']) ?>">
												<summary
													aria-description="season <?= htmlSpecialChars($data['name']) ?>"
													<?php if ($movie['review']['name'] || $movie['review']['datePublished']): ?>
														title="<?= htmlSpecialChars($movie['review']['name']) ?> <?= htmlSpecialChars($movie['review']['datePublished']) ?>"
													<?php endif; ?>
												>
													<?php if ($movie['review']['creator']): ?>
														<?php if ($movie['review']['creator']['name']): ?>
															<span property="creator" typeof="<?= htmlSpecialChars($movie['review']['creator']['@type']) ?>">
																<span class="visually-hidden" property="name">
																	<?= htmlSpecialChars($movie['review']['creator']['name']) ?>
																</span>
																<abbr aria-hidden="true"><?= htmlSpecialChars(initial($movie['review']['creator']['name'])) ?></abbr>
															</span>
														<?php elseif (is_array($movie['review']['creator'])): ?>
															<?php foreach ($movie['review']['creator'] as $creator): ?>
																<span property="creator" typeof="<?= htmlSpecialChars($creator['@type']) ?>">
																	<span class="visually-hidden" property="name">
																		<?= htmlSpecialChars($creator['name']) ?>
																	</span>
																	<abbr aria-hidden="true"><?= htmlSpecialChars(initial($creator['name'])) ?></abbr>
																</span>
															<?php endforeach; ?>
														<?php endif; // (is_array($movie['review']['creator'])) ?>
													<?php endif; // ($movie['review']['creator']) ?>
													<?php if ($movie['review']['inLanguage'] != 'en'): ?>
														<span class="review-lang">(<?= htmlSpecialChars($movie['review']['inLanguage']) ?>)</span>
													<?php endif; ?>
												</summary>
												<div>
													<div property="video" typeof="VideoObject" hidden="">
														<meta
															property="embedUrl"
															content="<?= htmlSpecialChars($movie['review']['video']['embedUrl']) ?>"
														/>
													</div>
													<iframe
														allowfullscreen=""
														aria-label="<?= htmlSpecialChars($movie['review']['name']) ?>"
														aria-description="season <?= htmlSpecialChars($data['name']) ?>"
													>
													</iframe>
													<?php if ($movie['review']['name'] || $movie['review']['datePublished'] || ($movie['review']['reviewRating'] && $movie['review']['reviewRating']['ratingValue'])): ?>
														<p>
															<?php if ($movie['review']['name']): ?>
																<span property="name"><?= htmlSpecialChars($movie['review']['name']) ?></span>
															<?php endif; ?>
															<?php if ($movie['review']['datePublished']): ?>
																<time
																	property="datePublished"
																	<?php if ($movie['review']['datePublished'] > date_format(date_create('- 2 days'), 'Y-m-d')): ?>
																		class="new"
																	<?php endif; ?>
																>
																	<?= htmlSpecialChars($movie['review']['datePublished']) ?>
																</time>
															<?php endif; ?>
															<?php if ($movie['review']['reviewRating'] && $movie['review']['reviewRating']['ratingValue']): ?>
																<span property="reviewRating" typeof="<?= htmlSpecialChars($movie['review']['reviewRating']['@type']) ?>">
																	rating:
																	<?php if ($movie['review']['reviewRating']['bestRating']): ?>
																		<span property="ratingValue"><?=
																			htmlSpecialChars($movie['review']['reviewRating']['ratingValue'])
																		?></span>/<span property="bestRating"><?=
																			htmlSpecialChars($movie['review']['reviewRating']['bestRating'])
																		?></span>
																	<?php else: ?>
																		<span property="ratingValue"><?= htmlSpecialChars($movie['review']['reviewRating']['ratingValue']) ?></span>
																	<?php endif; ?>
																</span>
															<?php endif; // ($movie['review']['reviewRating'] && $movie['review']['reviewRating']['ratingValue']) ?>
														</p>
													<?php endif; // ($movie['review']['name'] || $movie['review']['datePublished'] || ($movie['review']['reviewRating'] && $movie['review']['reviewRating']['ratingValue'])) ?>
												</div>
											</details>
										</td>
									<?php else: // ($movie['review']['video']) ?>
										<td>
											<ul>
												<?php foreach ($movie['review'] as $review): ?>
													<?php if ($review['video']): ?>
														<li property="review" typeof="Review">
															<details lang="en" name="review-season-<?= htmlSpecialChars($data['name']) ?>">
																<summary
																	aria-description="season <?= htmlSpecialChars($data['name']) ?>"
																	<?php if ($review['name'] || $review['datePublished']): ?>
																		title="<?= htmlSpecialChars($review['name']) ?> <?= htmlSpecialChars($review['datePublished']) ?>"
																	<?php endif; ?>
																>
																	<?php if ($review['creator']): ?>
																		<?php if ($review['creator']['name']): ?>
																			<span property="creator" typeof="<?= htmlSpecialChars($review['creator']['@type']) ?>">
																				<span class="visually-hidden" property="name">
																					<?= htmlSpecialChars($review['creator']['name']) ?>
																				</span>
																				<abbr aria-hidden="true"><?= htmlSpecialChars(initial($review['creator']['name'])) ?></abbr>
																			</span>
																		<?php elseif (is_array($review['creator'])): ?>
																			<?php foreach ($review['creator'] as $creator): ?>
																				<span property="creator" typeof="<?= htmlSpecialChars($creator['@type']) ?>">
																					<span class="visually-hidden" property="name">
																						<?= htmlSpecialChars($creator['name']) ?>
																					</span>
																					<abbr aria-hidden="true"><?= htmlSpecialChars(initial($creator['name'])) ?></abbr>
																				</span>
																			<?php endforeach; ?>
																		<?php endif; // (is_array($review['creator'])) ?>
																	<?php endif; // ($review['creator']) ?>
																	<?php if ($review['inLanguage'] != 'en'): ?>
																		<span class="review-lang">(<?= htmlSpecialChars($review['inLanguage']) ?>)</span>
																	<?php endif; ?>
																</summary>
																<div>
																	<div property="video" typeof="VideoObject" hidden="">
																		<meta
																			property="embedUrl"
																			content="<?= htmlSpecialChars($review['video']['embedUrl']) ?>"
																		/>
																	</div>
																	<iframe
																		allowfullscreen=""
																		aria-label="<?= htmlSpecialChars($review['name']) ?>"
																		aria-description="season <?= htmlSpecialChars($data['name']) ?>"
																	>
																	</iframe>
																	<?php if ($review['name'] || $review['datePublished'] || ($review['reviewRating'] && $review['reviewRating']['ratingValue'])): ?>
																		<p>
																			<?php if ($review['name']): ?>
																				<span property="name"><?= htmlSpecialChars($review['name']) ?></span>
																			<?php endif; ?>
																			<?php if ($review['datePublished']): ?>
																				<time
																					property="datePublished"
																					<?php if ($review['datePublished'] > date_format(date_create('- 2 days'), 'Y-m-d')): ?>
																						class="new"
																					<?php endif; ?>
																				>
																					<?= htmlSpecialChars($review['datePublished']) ?>
																				</time>
																			<?php endif; ?>
																			<?php if ($review['reviewRating'] && $review['reviewRating']['ratingValue']): ?>
																				<span property="reviewRating" typeof="<?= htmlSpecialChars($review['reviewRating']['@type']) ?>">
																					rating:
																					<?php if ($review['reviewRating']['bestRating']): ?>
																						<span property="ratingValue"><?=
																							htmlSpecialChars($review['reviewRating']['ratingValue'])
																						?></span>/<span property="bestRating"><?=
																							htmlSpecialChars($review['reviewRating']['bestRating'])
																						?></span>
																					<?php else: ?>
																						<span property="ratingValue"><?= htmlSpecialChars($review['reviewRating']['ratingValue']) ?></span>
																					<?php endif; ?>
																				</span>
																			<?php endif; // ($review['reviewRating'] && $review['reviewRating']['ratingValue']) ?>
																		</p>
																	<?php endif; // ($review['name'] || $review['datePublished'] || ($review['reviewRating'] && $review['reviewRating']['ratingValue'])) ?>
																</div>
															</details>
														</li>
													<?php endif; // ($review['video']) ?>
												<?php endforeach; // ($movie['review'] as $review) ?>
											</ul>
										</td>
									<?php endif; // ($movie['review']['video']) ?>
								<?php else: // ($movie['review']) ?>
									<td></td>
								<?php endif; // ($movie['review']) ?>
							</tr>
						<?php endforeach; // ($era['hasPart'] as $movie ?>
						<?php if ($era['review']): ?>
							<tr lang="en">
								<th colspan="<?= htmlSpecialChars($columnsBeforeReview) ?>">
									<span class="visually-hidden"><?= htmlSpecialChars($era['name']) ?> films</span>
								</th>
								<?php if ($era['review']['video']): ?>
									<td property="review" typeof="Review">
										<details lang="en" name="review-season-<?= htmlSpecialChars($data['name']) ?>">
											<summary
												aria-description="season <?= htmlSpecialChars($data['name']) ?>"
												<?php if ($era['review']['name'] || $era['review']['datePublished']): ?>
													title="<?= htmlSpecialChars($era['review']['name']) ?> <?= htmlSpecialChars($era['review']['datePublished']) ?>"
												<?php endif; ?>
											>
												<?php if ($era['review']['creator']): ?>
													<?php if ($era['review']['creator']['name']): ?>
														<span property="creator" typeof="<?= htmlSpecialChars($era['review']['creator']['@type']) ?>">
															<span class="visually-hidden" property="name">
																<?= htmlSpecialChars($era['review']['creator']['name']) ?>
															</span>
															<abbr aria-hidden="true"><?= htmlSpecialChars(initial($era['review']['creator']['name'])) ?></abbr>
														</span>
													<?php elseif (is_array($era['review']['creator'])): ?>
														<?php foreach ($era['review']['creator'] as $creator): ?>
															<span property="creator" typeof="<?= htmlSpecialChars($creator['@type']) ?>">
																<span class="visually-hidden" property="name">
																	<?= htmlSpecialChars($creator['name']) ?>
																</span>
																<abbr aria-hidden="true"><?= htmlSpecialChars(initial($creator['name'])) ?></abbr>
															</span>
														<?php endforeach; ?>
													<?php endif; // (is_array($era['review']['creator'])) ?>
												<?php endif; // ($era['review']['creator']) ?>
												<?php if ($era['review']['inLanguage'] != 'en'): ?>
													<span class="review-lang">(<?= htmlSpecialChars($era['review']['inLanguage']) ?>)</span>
												<?php endif; ?>
											</summary>
											<div>
												<div property="video" typeof="VideoObject" hidden="">
													<meta
														property="embedUrl"
														content="<?= htmlSpecialChars($era['review']['video']['embedUrl']) ?>"
													/>
												</div>
												<iframe
													allowfullscreen=""
													aria-label="<?= htmlSpecialChars($era['review']['name']) ?>"
													aria-description="season <?= htmlSpecialChars($data['name']) ?>"
												>
												</iframe>
												<?php if ($era['review']['name'] || $era['review']['datePublished'] || ($era['review']['reviewRating'] && $era['review']['reviewRating']['ratingValue'])): ?>
													<p>
														<?php if ($era['review']['name']): ?>
															<span property="name"><?= htmlSpecialChars($era['review']['name']) ?></span>
														<?php endif; ?>
														<?php if ($era['review']['datePublished']): ?>
															<time
																property="datePublished"
																<?php if ($era['review']['datePublished'] > date_format(date_create('- 2 days'), 'Y-m-d')): ?>
																	class="new"
																<?php endif; ?>
															>
																<?= htmlSpecialChars($era['review']['datePublished']) ?>
															</time>
														<?php endif; ?>
														<?php if ($era['review']['reviewRating'] && $era['review']['reviewRating']['ratingValue']): ?>
															<span property="reviewRating" typeof="<?= htmlSpecialChars($era['review']['reviewRating']['@type']) ?>">
																rating:
																<?php if ($era['review']['reviewRating']['bestRating']): ?>
																	<span property="ratingValue"><?=
																		htmlSpecialChars($era['review']['reviewRating']['ratingValue'])
																	?></span>/<span property="bestRating"><?=
																		htmlSpecialChars($era['review']['reviewRating']['bestRating'])
																	?></span>
																<?php else: ?>
																	<span property="ratingValue"><?= htmlSpecialChars($era['review']['reviewRating']['ratingValue']) ?></span>
																<?php endif; ?>
															</span>
														<?php endif; // ($era['review']['reviewRating'] && $era['review']['reviewRating']['ratingValue']) ?>
													</p>
												<?php endif; // ($era['review']['name'] || $era['review']['datePublished'] || ($era['review']['reviewRating'] && $era['review']['reviewRating']['ratingValue'])) ?>
											</div>
										</details>
									</td>
								<?php else: // ($era['review']['video']) ?>
									<td>
										<ul>
											<?php foreach ($era['review'] as $review): ?>
												<?php if ($review['video']): ?>
													<li property="review" typeof="Review">
														<details lang="en" name="review-season-<?= htmlSpecialChars($data['name']) ?>">
															<summary
																aria-description="season <?= htmlSpecialChars($data['name']) ?>"
																<?php if ($review['name'] || $review['datePublished']): ?>
																	title="<?= htmlSpecialChars($review['name']) ?> <?= htmlSpecialChars($review['datePublished']) ?>"
																<?php endif; ?>
															>
																<?php if ($review['creator']): ?>
																	<?php if ($review['creator']['name']): ?>
																		<span property="creator" typeof="<?= htmlSpecialChars($review['creator']['@type']) ?>">
																			<span class="visually-hidden" property="name">
																				<?= htmlSpecialChars($review['creator']['name']) ?>
																			</span>
																			<abbr aria-hidden="true"><?= htmlSpecialChars(initial($review['creator']['name'])) ?></abbr>
																		</span>
																	<?php elseif (is_array($review['creator'])): ?>
																		<?php foreach ($review['creator'] as $creator): ?>
																			<span property="creator" typeof="<?= htmlSpecialChars($creator['@type']) ?>">
																				<span class="visually-hidden" property="name">
																					<?= htmlSpecialChars($creator['name']) ?>
																				</span>
																				<abbr aria-hidden="true"><?= htmlSpecialChars(initial($creator['name'])) ?></abbr>
																			</span>
																		<?php endforeach; ?>
																	<?php endif; // (is_array($review['creator'])) ?>
																<?php endif; // ($review['creator']) ?>
																<?php if ($review['inLanguage'] != 'en'): ?>
																	<span class="review-lang">(<?= htmlSpecialChars($review['inLanguage']) ?>)</span>
																<?php endif; ?>
															</summary>
															<div>
																<div property="video" typeof="VideoObject" hidden="">
																	<meta
																		property="embedUrl"
																		content="<?= htmlSpecialChars($review['video']['embedUrl']) ?>"
																	/>
																</div>
																<iframe
																	allowfullscreen=""
																	aria-label="<?= htmlSpecialChars($review['name']) ?>"
																	aria-description="season <?= htmlSpecialChars($data['name']) ?>"
																>
																</iframe>
																<?php if ($review['name'] || $review['datePublished'] || ($review['reviewRating'] && $review['reviewRating']['ratingValue'])): ?>
																	<p>
																		<?php if ($review['name']): ?>
																			<span property="name"><?= htmlSpecialChars($review['name']) ?></span>
																		<?php endif; ?>
																		<?php if ($review['datePublished']): ?>
																			<time
																				property="datePublished"
																				<?php if ($review['datePublished'] > date_format(date_create('- 2 days'), 'Y-m-d')): ?>
																					class="new"
																				<?php endif; ?>
																			>
																				<?= htmlSpecialChars($review['datePublished']) ?>
																			</time>
																		<?php endif; ?>
																		<?php if ($review['reviewRating'] && $review['reviewRating']['ratingValue']): ?>
																			<span property="reviewRating" typeof="<?= htmlSpecialChars($review['reviewRating']['@type']) ?>">
																				rating:
																				<?php if ($review['reviewRating']['bestRating']): ?>
																					<span property="ratingValue"><?=
																						htmlSpecialChars($review['reviewRating']['ratingValue'])
																					?></span>/<span property="bestRating"><?=
																						htmlSpecialChars($review['reviewRating']['bestRating'])
																					?></span>
																				<?php else: ?>
																					<span property="ratingValue"><?= htmlSpecialChars($review['reviewRating']['ratingValue']) ?></span>
																				<?php endif; ?>
																			</span>
																		<?php endif; // ($review['reviewRating'] && $review['reviewRating']['ratingValue']) ?>
																	</p>
																<?php endif; // ($review['name'] || $review['datePublished'] || ($review['reviewRating'] && $review['reviewRating']['ratingValue'])) ?>
															</div>
														</details>
													</li>
												<?php endif; // ($review['video']) ?>
											<?php endforeach; // ($era['review'] as $review) ?>
										</ul>
									</td>
								<?php endif; // ($era['review']['video']) ?>
							</tr>
						<?php endif; // ($era['review']) ?>
					</tbody>
				<?php endforeach; // ($data['hasPart'] as $era) ?>
			</table>
		</main>
		<footer>
			<a href="../privacy">
				<span lang="en">Privacy</span>/<span lang="de">Datenschutz</span>
			</a>
			– Data source:
				<?php if ($data['subjectOf']): ?>
					<?php foreach ($data['subjectOf'] as $index => $source): ?>
						<?php if ($index): ?>
							&amp;
						<? endif; ?>
						<cite property="subjectOf" typeof="Webpage">
							<a
								property="url"
								href="<?= htmlSpecialChars($source['url']) ?>"
							>
								<?= htmlSpecialChars($source['publisher']['name']) ?>
								(<?= htmlSpecialChars($source['inLanguage']) ?>)
							</a>
						</cite>
					<?php endforeach; ?>
				<?php else: ?>
					<cite>Wikipedia</cite>
				<?php endif; ?>
		</footer>
		<script>
			<?php readfile(SCRIPT); ?>
		</script>
	</body>
</html>
