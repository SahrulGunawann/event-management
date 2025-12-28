<?php


namespace Google\Service\BigtableAdmin;

class CreateBackupMetadata extends \Google\Model
{
  
  public $endTime;
  
  public $finishTime;
  
  public $name;
  
  public $requestTime;
  
  public $sourceTable;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
  
  public function setSourceTable($sourceTable)
  {
    $this->sourceTable = $sourceTable;
  }
  
  public function getSourceTable()
  {
    return $this->sourceTable;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(CreateBackupMetadata::class, 'Google_Service_BigtableAdmin_CreateBackupMetadata');
