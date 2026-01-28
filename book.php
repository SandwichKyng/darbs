<?php

class Book {
     public $title;
     public $author;
     public $pageCountTotal;
     public $pagesCountRead;
     public $pagesCountNotRead;

     public function showLeftPagesCount() {
        echo "title: {$this->title}\n";
        echo "author: {$this->author}\n";
        echo "pagesCountNotRead: {$this->pagesCountNotRead}\n";
        echo "pagesCountTotal: {$this->pagesCountTotal}\n";
        echo "pagesCountRead: {$this->pagesCountRead}\n";
    }

    public function read($pageCount) {
        echo "pageCountTotal: {$this->pagesCountTotal}\n";
        echo "pagesCountRead: {$this->pagesCountRead}\n";
    }

    public function showInfo() {
        echo "title: {$this->title}\n";
        echo "author: {$this->author}\n";
        echo "pagesCountTotal: {$this->pagesCountTotal}\n";
    }

}

$book1 = new Book();
$book1->title = "Mazais princis";
$book1->author = "Antuāns de Sent-Ekziperī";
$book1->pagesCountTotal = 96;
$book1->pagesCountRead = 30;
$book1->pagesCountNotRead = 66;

$book1->showLeftPagesCount();

$book2 = new Book();
$book2->title = "Hobits";
$book2->author = "Dž.R.R. Tolkīns";
$book2->pagesCountTotal = 310;

$book2->showInfo();


?>
