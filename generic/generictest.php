<?php
class Storage
{
    private array $items = [];

    public function add($item): void
    {
        $this->items[] = $item;
    }

    public function getAll(): array
    {
        return $this->items;
    }
}

$s = new Storage();
$s->add("Hello");
$s->add(123);
$s->add(true);
$result = $s->getAll();

var_dump($result);
