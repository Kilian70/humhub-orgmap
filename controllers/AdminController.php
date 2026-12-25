<?php

namespace humhub\modules\orgmap\controllers;

use Yii;
use humhub\modules\orgmap\helpers\AccessHelper;
use humhub\components\Controller;
use humhub\modules\orgmap\models\Node;
use humhub\modules\orgmap\models\Connection;
use humhub\modules\orgmap\models\SettingsForm;
use humhub\modules\orgmap\models\Organ;
use humhub\modules\orgmap\helpers\WorkspaceHelper;
use humhub\modules\orgmap\permissions\ManageOrgMap;
use humhub\modules\orgmap\services\ConfirmedUninstall;
use yii\web\BadRequestHttpException;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;

class AdminController extends Controller
{
	public function beforeAction($action)
	{
		if (!Yii::$app->user->can(ManageOrgMap::class)) {
			throw new ForbiddenHttpException();
		}

		return parent::beforeAction($action);
	}

	public function behaviors()
	{
		return array_merge(parent::behaviors(), [
			'verbs' => [
				'class' => VerbFilter::class,
				'actions' => [
					'uninstall' => ['POST'],
					'delete' => ['POST'], 'toggle-visible' => ['POST'], 'toggle-lines' => ['POST'],
					'reset-label' => ['POST'], 'save-connection-label' => ['POST'],
					'fit-workspace-to-background' => ['POST'],
				],
			],
		]);
	}

    public function actionUninstall()
    {
        if (!Yii::$app->user->isAdmin()) {
            throw new ForbiddenHttpException();
        }
        $confirmation = Yii::$app->request->post('confirmation');
        if ($confirmation !== ConfirmedUninstall::CONFIRMATION) {
            throw new BadRequestHttpException(Yii::t('OrgmapModule.base', 'Gib zur Bestätigung ORGMAP ein.'));
        }

        ConfirmedUninstall::run($confirmation);
        return $this->redirect(['/admin/module/list']);
    }

    public function actionIndex()
    {

        $model = new SettingsForm();


	/*
	----------------------------------------------------
	Speichern
	----------------------------------------------------
	*/
	
	if (Yii::$app->request->isPost) {
	
		$model->load(Yii::$app->request->post());
	
			if (!$model->save()) {
				return $this->render('index', ['model' => $model, 'spaces' => AccessHelper::visibleSpaces()->all(), 'nodes' => AccessHelper::nodeQuery()->all(), 'organs' => Organ::find()->all()]);
			}
	
		Yii::$app->session->setFlash(
			'success',
			Yii::t(
				'OrgmapModule.base',
				'Gespeichert'
			)
		);
	
		return $this->refresh();
	}

	/*
	----------------------------------------------------
	Daten laden
	----------------------------------------------------
	*/
	
	/*
	----------------------------------------------------
	Spaces
	----------------------------------------------------
	*/
	
	$spaces = AccessHelper::visibleSpaces()
		->orderBy([
			'name' => SORT_ASC
		])
		->all();
	
	/*
	----------------------------------------------------
	Nodes
	----------------------------------------------------
	*/
	
	$nodes = AccessHelper::nodeQuery()
		->orderBy([
			'sort_order' => SORT_ASC,
			'title' => SORT_ASC,
		])
		->all();


	/*
	----------------------------------------------------
	Hauptorgane
	----------------------------------------------------
	*/
	
	$groups = Organ::find()
		->orderBy([
			'sort_order' => SORT_ASC,
			'name' => SORT_ASC,
		])
		->all();
	
	/*
	----------------------------------------------------
	View
	----------------------------------------------------
	*/
	
	return $this->render('index', [
	
		'model' => $model,
	
		'spaces' => $spaces,
	
		'nodes' => $nodes,
	
		'organs' => $groups,
	]);
	
	}
	
	public function actionCreate($space_id = null)
	{
	
		$model = new Node();

	/*
	----------------------------------------------------
	Neue Knoten in der Mitte der Arbeitsfläche anlegen
	----------------------------------------------------

	Die Datenbankvorgabe (0/0) bezeichnet den Mittelpunkt
	des Knotens. Dadurch lag ein neuer Kreis zur Hälfte
	ausserhalb der Karte. Die Formularvorgabe richtet sich
	nun nach der tatsächlich konfigurierten Arbeitsfläche.
	*/
	$workspace = WorkspaceHelper::getDimensions();
	$workspaceWidth = $workspace['width'];
	$workspaceHeight = $workspace['height'];

	$model->pos_x = (int) round($workspaceWidth / 2);
	$model->pos_y = (int) round($workspaceHeight / 2);


	/*
	----------------------------------------------------
	Space automatisch übernehmen
	----------------------------------------------------
	*/
	
	if ($space_id) {
	
		$space = AccessHelper::visibleSpaces()->andWhere(['id' => $space_id])->one();
        if (!$space) { throw new ForbiddenHttpException(); }
	
		if ($space) {
	
			$model->space_id = $space->id;
	
			$model->title = $space->name;
	
			$model->color = '#6ec6ff';
	
			$model->radius = 80;
	
			$model->visible = 1;
		}
	}
	
	if (
		$model->organ_id
		&& empty($model->color)
	) {
	
		$organ = Organ::findOne(
			$model->organ_id
		);
	
		if (
			$organ
			&& !empty($organ->color)
		) {
	
			$model->color =
				$organ->color;
		}
	}
	
	/*
	----------------------------------------------------
	Externe
	----------------------------------------------------
	*/
	
	if (!$space_id) {
	
		$model->is_external = 1;
	
		$model->visible = 1;
	
		$model->display_mode = 'color';
	
		$model->image_source = 'custom';
	
		$model->label_background = 1;
	
		$model->show_label = 1;
	
		$model->radius = 80;
	
		$model->sort_order = 9000;
	
		$model->color = '#6ec6ff';
	}
	
	/*
	----------------------------------------------------
	Speichern
	----------------------------------------------------
	*/
	
	if ($model->load(Yii::$app->request->post())) {

		if ($model->is_background) {
			$width = filter_var($model->width, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: $workspaceWidth;
			$height = filter_var($model->height, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: $workspaceHeight;
			$scale = min(1, $workspaceWidth / $width, $workspaceHeight / $height);
			$model->width = max(Node::MIN_SIZE, (int) round($width * $scale));
			$model->height = max(Node::MIN_SIZE, (int) round($height * $scale));
			$model->pos_x = intdiv($model->width, 2);
			$model->pos_y = intdiv($model->height, 2);
			$model->shape = 'rectangle';
			$model->background_size = 'contain';
		}
	
		if (
			empty($model->color)
			&& $model->organ_id
		) {
	
			$organ = Organ::findOne(
				$model->organ_id
			);
	
			if (
				$organ
				&& !empty($organ->color)
			) {
	
				$model->color =
					$organ->color;
			}
		}
	
		$transaction = Yii::$app->db->beginTransaction();
		try {
			if (!$model->save()) {
				$transaction->rollBack();
				return $this->render('form', ['model' => $model]);
			}
		
			Connection::deleteAll([
				'from_node_id' => $model->id
			]);
		
			if (!empty($model->connectionIds)) {
		
					foreach ($model->connectionIds as $targetId) {
						$targetId = (int) $targetId;
						if ($targetId === (int) $model->id || !AccessHelper::nodeQuery()->andWhere(['id' => $targetId])->exists()) {
							continue;
						}
		
					$connection = new Connection();

					$connection->color = '#666666';
					
					$connection->width = 2;
					
					$connection->style = 'solid';
					
					$connection->from_node_id =
						$model->id;
		
					$connection->to_node_id =
						$targetId;
		
						if (!$connection->save()) {
							throw new \RuntimeException('Connection could not be created.');
						}
				}
			}

			$transaction->commit();
			return $this->redirect(['index']);
		} catch (\Throwable $exception) {
			if ($transaction->isActive) {
				$transaction->rollBack();
			}
			Yii::error($exception, __METHOD__);
			$model->addError('connectionIds', Yii::t('OrgmapModule.base', 'Verbindungen konnten nicht gespeichert werden.'));
		}
	}
	
	/*
	----------------------------------------------------
	Formular
	----------------------------------------------------
	*/
	
	return $this->render('form', [
		'model' => $model,
	]);
	
	}
	
	public function actionUpdate($id)
	{
	
			$model = Node::findOne($id);
        if ($model) { AccessHelper::assertNode($model); }

			if (!$model) {
				throw new \yii\web\NotFoundHttpException();
			}
			
			$connections = AccessHelper::connectionQuery()
			->andWhere([
				'or',
				['from_node_id' => $model->id],
				['to_node_id' => $model->id],
			])
			->all();
		
		$model->connectionIds = [];
		
		foreach ($connections as $connection) {
		
			if ($connection->from_node_id == $model->id) {
		
				$model->connectionIds[] =
					$connection->to_node_id;
			}
		
			if ($connection->to_node_id == $model->id) {
		
				$model->connectionIds[] =
					$connection->from_node_id;
			}
		}
	
	
		/*
		----------------------------------------------------
		Speichern
		----------------------------------------------------
		*/
	
		if ($model->load(Yii::$app->request->post())) {
			if ($model->is_background || $model->getOldAttribute('is_background')) {
				foreach (['pos_x', 'pos_y', 'radius'] as $attribute) {
					$model->$attribute = $model->getOldAttribute($attribute);
				}
			}
			$transaction = Yii::$app->db->beginTransaction();
			try {
				if (!$model->save()) {
					$transaction->rollBack();
					return $this->render('form', ['model' => $model]);
				}
		

		$currentConnectionIds = [];
		
		foreach ($connections as $connection) {
		
			if ($connection->from_node_id == $model->id) {
		
				$currentConnectionIds[] =
					$connection->to_node_id;
			}
		
			if ($connection->to_node_id == $model->id) {
		
				$currentConnectionIds[] =
					$connection->from_node_id;
			}
		}
		
		if (!is_array($model->connectionIds)) {
		
			$model->connectionIds = [];
		}
		
		$connectionsToAdd = array_diff(
			$model->connectionIds,
			$currentConnectionIds
		);
		
		$connectionsToRemove = array_diff(
			$currentConnectionIds,
			$model->connectionIds
		);
		
		foreach ($connectionsToRemove as $targetId) {
		
			Connection::deleteAll([
				'or',
				[
					'from_node_id' => $model->id,
					'to_node_id' => $targetId,
				],
				[
					'from_node_id' => $targetId,
					'to_node_id' => $model->id,
				],
			]);
		}
		
			foreach ($connectionsToAdd as $targetId) {
				$targetId = (int) $targetId;
				if ($targetId === (int) $model->id || !AccessHelper::nodeQuery()->andWhere(['id' => $targetId])->exists()) {
					continue;
				}
		
			$connection = new Connection();
		
			$connection->from_node_id =
				$model->id;
		
			$connection->to_node_id =
				$targetId;
		
			$connection->color = '#666666';
		
			$connection->width = 2;
		
			$connection->style = 'solid';
		
				if (!$connection->save()) {
					throw new \RuntimeException('Connection could not be created.');
				}
		}

				$transaction->commit();
				return $this->redirect(['index']);
			} catch (\Throwable $exception) {
				if ($transaction->isActive) {
					$transaction->rollBack();
				}
				Yii::error($exception, __METHOD__);
				$model->addError('connectionIds', Yii::t('OrgmapModule.base', 'Verbindungen konnten nicht gespeichert werden.'));
			}
		}
			
		/*
		----------------------------------------------------
		Formular
		----------------------------------------------------
		*/
	
		return $this->render('form', [
			'model' => $model,
		]);
	}
	
	/*
	----------------------------------------------------
	Linien ein-/ausblenden
	----------------------------------------------------
	*/
	
	public function actionToggleLines()
	{
	
		$showLines =
			Yii::$app->request->post('showLines', 0) == 1;
	
		Yii::$app->getModule('orgmap')
			->settings
			->set('showLines', $showLines);
	
		return $this->redirect(['index']);
	}


	/*
	----------------------------------------------------
	Textposition zurücksetzen
	----------------------------------------------------
	*/
	
	public function actionResetLabel($id)
	{
	
		$model = Node::findOne($id);
        if ($model) { AccessHelper::assertNode($model); }
	
		if (!$model) {
	
			throw new \yii\web\NotFoundHttpException();
		}
	
		$model->label_x = null;
		$model->label_y = null;
	
		$model->save(false);
	
		return $this->redirect(['index']);
	}
	
	/*
	----------------------------------------------------
	Sichtbarkeit umschalten
	----------------------------------------------------
	*/
	
	public function actionToggleVisible($id)
	{
	
		$model = Node::findOne($id);
        if ($model) { AccessHelper::assertNode($model); }
	
		if (!$model) {
	
			throw new \yii\web\NotFoundHttpException();
		}
	
		$model->visible = !$model->visible;
	
		$model->save(false);
	
		return $this->redirect(['index']);
	}
	
	/*
	----------------------------------------------------
	Löschen
	----------------------------------------------------
	*/
	
		public function actionDelete($id)
		{
	
		$model = Node::findOne($id);
        if ($model) { AccessHelper::assertNode($model); }
	
			if ($model) {
				$transaction = Yii::$app->db->beginTransaction();
				try {
					Connection::deleteAll([
						'or',
						['from_node_id' => $model->id],
						['to_node_id' => $model->id],
					]);

					if ($model->delete() === false) {
						throw new \RuntimeException('Node could not be deleted.');
					}
					$transaction->commit();
				} catch (\Throwable $e) {
					$transaction->rollBack();
					throw $e;
				}
			}
	
		return $this->redirect(['index']);
	}
	
	/*
	----------------------------------------------------
	Connection bearbeiten
	----------------------------------------------------
	*/	
	
	public function actionEditConnection($id)
	{
	
		$model = Connection::findOne($id);
        if ($model) { AccessHelper::assertConnection($model); }
	
		if (!$model) {
	
			throw new \yii\web\NotFoundHttpException();
		}
	
		if ($model->load(Yii::$app->request->post())) {

			$model->applyTypeDefaults();
		
			if ($model->save()) {
		
				return $this->redirect([
					'update',
					'id' => $model->from_node_id
				]);
			}
		}
	
		return $this->render('connection-form', [
	
			'model' => $model,
	
		]);
	}
	
	/*
	----------------------------------------------------
	Einstellungen
	----------------------------------------------------
	*/
	
public function actionSettings()
{

    $settings =
        Yii::$app->getModule('orgmap')->settings;
        $model = new SettingsForm();

    /*
    ----------------------------------------------------
    Speichern
    ----------------------------------------------------
    */

    if (Yii::$app->request->isPost) {

		$model->load(Yii::$app->request->post());
		$model->workspaceSize = Yii::$app->request->post('workspace_size');
		
		if (!$model->save()) {
			return $this->render('settings', ['model' => $model, 'workspaceSize' => $model->workspaceSize]);
		}
	

        Yii::$app->session->setFlash(
            'success',
            Yii::t(
                'OrgmapModule.base',
                'Gespeichert'
            )
        );

        return $this->refresh();
    }

    /*
    ----------------------------------------------------
    View
    ----------------------------------------------------
    */

	return $this->render('settings', [
	
		'model' => $model,
	
		'workspaceSize' => $settings->get(
			'workspaceSize',
			'medium'
		),
	]);
}

public function actionFitWorkspaceToBackground()
{
	/* Die Kartenansicht lädt nur sichtbare Knoten und ordnet sie zuerst nach
	 * Ebene, dann nach ID. Dieselbe Auswahl ist hier wichtig: Bei mehreren
	 * (oder alten, ausgeblendeten) Hintergründen würde sonst auf ein anderes
	 * Element zentriert als dasjenige, das die Karte für Auto-Fit verwendet. */
	$background = AccessHelper::nodeQuery()
		->andWhere(['is_background' => 1, 'visible' => 1])
		->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
		->one();
	$width = (int) ($background->width ?? 0);
	$height = (int) ($background->height ?? 0);

	if ($background === null || $width < 500 || $height < 500 || $width > 10000 || $height > 10000) {
		Yii::$app->session->setFlash('danger', Yii::t('OrgmapModule.base', 'Kein geeignetes Hintergrundbild gefunden.'));

		return $this->redirect(['/orgmap/admin/settings']);
	}

	$deltaX = (int) round(($width / 2) - (int) $background->pos_x);
	$deltaY = (int) round(($height / 2) - (int) $background->pos_y);
	$transaction = Yii::$app->db->beginTransaction();

	try {
		if ($deltaX !== 0 || $deltaY !== 0) {
			Node::updateAllCounters(['pos_x' => $deltaX, 'pos_y' => $deltaY], ['id' => AccessHelper::nodeQuery()->select('id')->column()]);
		}

		$settings = Yii::$app->getModule('orgmap')->settings;
		$settings->set('workspaceWidth', $width);
		$settings->set('workspaceHeight', $height);
		$settings->set('workspaceSize', 'background');
		$transaction->commit();
	} catch (\Throwable $exception) {
		$transaction->rollBack();
		Yii::error($exception, __METHOD__);
		Yii::$app->session->setFlash('danger', Yii::t('OrgmapModule.base', 'Anpassung fehlgeschlagen.'));

		return $this->redirect(['/orgmap/admin/settings']);
	}

	Yii::$app->session->setFlash('success', Yii::t('OrgmapModule.base', 'Arbeitsfläche wurde an das Hintergrundbild angepasst.'));

	return $this->redirect(['/orgmap/admin/settings']);
}

/*
----------------------------------------------------
Connection Label speichern
----------------------------------------------------
*/

public function actionSaveConnectionLabel()
{

	Yii::$app->response->format =
		\yii\web\Response::FORMAT_JSON;

	$data = json_decode(
		Yii::$app->request->rawBody,
		true
	);

	if (!is_array($data) || !isset($data['id'])) {
		throw new \yii\web\BadRequestHttpException();
	}

	$model = Connection::findOne(
		$data['id'] ?? null
	);

	if (!$model) {
		throw new \yii\web\NotFoundHttpException();
	}

    AccessHelper::assertConnection($model);

	$model->label_offset_x =
		max(-10000, min(10000, (int) ($data['label_offset_x'] ?? 0)));

	$model->label_offset_y =
		max(-10000, min(10000, (int) ($data['label_offset_y'] ?? 0)));

	$saved = $model->save(false);

	return [
		'success' => $saved,
        'label_offset_x' => $model->label_offset_x,
        'label_offset_y' => $model->label_offset_y,
	];
}
	
}
