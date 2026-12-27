<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

use Da\User\Widget\ConnectWidget;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\BootstrapIconAsset;
use yii\bootstrap5\Html;

/**
 * @var yii\web\View            $this
 * @var \Da\User\Form\LoginForm $model
 * @var \Da\User\Module         $module
 */

$this->title = Yii::t('usuario', 'Sign in');
$this->params['breadcrumbs'][] = $this->title;
BootstrapIconAsset::register($this);

$hasImage = !empty($module->loginImage);
$fieldTemplate = '{label}<div class="input-group">'
    . '<span class="input-group-text" aria-hidden="true"><i class="%s"></i></span>{input}'
    . '</div>{error}{hint}';
$labelOptions = ['class' => 'form-label fw-semibold small'];
// the error is rendered outside the input group, so Bootstrap needs help to display it
$errorOptions = ['class' => 'invalid-feedback d-block'];
?>

<?= $this->render('/shared/_alert', ['module' => Yii::$app->getModule('user')]) ?>

<div class="site-login row justify-content-center py-5">
    <div class="<?= $hasImage ? 'col-12 col-lg-10 col-xl-9' : 'col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5' ?>">
        <div class="card border-0 shadow overflow-hidden mx-auto login-split-card">
            <div class="row g-0">

                <?php if ($hasImage): ?>
                    <!-- Brand panel -->
                    <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center p-4 login-brand-panel">
                        <?= Html::img($module->loginImage, ['alt' => '', 'class' => 'img-fluid']) ?>
                    </div>
                <?php endif ?>

                <!-- Form panel -->
                <div class="<?= $hasImage ? 'col-md-7' : 'col-12' ?>">
                    <div class="p-4 p-lg-5">
                        <div class="text-center mb-4">
                            <?php if ($hasImage): ?>
                                <!-- Mobile-only image -->
                                <div class="d-md-none mb-3">
                                    <?= Html::img(
                                        $module->loginImage,
                                        ['alt' => '', 'class' => 'login-mobile-logo', 'height' => 80]
                                    ) ?>
                                </div>
                            <?php endif ?>
                            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                            <p class="text-muted small"><?= Yii::t('usuario', 'Enter your credentials to continue') ?></p>
                        </div>

                        <?php $form = ActiveForm::begin(
                            [
                                'id' => $model->formName(),
                                'enableAjaxValidation' => true,
                                'enableClientValidation' => false,
                                'validateOnBlur' => false,
                                'validateOnType' => false,
                                'validateOnChange' => false,
                            ]
                        ) ?>

                        <?= $form->field(
                            $model,
                            'login',
                            [
                                'template' => sprintf($fieldTemplate, 'bi-person-fill'),
                                'labelOptions' => $labelOptions,
                                'errorOptions' => $errorOptions,
                                'inputOptions' => [
                                    'autofocus' => 'autofocus',
                                    'class' => 'form-control',
                                    'tabindex' => '1',
                                ],
                            ]
                        ) ?>

                        <?= $form
                            ->field(
                                $model,
                                'password',
                                [
                                    'template' => sprintf($fieldTemplate, 'bi-lock-fill'),
                                    'labelOptions' => $labelOptions,
                                    'errorOptions' => $errorOptions,
                                    'inputOptions' => ['class' => 'form-control', 'tabindex' => '2'],
                                ]
                            )
                            ->passwordInput()
                            ->label(
                                Yii::t('usuario', 'Password')
                                . ($module->allowPasswordRecovery ?
                                    ' (' . Html::a(
                                        Yii::t('usuario', 'Forgot password?'),
                                        ['/user/recovery/request'],
                                        ['tabindex' => '5']
                                    )
                                    . ')' : '')
                            ) ?>

                        <?= $form->field($model, 'rememberMe')->checkbox(['tabindex' => '4']) ?>

                        <div class="d-grid mt-4">
                            <?= Html::submitButton(
                                Yii::t('usuario', 'Sign in'),
                                ['class' => 'btn btn-primary btn-lg login-btn', 'tabindex' => '3']
                            ) ?>
                        </div>

                        <?php ActiveForm::end(); ?>

                        <?php if ($module->enableEmailConfirmation): ?>
                            <p class="text-center text-muted small mt-3 mb-1">
                                <?= Html::a(
                                    Yii::t('usuario', 'Didn\'t receive confirmation message?'),
                                    ['/user/registration/resend']
                                ) ?>
                            </p>
                        <?php endif ?>

                        <?php if ($module->enableRegistration): ?>
                            <p class="text-center text-muted small mt-2 mb-0">
                                <?= Html::a(
                                    Yii::t('usuario', 'Don\'t have an account? Sign up!'),
                                    ['/user/registration/register']
                                ) ?>
                            </p>
                        <?php endif ?>

                        <?= ConnectWidget::widget(
                            [
                                'baseAuthUrl' => ['/user/security/auth'],
                            ]
                        ) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
