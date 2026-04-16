<?php


abstract class Category {

    abstract public function getMyCategory();
}


class Attualita extends Category {
    public function getMyCategory() {
        echo "La categoria di questo articolo è: Attualità\n";
    }
}


class Sport extends Category {
    public function getMyCategory() {
        echo "La categoria di questo articolo è: Sport\n";
    }
}


class Gossip extends Category {
    public function getMyCategory() {
        echo "La categoria di questo articolo è: Gossip\n";
    }
}


class Storia extends Category {
    public function getMyCategory() {
        echo "La categoria di questo articolo è: Storia\n";
    }
}


$news = new Attualita();
$news->getMyCategory();

$calcio = new Sport();
$calcio->getMyCategory();