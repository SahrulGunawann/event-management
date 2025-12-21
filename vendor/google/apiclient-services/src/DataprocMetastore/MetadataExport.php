<?php


namespace Google\Service\DataprocMetastore;

class MetadataExport extends \Google\Model
{
  
  public $databaseDumpType;
  
  public $destinationGcsUri;
  
  public $endTime;
  
  public $startTime;
  
  public $state;

  
  public function setDatabaseDumpType($databaseDumpType)
  {
    $this->databaseDumpType = $databaseDumpType;
  }
  
  public function getDatabaseDumpType()
  {
    return $this->databaseDumpType;
  }
  
  public function setDestinationGcsUri($destinationGcsUri)
  {
    $this->destinationGcsUri = $destinationGcsUri;
  }
  
  public function getDestinationGcsUri()
  {
    return $this->destinationGcsUri;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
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


class_alias(MetadataExport::class, 'Google_Service_DataprocMetastore_MetadataExport');
