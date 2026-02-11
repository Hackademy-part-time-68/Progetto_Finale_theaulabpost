<?php

namespace App\Services;
 
class ArticlesService{

    public function all()
    {
        return [
            1 => ['id' => 1, 'title' => 'Guida php', 'category' => 'sviluppo web', 'content' =>'...', 'visible' => true],
            2 => ['id' => 2, 'title' => 'Rotte in Laravel', 'category' => 'sviluppo web', 'content' =>'...', 'visible' => true],
            3 => ['id' => 3, 'title' => 'Flex in CSS', 'category' => 'sviluppo web', 'content' =>'...', 'visible' => true],
            4 => ['id' => 4, 'title' => 'Introduzione a JS', 'category' => 'sviluppo web', 'content' =>'...', 'visible' => true],
        ];
    }

   }