<?php


namespace Google\Service\CloudSearch;

class SearchApplicationQueryStats extends \Google\Collection
{
  protected $collection_key = 'queryCountByStatus';
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $queryCountByStatusType = QueryCountByStatus::class;
  protected $queryCountByStatusDataType = 'array';

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setQueryCountByStatus($queryCountByStatus)
  {
    $this->queryCountByStatus = $queryCountByStatus;
  }
  
  public function getQueryCountByStatus()
  {
    return $this->queryCountByStatus;
  }
}


class_alias(SearchApplicationQueryStats::class, 'Google_Service_CloudSearch_SearchApplicationQueryStats');
