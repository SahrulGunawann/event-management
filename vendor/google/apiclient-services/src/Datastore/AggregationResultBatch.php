<?php


namespace Google\Service\Datastore;

class AggregationResultBatch extends \Google\Collection
{
  
  public const MORE_RESULTS_MORE_RESULTS_TYPE_UNSPECIFIED = 'MORE_RESULTS_TYPE_UNSPECIFIED';
  
  public const MORE_RESULTS_NOT_FINISHED = 'NOT_FINISHED';
  
  public const MORE_RESULTS_MORE_RESULTS_AFTER_LIMIT = 'MORE_RESULTS_AFTER_LIMIT';
  
  public const MORE_RESULTS_MORE_RESULTS_AFTER_CURSOR = 'MORE_RESULTS_AFTER_CURSOR';
  
  public const MORE_RESULTS_NO_MORE_RESULTS = 'NO_MORE_RESULTS';
  protected $collection_key = 'aggregationResults';
  protected $aggregationResultsType = AggregationResult::class;
  protected $aggregationResultsDataType = 'array';
  
  public $moreResults;
  
  public $readTime;

  
  public function setAggregationResults($aggregationResults)
  {
    $this->aggregationResults = $aggregationResults;
  }
  
  public function getAggregationResults()
  {
    return $this->aggregationResults;
  }
  
  public function setMoreResults($moreResults)
  {
    $this->moreResults = $moreResults;
  }
  
  public function getMoreResults()
  {
    return $this->moreResults;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
}


class_alias(AggregationResultBatch::class, 'Google_Service_Datastore_AggregationResultBatch');
