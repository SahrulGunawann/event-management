<?php


namespace Google\Service\SearchConsole;

class Metadata extends \Google\Model
{
  
  public $firstIncompleteDate;
  
  public $firstIncompleteHour;

  
  public function setFirstIncompleteDate($firstIncompleteDate)
  {
    $this->firstIncompleteDate = $firstIncompleteDate;
  }
  
  public function getFirstIncompleteDate()
  {
    return $this->firstIncompleteDate;
  }
  
  public function setFirstIncompleteHour($firstIncompleteHour)
  {
    $this->firstIncompleteHour = $firstIncompleteHour;
  }
  
  public function getFirstIncompleteHour()
  {
    return $this->firstIncompleteHour;
  }
}


class_alias(Metadata::class, 'Google_Service_SearchConsole_Metadata');
