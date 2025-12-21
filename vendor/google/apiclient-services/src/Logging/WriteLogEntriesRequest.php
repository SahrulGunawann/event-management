<?php


namespace Google\Service\Logging;

class WriteLogEntriesRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  
  public $dryRun;
  protected $entriesType = LogEntry::class;
  protected $entriesDataType = 'array';
  
  public $labels;
  
  public $logName;
  
  public $partialSuccess;
  protected $resourceType = MonitoredResource::class;
  protected $resourceDataType = '';

  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLogName($logName)
  {
    $this->logName = $logName;
  }
  
  public function getLogName()
  {
    return $this->logName;
  }
  
  public function setPartialSuccess($partialSuccess)
  {
    $this->partialSuccess = $partialSuccess;
  }
  
  public function getPartialSuccess()
  {
    return $this->partialSuccess;
  }
  
  public function setResource(MonitoredResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(WriteLogEntriesRequest::class, 'Google_Service_Logging_WriteLogEntriesRequest');
