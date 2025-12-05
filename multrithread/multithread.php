<?php
use parallel\Runtime;

class Worker
{
    public function execute($name)
    {
        return "Worker memproses: " . strtoupper($name);
    }
}

$workerObj = new Worker();
$runtime = new Runtime();

$future = $runtime->run(function ($obj) {
    return $obj->execute("multithreading");
}, [$workerObj]);

echo $future->value();
?>