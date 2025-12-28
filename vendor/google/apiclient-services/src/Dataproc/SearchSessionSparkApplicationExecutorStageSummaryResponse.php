<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationExecutorStageSummaryResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationStageExecutors';
  
  public $nextPageToken;
  protected $sparkApplicationStageExecutorsType = ExecutorStageSummary::class;
  protected $sparkApplicationStageExecutorsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationStageExecutors($sparkApplicationStageExecutors)
  {
    $this->sparkApplicationStageExecutors = $sparkApplicationStageExecutors;
  }
  
  public function getSparkApplicationStageExecutors()
  {
    return $this->sparkApplicationStageExecutors;
  }
}


class_alias(SearchSessionSparkApplicationExecutorStageSummaryResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationExecutorStageSummaryResponse');
