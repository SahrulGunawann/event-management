<?php


namespace Google\Service\Backupdr;

class AbandonBackupRequest extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(AbandonBackupRequest::class, 'Google_Service_Backupdr_AbandonBackupRequest');
