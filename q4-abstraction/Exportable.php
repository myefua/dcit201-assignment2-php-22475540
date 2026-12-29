<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 4: ABSTRACTION 

// doing this to export rows and report their file extension
interface Exportable
{ 
    public function export(array $rows): string;
    public function getFileExtension(): string;
}