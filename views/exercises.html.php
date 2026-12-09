<div>
    <h2>Explore all</h2>
</div>

<div class="main">
    <div class="exercise__conteiner__wrapper">
    
        <?php if(empty($exercises)){ ?>
        <div class="no_exercises_message">
            <p>No exercises to show.</p>
            <div class="add_exercise">
                <a href="/exercise/create">Add an exercise here</a>
            </div>
        </div>
        <?php } else {
            foreach($exercises as $exercise) { ?>
    
        <div class="athlo-exercise__card">
            <?php if (!empty($exercise['immagine'])): ?>
            <div class="athlo-exercise__media">
                <img src="<?php echo htmlspecialchars($exercise['immagine'], ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo htmlspecialchars($exercise['name'], ENT_QUOTES, 'UTF-8'); ?>" />
            </div>
            <?php endif; ?>
    
            <div class="athlo-exercise__content">
                <div class="athlo-exercise__content__title">
                    <h3 class="athlo-exercise__title"><?php echo htmlspecialchars($exercise['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                </div>
                <div class="athlo-exercise__content__desc">
                    <p class="athlo-exercise__desc">
                        <?php echo nl2br(htmlspecialchars($exercise['descrizione'], ENT_QUOTES, 'UTF-8')); ?>
                    </p>
                </div>
            </div>
            <?php
            if ($user_id == $exercise['utente_id'])
            {
            ?>
                <div class="athlo-exercise__bottom">
                    <div class="athlo-exercise__modify">
                        <a href="/exercise/edit?id=<?php echo htmlspecialchars($exercise['id'], ENT_QUOTES, 'UTF-8'); ?>">Edit</a>
                    </div>
                    <div class="athlo-exercise__remove">
                        <form method="POST"
                            action="/exercise/delete">
                            <input type="hidden" name="exercise[id]" value="<?php echo htmlspecialchars($exercise['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </div>
                </div>
            <?php 
            } 
            ?>
        </div>
    
        <?php }
        }
    
        ?>    
    </div>

    <div class="add_new_exercise">
        <a href="/exercise/create"> Aggiungi nuovo esercizio </a> 
    </div>

</div>
