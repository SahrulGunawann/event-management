<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationExecutorsResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationExecutors';
  
  public $nextPageToken;
  protected $sparkApplicationExecutorsType = ExecutorSummary::class;
  protected $sparkApplicationExecutorsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationExecutors($sparkApplicationExecutors)
  {
    $this->sparkApplicationExecutors = $sparkApplicationExecutors;
  }
  
  public function getSparkApplicationExecutors()
  {
    return $this->sparkApplicationExecutors;
  }
}


class_alias(SearchSessionSparkApplicationExecutorsResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationExecutorsResponse');
