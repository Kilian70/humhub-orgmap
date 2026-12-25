<?php

use humhub\modules\orgmap\components\ActiveForm;
use humhub\helpers\Html;
use yii\helpers\ArrayHelper;
use humhub\modules\orgmap\models\Node;
use humhub\modules\orgmap\models\Organ;
use humhub\modules\orgmap\models\Connection;
use humhub\modules\orgmap\assets\OrgMapAdminAsset;
use humhub\modules\orgmap\widgets\IconPickerWidget;
use humhub\modules\orgmap\helpers\ActionButtonHelper;


/** @var $model */

OrgMapAdminAsset::register($this);
$assetOptions = array_values(array_filter(
    \humhub\modules\orgmap\models\Asset::find()->andWhere(['deleted_at' => null])->orderBy(['title' => SORT_ASC])->all(),
    static fn($asset) => $asset->canView()
));

$this->title = Yii::t('OrgmapModule.base', 'ORG. Kreis');
?>

<div class="container">

    <h1><?= Html::encode($this->title) ?></h1>

<p>

	<?= ActionButtonHelper::back(
		['/orgmap/admin/index']
	) ?>

</p>

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->errorSummary($model, [
		'class' => 'alert alert-danger',
		'role' => 'alert',
	]) ?>

    <?= $form->field($model, 'space_id')
        ->hiddenInput()
        ->label(false) ?>

	<?= $form->field($model, 'title')->textInput() ?>

	<?= $form->field($model, 'subtitle')->textInput() ?>
	
	<?= IconPickerWidget::widget([
		'model' => $model,
		'attribute' => 'icon_class',
	]) ?>

		<label class="control-label" for="node-content">
		Inhalt
	</label>
	
	<div class="orgmap-content-tools">
	
<button
	type="button"
	class="btn btn-light btn-sm orgmap-insert-tag"
	data-tag="<h3></h3>"
>
	H3
</button>

<button
	type="button"
	class="btn btn-light btn-sm orgmap-insert-tag"
	data-tag="<p></p>"
>
	Text
</button>

<button
	type="button"
	class="btn btn-light btn-sm orgmap-insert-tag"
	data-tag="<strong></strong>"
>
	Fett
</button>

<button
	type="button"
	class="btn btn-light btn-sm orgmap-insert-tag"
	data-tag="<ul>\n<li></li>\n</ul>"
>
	Liste
</button>
	
	</div>
	
	<?= Html::activeTextarea(
		$model,
		'content',
		[
			'class' => 'form-control',
			'rows' => 6,
			'id' => 'node-content'
		]
	) ?>
	
	<?= $form->field($model, 'organ_id')->dropDownList(
	
		ArrayHelper::map(
			Organ::find()->all(),
			'id',
			'name'
		),
	
		[
			'prompt' => Yii::t(
				'OrgmapModule.base',
				'- Kein Organ -'
			)
		]
	
	) ?>
	
	<hr>
	
	<h2 class="h3">
		<?= Yii::t(
			'OrgmapModule.base',
			'Darstellung'
		) ?>
	</h2>
	
		<?= $form->field($model, 'display_mode')->dropDownList([
		
			'color' => Yii::t(
				'OrgmapModule.base',
				'Nur Farbe'
			),
		
			'image' => Yii::t(
				'OrgmapModule.base',
				'Nur Bild'
			),
		
			'mixed' => Yii::t(
				'OrgmapModule.base',
				'Bild + Farbe'
			),
		
			'none' => Yii::t(
				'OrgmapModule.base',
				'Kein Hintergrund'
			),
		
		]) ?>
		
		<?= $form->field($model, 'background_size')
			->label(
				Yii::t(
					'OrgmapModule.base',
					'Bildanpassung'
				)
			)
			->dropDownList(
				$model::getBackgroundSizeOptions()
			) ?>
		
		<?= $form->field($model, 'shape')->dropDownList(
		Node::getShapeOptions()
	) ?>
	
	<?= $form->field($model, 'color')->input(
		'color',
		[
			'class' => 'form-control'
		]
	) ?>
	
	<?= $form->field($model, 'border_color')->input(
		'color',
		[
			'class' => 'form-control'
		]
	) ?>
	
	<?= $form->field($model, 'border_width')->dropDownList([
		0 => '0 px',
		1 => '1 px',
		2 => '2 px',
		3 => '3 px',
		4 => '4 px',
		5 => '5 px',
	]) ?>
	
	<?= $form->field($model, 'image_source')->dropDownList([

		'none' => Yii::t(
			'OrgmapModule.base',
			'Keine'
		),
	
		'space' => Yii::t(
			'OrgmapModule.base',
			'Spacebild'
		),
	
		'custom' => Yii::t(
			'OrgmapModule.base',
			'Bild URL'
		),
	
		'asset' => Yii::t(
			'OrgmapModule.base',
			'ORG Asset'
		),
	
	]) ?>
	
	<?= $form->field($model, 'link_type')->dropDownList([
	
		'' => Yii::t(
			'OrgmapModule.base',
			'Kein Link'
		),
	
		'space_home' => Yii::t(
			'OrgmapModule.base',
			'Space-Startseite'
		),
	
		'space_about' => Yii::t(
			'OrgmapModule.base',
			'Space-About-Seite'
		),
	
		'external' => Yii::t(
			'OrgmapModule.base',
			'Externer Link'
		),
	
	]) ?>
	
	<?= $form->field($model, 'url')->textInput() ?>


	<div class="orgmap-asset-field">

		<?= $form->field($model, 'asset_id')
			->dropDownList(
	
				ArrayHelper::map(
	
					$assetOptions,
	
					'id',
	
					'title'
				),
	
				[
					'prompt' => Yii::t(
						'OrgmapModule.base',
						'Kein Asset'
					),
				
					'options' => array_reduce(
				
						$assetOptions,
				
						function ($carry, $asset) {
				
							$carry[$asset->id] = [
				
								'data-image' =>
									$asset->getImageUrl()
							];
				
							return $carry;
						},
				
						[]
					),
				]
			) ?>
			
		<div class="orgmap-asset-preview">
	
		</div>
	
	</div>	
	
	<div class="orgmap-custom-image-field">
	
		<?= $form->field($model, 'custom_image')
			->textInput(['aria-describedby' => 'orgmap-image-load-status']) ?>
        <?php if (!$model->isNewRecord && $model->is_background): ?>
            <?= Html::button(Html::encode(Yii::t('OrgmapModule.base', 'Bild prüfen')), [
                'id' => 'orgmap-check-background', 'type' => 'button', 'class' => 'btn btn-light btn-sm',
            ]) ?>
            <?= Html::button(Html::encode(Yii::t('OrgmapModule.base', 'Vorgeschlagene Grösse übernehmen')), [
                'id' => 'orgmap-apply-background-size', 'type' => 'button', 'class' => 'btn btn-light btn-sm', 'hidden' => true,
            ]) ?>
        <?php endif; ?>
	
	</div>	

    <p id="orgmap-image-load-status" role="status"
       data-loading="<?= Html::encode(Yii::t('OrgmapModule.base', 'Bildgrösse wird ermittelt …')) ?>"
       data-error="<?= Html::encode(Yii::t('OrgmapModule.base', 'Das Bild konnte nicht geladen werden. Prüfe den Link oder gib Breite und Höhe unter «Erweitert» manuell ein.')) ?>"
       data-preview="<?= Html::encode(Yii::t('OrgmapModule.base', 'Bild: {width} × {height} Pixel. Seitenverhältnis: {ratio}. Vorgeschlagene Grösse: {fitWidth} × {fitHeight} Pixel.')) ?>"
       data-applied="<?= Html::encode(Yii::t('OrgmapModule.base', 'Grösse ins Formular übernommen. Mit «Speichern» bestätigen.')) ?>"></p>

	<div id="orgmap-image-warning" class="alert alert-warning" role="status" hidden>
    <?= Html::encode(Yii::t('OrgmapModule.base', 'Ein Bild ist ausgewählt, wird bei dieser Darstellung aber nicht angezeigt.')) ?>
    <?= Html::button(Html::encode(Yii::t('OrgmapModule.base', 'Ausgewähltes Bild anzeigen')), ['type' => 'button', 'id' => 'orgmap-show-image', 'class' => 'btn btn-light btn-sm']) ?>
</div>

	<div class="orgmap-color-opacity-field">
		<?= $form->field($model, 'color_opacity')->input('number', [
			'min' => 0,
			'max' => 100,
			'step' => 1,
		]) ?>
	</div>

	<div class="orgmap-image-opacity-field">
		<?= $form->field($model, 'image_opacity')->input('number', [
			'min' => 0,
			'max' => 100,
			'step' => 1,
		]) ?>
	</div>
		
	
	<hr>
	
	<h2 class="h3">
		<?= Yii::t(
			'OrgmapModule.base',
			'Verbindungen'
		) ?>
	</h2>
		
		
	<?= $form->field($model, 'connectionIds')
		->label(Yii::t('OrgmapModule.base', 'Verbindungen auswählen'))
		->dropDownList(
			ArrayHelper::map(
	
				\humhub\modules\orgmap\helpers\AccessHelper::nodeQuery()
					->andWhere(['!=', 'id', $model->id])
					->orderBy('title')
					->all(),
	
				'id',
				'title'
			),
	
			['multiple' => true, 'size' => 6, 'data-ui-picker' => null]
	) ?>
	
	<?php

	$allConnections = \humhub\modules\orgmap\helpers\AccessHelper::connectionQuery()
		->andWhere([
			'or',
			['from_node_id' => $model->id],
			['to_node_id' => $model->id],
		])
		->all();
	
	?>
	
	<?php if (!$model->isNewRecord): ?>

	<div class="table-responsive" tabindex="0" role="region" aria-label="<?= Yii::t('OrgmapModule.base', 'Verbindungen') ?>">
	<table class="table table-bordered">
		<caption class="sr-only"><?= Yii::t('OrgmapModule.base', 'Verbindungen') ?></caption>

		<thead>

			<tr>

				<th scope="col">
					<?= Yii::t(
						'OrgmapModule.base',
						'Ziel'
					) ?>
				</th>
				
				<th scope="col">
					<?= Yii::t(
						'OrgmapModule.base',
						'Typ'
					) ?>
				</th>

				<th scope="col">
					<?= Yii::t(
						'OrgmapModule.base',
						'Farbe'
					) ?>
				</th>

				<th scope="col">
					<?= Yii::t(
						'OrgmapModule.base',
						'Dicke'
					) ?>
				</th>

				<th scope="col">
					<?= Yii::t(
						'OrgmapModule.base',
						'Stil'
					) ?>
				</th>
				
				<th scope="col">
					<?= Yii::t(
						'OrgmapModule.base',
						'Aktionen'
					) ?>
				</th>

			</tr>

		</thead>

		<tbody>

	<?php foreach ($allConnections as $connection): ?>
	
		<tr>
	
			<td>
			<?php
			
			$targetNode = null;
			
			if ($connection->from_node_id == $model->id) {
			
				$targetNode = $connection->toNode;
			}
			
			if ($connection->to_node_id == $model->id) {
			
				$targetNode = $connection->fromNode;
			}
			
			?>
			
			<?= Html::encode(
				$targetNode->title ?? '-'
			) ?>
			</td>	
			<td>

				<?= Html::encode(
			
					Connection::getTypeOptions()[
						$connection->type
					] ?? Yii::t(
						'OrgmapModule.base',
						'Benutzerdefiniert'
					)
			
				) ?>
			
			</td>
				
			<td>
			
				<div
					style="
						display:flex;
						align-items:center;
						gap:10px;
					"
				>
			
					<div
						style="
							width:20px;
							height:20px;
							border-radius:50%;
							background:
								<?= Html::encode(
									$connection->color
								) ?>;
							border:1px solid #999;
						"
					></div>
			
					<span>
						<?= Html::encode(
							$connection->color
						) ?>
					</span>
			
				</div>
			
			</td>
	
			<td>
				<?= Html::encode(
					$connection->width
				) ?>
			</td>
	
			<td>
				<?= Html::encode(
					$connection->style
				) ?>
			</td>
	
			<td class="orgmap-action-buttons">

				<?= ActionButtonHelper::edit(
					[
						'/orgmap/admin/edit-connection',
						'id' => $connection->id
					]
				) ?>
			
			</td>
			
		</tr>
	
	<?php endforeach; ?>

		</tbody>

	</table>
	</div>

<?php endif; ?>

	
	<hr>

	<h2 class="h3">
	<?= Yii::t(
		'OrgmapModule.base',
		'Position und Grösse'
	) ?>
</h2>

<?= $form->field($model, 'is_background')->checkbox() ?>
<div id="orgmap-background-help" class="alert alert-info" hidden>
    <?= Html::encode(Yii::t('OrgmapModule.base', 'Die Position der Hintergrundfläche ist fest. Breite und Höhe kannst du unter «Erweitert» ändern.')) ?>
    <?= Html::a(Html::encode(Yii::t('OrgmapModule.base', 'Zu den Karteneinstellungen')), ['/orgmap/admin/settings']) ?>
</div>
<details id="orgmap-geometry" open>
<summary><?= Html::encode(Yii::t('OrgmapModule.base', 'Erweitert')) ?></summary>
<div class="form-group">

	<button
		type="button"
		id="center-node"
		class="btn btn-light btn-sm"
	>
		<?= Yii::t(
			'OrgmapModule.base',
			'Element in der Karte zentrieren'
		) ?>
	</button>

</div>

<div id="orgmap-position-warning" class="alert alert-warning" role="status" hidden>
    <?= Html::encode(Yii::t('OrgmapModule.base', 'Dieses Element liegt teilweise ausserhalb der Karte. Mit «Element in der Karte zentrieren» wird nur dieses Element verschoben.')) ?>
</div>
<p class="help-block">
    <?= Html::encode(Yii::t('OrgmapModule.base', 'Die Position bezeichnet die Mitte des Elements. Grössen und Positionen werden erst mit «Speichern» übernommen.')) ?>
</p>
<?= $form->field($model, 'pos_x')->label(Yii::t('OrgmapModule.base', 'Mittelpunkt X'))->textInput() ?>

<?= $form->field($model, 'pos_y')->label(Yii::t('OrgmapModule.base', 'Mittelpunkt Y'))->textInput() ?>

<?= $form->field($model, 'radius')->textInput() ?>

<?= $form->field($model, 'width')->label(Yii::t('OrgmapModule.base', 'Breite (Pixel)'))->textInput() ?>

<?= $form->field($model, 'height')->label(Yii::t('OrgmapModule.base', 'Höhe (Pixel)'))->textInput() ?>

<?= Html::checkbox('orgmap_aspect_lock', false, [
    'id' => 'orgmap-aspect-lock',
    'label' => Html::encode(Yii::t('OrgmapModule.base', 'Seitenverhältnis beibehalten')),
]) ?>

<?= $form->field($model, 'sort_order')->textInput() ?>

<?= $form->field($model, 'font_size') ?>    
</details>
    <hr>

	<h2 class="h3">
		<?= Yii::t(
			'OrgmapModule.base',
			'Verhalten'
		) ?>
	</h2>
    
    <?= $form->field($model, 'label_background')->checkbox() ?>
    
	<?= $form->field($model, 'show_label')->checkbox() ?>
	
	<?= $form->field($model, 'show_in_tree')->checkbox() ?>
    
	<?= $form->field($model, 'open_in_new_tab')->checkbox() ?>
	
	<?= $form->field($model, 'visible')->checkbox() ?>

    <br>

	<p>

		<?= ActionButtonHelper::back(
			['/orgmap/admin/index'],
			[
				'style' => 'margin-right:10px;'
			]
		) ?>
	
		<?= Html::submitButton(
	
			Yii::t(
				'OrgmapModule.base',
				'Speichern'
			),
	
			[
				'class' => 'btn btn-success btn-sm',
				'id' => 'orgmap-save-node',
			]
	
		) ?>
	
	</p>
	
    <?php ActiveForm::end(); ?>


<?php

$workspace = \humhub\modules\orgmap\helpers\WorkspaceHelper::getDimensions();
$workspaceWidth = $workspace['width'];
$workspaceHeight = $workspace['height'];

$centerX = round($workspaceWidth / 2);
$centerY = round($workspaceHeight / 2);
$newNode = $model->isNewRecord ? 'true' : 'false';
$spaceImage = \yii\helpers\Json::htmlEncode($model->space
    ? \humhub\modules\orgmap\helpers\SpacePresentationHelper::imageUrl($model->space)
    : null);

$this->registerJs(<<<JS

document
	.querySelectorAll('.orgmap-insert-tag')
	.forEach(button => {

		button.addEventListener(
			'click',
			function ()
			{

				insertContentTag(
					this.dataset.tag
				);

			}
		);

	});

function insertContentTag(tag)
{
	const textarea =
		document.getElementById(
			'node-content'
		);

	if (!textarea) {
		return;
	}

	const start =
		textarea.selectionStart;

	const end =
		textarea.selectionEnd;

	const text =
		textarea.value;

	textarea.value =
		text.substring(0, start)
		+ tag
		+ text.substring(end);

	textarea.focus();

	textarea.selectionStart =
	textarea.selectionEnd =
		start + tag.length;
}

function updateImageSourceFields()
{
	const imageSource =
		document.getElementById(
			'node-image_source'
		);

	if (!imageSource) {
		return;
	}

	const assetField =
		document.querySelector(
			'.orgmap-asset-field'
		);

	const customField =
		document.querySelector(
			'.orgmap-custom-image-field'
		);

	if (assetField) {

		assetField.style.display =
			imageSource.value === 'asset'
				? 'block'
				: 'none';
	}

	if (customField) {

		customField.style.display =
			imageSource.value === 'custom'
				? 'block'
				: 'none';
	}
}

function updateOpacityFields()
{
	const displayMode = document.getElementById('node-display_mode');
	const colorField = document.querySelector('.orgmap-color-opacity-field');
	const imageField = document.querySelector('.orgmap-image-opacity-field');

	if (!displayMode) {
		return;
	}

	if (colorField) {
		colorField.style.display =
			['color', 'mixed'].includes(displayMode.value) ? 'block' : 'none';
	}

	if (imageField) {
		imageField.style.display =
			['image', 'mixed'].includes(displayMode.value) ? 'block' : 'none';
	}
}

const displayModeSelect = document.getElementById('node-display_mode');

if (displayModeSelect) {
	displayModeSelect.addEventListener('change', updateOpacityFields);
	updateOpacityFields();
}

var imageSourceSelect =
	document.getElementById(
		'node-image_source'
	);

if (imageSourceSelect) {

	imageSourceSelect.addEventListener(
		'change',
		updateImageSourceFields
	);

	updateImageSourceFields();
}

function updateAssetPreview()
{
	const assetSelect =
		document.getElementById(
			'node-asset_id'
		);

	const preview =
		document.querySelector(
			'.orgmap-asset-preview'
		);

	if (!assetSelect || !preview) {
		return;
	}

	const selectedOption =
		assetSelect.options[
			assetSelect.selectedIndex
		];

	const imageUrl =
		selectedOption.dataset.image;

	if (!imageUrl) {

		preview.innerHTML = '';

		return;
	}

	preview.replaceChildren();
	const image = document.createElement('img');
	image.src = imageUrl;
	image.alt = '';
	image.style.maxWidth = '250px';
	image.style.borderRadius = '8px';
	image.style.marginTop = '10px';
	preview.appendChild(image);
}

var assetSelect =
	document.getElementById(
		'node-asset_id'
	);

if (assetSelect) {

	assetSelect.addEventListener(
		'change',
		updateAssetPreview
	);

	updateAssetPreview();
}

var centerNodeButton =
	document.getElementById(
		'center-node'
	);

if (centerNodeButton) {

centerNodeButton.addEventListener(
	'click',
	function () {

		document.getElementById(
			'node-pos_x'
		).value = $centerX;

		document.getElementById(
			'node-pos_y'
		).value = $centerY;
		updateFormGuidance();
	}
);
}

const backgroundCheckbox = document.getElementById('node-is_background');
const geometry = document.getElementById('orgmap-geometry');
const initialBackground = backgroundCheckbox.checked;
const nodeField = name => document.getElementById('node-' + name);
let backgroundImageRequest = 0;
let imageLoadTimer;
let lockedRatio = null;
const imageLoadStatus = document.getElementById('orgmap-image-load-status');
const saveNode = document.getElementById('orgmap-save-node');
const aspectLock = document.getElementById('orgmap-aspect-lock');
const checkBackground = document.getElementById('orgmap-check-background');
const applyBackgroundSize = document.getElementById('orgmap-apply-background-size');
let proposedSize = null;
let loadingImageSize = false;

function showImageLoadStatus(status = '') {
    loadingImageSize = status === 'loading';
    saveNode.disabled = loadingImageSize;
    imageLoadStatus.textContent = imageLoadStatus.dataset[status] || '';
    imageLoadStatus.classList.toggle('text-danger', status === 'error');
}

saveNode.form.addEventListener('submit', event => {
    if (loadingImageSize) {
        event.preventDefault();
    }
});

function captureAspectRatio() {
    const width = Number(nodeField('width').value);
    const height = Number(nodeField('height').value);
    lockedRatio = width > 0 && height > 0 ? width / height : null;
}

aspectLock.addEventListener('change', captureAspectRatio);

function updateBackgroundFields() {
    const background = backgroundCheckbox.checked;
    geometry.open = !background || Boolean(geometry.querySelector('.has-error, .is-invalid'));
    centerNodeButton.hidden = background || initialBackground;
    for (const name of ['pos_x', 'pos_y', 'radius']) {
        nodeField(name).readOnly = background || initialBackground;
    }
    updateFormGuidance();
}

function fitNewBackgroundImage(preview = false) {
    preview = preview === true;
    const request = ++backgroundImageRequest;
    clearTimeout(imageLoadTimer);
    showImageLoadStatus();
    clearBackgroundProposal();
    if ((!$newNode && !preview) || !backgroundCheckbox.checked) {
        return;
    }
    const source = nodeField('image_source').value;
    const url = source === 'asset' ? nodeField('asset_id').selectedOptions[0]?.dataset.image
        : source === 'custom' ? nodeField('custom_image').value.trim()
        : source === 'space' ? $spaceImage : null;

    const fitWidth = preview ? Number(nodeField('width').value) || $workspaceWidth : $workspaceWidth;
    const fitHeight = preview ? Number(nodeField('height').value) || $workspaceHeight : $workspaceHeight;
    if (!preview) {
        nodeField('width').value = fitWidth;
        nodeField('height').value = fitHeight;
    }
    if (!url || !(preview ? /^https?:[/][/]/i : /^(https?:|[/])/i).test(url)) {
        if (preview) {
            showImageLoadStatus('error');
        }
        return;
    }
    if (source === 'custom') {
        showImageLoadStatus('loading');
    }
    const stopWaiting = (status = '') => {
        if (request !== backgroundImageRequest) {
            return false;
        }
        ++backgroundImageRequest;
        clearTimeout(imageLoadTimer);
        showImageLoadStatus(status);
        return true;
    };
    const image = new Image();
    image.referrerPolicy = 'no-referrer';
    image.onload = () => {
        if (!image.naturalWidth || !image.naturalHeight) {
            stopWaiting('error');
            return;
        }
        if (!stopWaiting()) {
            return;
        }
        const width = image.naturalWidth;
        const height = image.naturalHeight;
        const scale = Math.min(fitWidth / width, fitHeight / height);
        const size = {
            width: Math.max(20, Math.round(width * scale)),
            height: Math.max(20, Math.round(height * scale)),
        };
        if (preview) {
            let a = width;
            let b = height;
            while (b) {
                [a, b] = [b, a % b];
            }
            const values = {width, height, ratio: (width / a) + ':' + (height / a),
                fitWidth: size.width, fitHeight: size.height};
            imageLoadStatus.textContent = imageLoadStatus.dataset.preview.replace(
                /[{](width|height|ratio|fitWidth|fitHeight)[}]/g, (_, key) => values[key]
            );
            proposedSize = size;
            applyBackgroundSize.hidden = false;
            return;
        }
        nodeField('width').value = size.width;
        nodeField('height').value = size.height;
        captureAspectRatio();
    };
    image.onerror = () => stopWaiting('error');
    if (source === 'custom') {
        imageLoadTimer = setTimeout(() => stopWaiting('error'), 8000);
    }
    image.src = url;
}

function clearBackgroundProposal() {
    proposedSize = null;
    if (applyBackgroundSize) {
        applyBackgroundSize.hidden = true;
    }
}

checkBackground?.addEventListener('click', () => fitNewBackgroundImage(true));
applyBackgroundSize?.addEventListener('click', () => {
    if (!proposedSize) {
        return;
    }
    nodeField('width').value = proposedSize.width;
    nodeField('height').value = proposedSize.height;
    captureAspectRatio();
    geometry.open = true;
    showImageLoadStatus('applied');
    checkBackground.focus();
    clearBackgroundProposal();
    updateFormGuidance();
});
nodeField('custom_image').addEventListener('input', () => {
    if (!$newNode) {
        fitNewBackgroundImage();
    }
});

backgroundCheckbox.addEventListener('change', () => {
    updateBackgroundFields();
    fitNewBackgroundImage();
});
for (const name of ['image_source', 'asset_id', 'custom_image']) {
    nodeField(name).addEventListener('change', fitNewBackgroundImage);
}
for (const name of ['width', 'height']) {
    nodeField(name).addEventListener('input', () => {
        ++backgroundImageRequest;
        clearTimeout(imageLoadTimer);
        clearBackgroundProposal();
        if (loadingImageSize) {
            showImageLoadStatus();
        }
        const value = Number(nodeField(name).value);
        if (aspectLock.checked && lockedRatio && Number.isInteger(value) && value > 0) {
            const other = name === 'width' ? 'height' : 'width';
            nodeField(other).value = Math.round(name === 'width' ? value / lockedRatio : value * lockedRatio);
        }
    });
}

// Guidance never changes existing values until the user chooses a correction.
function updateFormGuidance() {
    const field = name => document.getElementById('node-' + name);
    const source = field('image_source').value;
    const hasImage = (source === 'asset' && field('asset_id').value !== '')
        || (source === 'custom' && field('custom_image').value.trim() !== '')
        || (source === 'space' && field('space_id').value !== '');
    document.getElementById('orgmap-image-warning').hidden =
        !hasImage || ['image', 'mixed'].includes(field('display_mode').value);
    document.getElementById('orgmap-background-help').hidden = !field('is_background').checked;
    const x = Number(field('pos_x').value);
    const y = Number(field('pos_y').value);
    const radius = Number(field('radius').value) || 80;
    const width = Number(field('width').value) || radius * 2;
    const height = Number(field('height').value) || radius * 2;
    const clipped = field('pos_x').value.trim() === '' || field('pos_y').value.trim() === ''
        || !Number.isFinite(x) || !Number.isFinite(y)
        || x - width / 2 < 0 || y - height / 2 < 0
        || x + width / 2 > $workspaceWidth || y + height / 2 > $workspaceHeight;
    document.getElementById('orgmap-position-warning').hidden = field('is_background').checked || !clipped;
}

document.getElementById('orgmap-show-image').addEventListener('click', function () {
    document.getElementById('node-display_mode').value = 'image';
    document.getElementById('node-display_mode').dispatchEvent(new Event('change', {bubbles: true}));
});

['display_mode', 'image_source', 'asset_id', 'custom_image', 'pos_x', 'pos_y',
 'width', 'height', 'radius', 'is_background'].forEach(name => {
    const input = document.getElementById('node-' + name);
    input.addEventListener('input', updateFormGuidance);
    input.addEventListener('change', updateFormGuidance);
});
updateBackgroundFields();
fitNewBackgroundImage();

JS);
?>

</div>
