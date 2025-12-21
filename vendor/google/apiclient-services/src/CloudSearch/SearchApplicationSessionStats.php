<?php


namespace Google\Service\CloudSearch;

class SearchApplicationSessionStats extends \Google\Model
{
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $searchSessionsCount;

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setSearchSessionsCount($searchSessionsCount)
  {
    $this->searchSessionsCount = $searchSessionsCount;
  }
  
  public function getSearchSessionsCount()
  {
    return $this->searchSessionsCount;
  }
}


class_alias(SearchApplicationSessionStats::class, 'Google_Service_CloudSearch_SearchApplicationSessionStats');
