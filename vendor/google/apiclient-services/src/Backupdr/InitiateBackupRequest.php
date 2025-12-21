<?php


namespace Google\Service\Backupdr;

class InitiateBackupRequest extends \Google\Model
{
  
  public $backupId;
  
  public $requestId;

  
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  
  public function getBackupId()
  {
    return $this->backupId;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(InitiateBackupRequest::class, 'Google_Service_Backupdr_InitiateBackupRequest');
