<?php


namespace Google\Service\Bigquery;

class ListRoutinesResponse extends \Google\Collection
{
  protected $collection_key = 'routines';
  
  public $nextPageToken;
  protected $routinesType = Routine::class;
  protected $routinesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRoutines($routines)
  {
    $this->routines = $routines;
  }
  
  public function getRoutines()
  {
    return $this->routines;
  }
}


class_alias(ListRoutinesResponse::class, 'Google_Service_Bigquery_ListRoutinesResponse');
