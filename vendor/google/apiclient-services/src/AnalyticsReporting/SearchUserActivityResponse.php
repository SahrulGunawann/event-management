<?php


namespace Google\Service\AnalyticsReporting;

class SearchUserActivityResponse extends \Google\Collection
{
  protected $collection_key = 'sessions';
  
  public $nextPageToken;
  public $sampleRate;
  protected $sessionsType = UserActivitySession::class;
  protected $sessionsDataType = 'array';
  
  public $totalRows;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  public function setSampleRate($sampleRate)
  {
    $this->sampleRate = $sampleRate;
  }
  public function getSampleRate()
  {
    return $this->sampleRate;
  }
  
  public function setSessions($sessions)
  {
    $this->sessions = $sessions;
  }
  
  public function getSessions()
  {
    return $this->sessions;
  }
  
  public function setTotalRows($totalRows)
  {
    $this->totalRows = $totalRows;
  }
  
  public function getTotalRows()
  {
    return $this->totalRows;
  }
}


class_alias(SearchUserActivityResponse::class, 'Google_Service_AnalyticsReporting_SearchUserActivityResponse');
