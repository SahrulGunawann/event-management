<?php


namespace Google\Service\Dfareporting;

class FeedIngestionStatus extends \Google\Collection
{
  
  public const STATE_FEED_PROCESSING_STATE_UNKNOWN = 'FEED_PROCESSING_STATE_UNKNOWN';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_INGESTING_QUEUED = 'INGESTING_QUEUED';
  
  public const STATE_INGESTING = 'INGESTING';
  
  public const STATE_INGESTED_SUCCESS = 'INGESTED_SUCCESS';
  
  public const STATE_INGESTED_FAILURE = 'INGESTED_FAILURE';
  
  public const STATE_REQUEST_TO_PUBLISH = 'REQUEST_TO_PUBLISH';
  
  public const STATE_PUBLISHING = 'PUBLISHING';
  
  public const STATE_PUBLISHED_SUCCESS = 'PUBLISHED_SUCCESS';
  
  public const STATE_PUBLISHED_FAILURE = 'PUBLISHED_FAILURE';
  protected $collection_key = 'ingestionErrorRecords';
  protected $ingestionErrorRecordsType = IngestionErrorRecord::class;
  protected $ingestionErrorRecordsDataType = 'array';
  protected $ingestionStatusType = IngestionStatus::class;
  protected $ingestionStatusDataType = '';
  
  public $state;

  
  public function setIngestionErrorRecords($ingestionErrorRecords)
  {
    $this->ingestionErrorRecords = $ingestionErrorRecords;
  }
  
  public function getIngestionErrorRecords()
  {
    return $this->ingestionErrorRecords;
  }
  
  public function setIngestionStatus(IngestionStatus $ingestionStatus)
  {
    $this->ingestionStatus = $ingestionStatus;
  }
  
  public function getIngestionStatus()
  {
    return $this->ingestionStatus;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(FeedIngestionStatus::class, 'Google_Service_Dfareporting_FeedIngestionStatus');
