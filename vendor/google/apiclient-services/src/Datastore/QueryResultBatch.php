<?php


namespace Google\Service\Datastore;

class QueryResultBatch extends \Google\Collection
{
  
  public const ENTITY_RESULT_TYPE_RESULT_TYPE_UNSPECIFIED = 'RESULT_TYPE_UNSPECIFIED';
  
  public const ENTITY_RESULT_TYPE_FULL = 'FULL';
  
  public const ENTITY_RESULT_TYPE_PROJECTION = 'PROJECTION';
  
  public const ENTITY_RESULT_TYPE_KEY_ONLY = 'KEY_ONLY';
  
  public const MORE_RESULTS_MORE_RESULTS_TYPE_UNSPECIFIED = 'MORE_RESULTS_TYPE_UNSPECIFIED';
  
  public const MORE_RESULTS_NOT_FINISHED = 'NOT_FINISHED';
  
  public const MORE_RESULTS_MORE_RESULTS_AFTER_LIMIT = 'MORE_RESULTS_AFTER_LIMIT';
  
  public const MORE_RESULTS_MORE_RESULTS_AFTER_CURSOR = 'MORE_RESULTS_AFTER_CURSOR';
  
  public const MORE_RESULTS_NO_MORE_RESULTS = 'NO_MORE_RESULTS';
  protected $collection_key = 'entityResults';
  
  public $endCursor;
  
  public $entityResultType;
  protected $entityResultsType = EntityResult::class;
  protected $entityResultsDataType = 'array';
  
  public $moreResults;
  
  public $readTime;
  
  public $skippedCursor;
  
  public $skippedResults;
  
  public $snapshotVersion;

  
  public function setEndCursor($endCursor)
  {
    $this->endCursor = $endCursor;
  }
  
  public function getEndCursor()
  {
    return $this->endCursor;
  }
  
  public function setEntityResultType($entityResultType)
  {
    $this->entityResultType = $entityResultType;
  }
  
  public function getEntityResultType()
  {
    return $this->entityResultType;
  }
  
  public function setEntityResults($entityResults)
  {
    $this->entityResults = $entityResults;
  }
  
  public function getEntityResults()
  {
    return $this->entityResults;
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
  
  public function setSkippedCursor($skippedCursor)
  {
    $this->skippedCursor = $skippedCursor;
  }
  
  public function getSkippedCursor()
  {
    return $this->skippedCursor;
  }
  
  public function setSkippedResults($skippedResults)
  {
    $this->skippedResults = $skippedResults;
  }
  
  public function getSkippedResults()
  {
    return $this->skippedResults;
  }
  
  public function setSnapshotVersion($snapshotVersion)
  {
    $this->snapshotVersion = $snapshotVersion;
  }
  
  public function getSnapshotVersion()
  {
    return $this->snapshotVersion;
  }
}


class_alias(QueryResultBatch::class, 'Google_Service_Datastore_QueryResultBatch');
