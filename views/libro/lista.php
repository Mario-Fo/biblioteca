<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;

?>
<div class="libros-lista">
    <h1 class="libros-titulo">Libros</h1>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <?php foreach ($libros as $libro): ?>
            <div class="col">
                <article class="card h-100 shadow-sm libro-card">
                    <div class="libro-imagen-wrap">
                        <?= Html::img($libro->imagen, [
                            'class' => 'card-img-top libro-imagen',
                            'alt' => $libro->titulo,
                        ]) ?>
                    </div>
                    <div class="card-body">
                        <h2 class="card-title h6 mb-0 libro-titulo-item">
                            <?= Html::encode($libro->titulo) ?>
                        </h2>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="libros-paginacion">
        <?= LinkPager::widget([
            'pagination' => $paginacion,
            'options' => ['class' => 'pagination justify-content-center m-0'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['tag' => 'span', 'class' => 'page-link'],
        ]) ?>
    </div>
</div>
