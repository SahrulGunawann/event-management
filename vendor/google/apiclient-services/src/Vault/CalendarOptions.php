<?php


namespace Google\Service\Vault;

class CalendarOptions extends \Google\Collection
{
  protected $collection_key = 'responseStatuses';
  
  public $locationQuery;
  
  public $minusWords;
  
  public $peopleQuery;
  
  public $responseStatuses;
  
  public $versionDate;

  
  public function setLocationQuery($locationQuery)
  {
    $this->locationQuery = $locationQuery;
  }
  
  public function getLocationQuery()
  {
    return $this->locationQuery;
  }
  
  public function setMinusWords($minusWords)
  {
    $this->minusWords = $minusWords;
  }
  
  public function getMinusWords()
  {
    return $this->minusWords;
  }
  
  public function setPeopleQuery($peopleQuery)
  {
    $this->peopleQuery = $peopleQuery;
  }
  
  public function getPeopleQuery()
  {
    return $this->peopleQuery;
  }
  
  public function setResponseStatuses($responseStatuses)
  {
    $this->responseStatuses = $responseStatuses;
  }
  
  public function getResponseStatuses()
  {
    return $this->responseStatuses;
  }
  
  public function setVersionDate($versionDate)
  {
    $this->versionDate = $versionDate;
  }
  
  public function getVersionDate()
  {
    return $this->versionDate;
  }
}


class_alias(CalendarOptions::class, 'Google_Service_Vault_CalendarOptions');
