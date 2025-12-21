<?php


namespace Google\Service\DataprocMetastore;

class RestoreServiceRequest extends \Google\Model
{
  
  public $backup;
  
  public $backupLocation;
  
  public $requestId;
  
  public $restoreType;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setBackupLocation($backupLocation)
  {
    $this->backupLocation = $backupLocation;
  }
  
  public function getBackupLocation()
  {
    return $this->backupLocation;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setRestoreType($restoreType)
  {
    $this->restoreType = $restoreType;
  }
  
  public function getRestoreType()
  {
    return $this->restoreType;
  }
}


class_alias(RestoreServiceRequest::class, 'Google_Service_DataprocMetastore_RestoreServiceRequest');
