<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class RestoreDomainRequest extends \Google\Model
{
  
  public $backupId;

  
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  
  public function getBackupId()
  {
    return $this->backupId;
  }
}


class_alias(RestoreDomainRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_RestoreDomainRequest');
