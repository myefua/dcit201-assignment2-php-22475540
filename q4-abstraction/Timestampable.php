<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 4: ABSTRACTION 

// a trait for reusing 
trait Timestampable
{public function stamp(string $date): string
    {
 return 'Generated on ' . $date;
    }
}