<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationStageAttemptsResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationStageAttempts';
  
  public $nextPageToken;
  protected $sparkApplicationStageAttemptsType = StageData::class;
  protected $sparkApplicationStageAttemptsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationStageAttempts($sparkApplicationStageAttempts)
  {
    $this->sparkApplicationStageAttempts = $sparkApplicationStageAttempts;
  }
  
  public function getSparkApplicationStageAttempts()
  {
    return $this->sparkApplicationStageAttempts;
  }
}


class_alias(SearchSessionSparkApplicationStageAttemptsResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationStageAttemptsResponse');
