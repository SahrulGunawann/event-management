<?php


namespace Google\Service\Backupdr;

class RestoreBackupResponse extends \Google\Model
{
  protected $targetResourceType = TargetResource::class;
  protected $targetResourceDataType = '';

  
  public function setTargetResource(TargetResource $targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
  }
}


class_alias(RestoreBackupResponse::class, 'Google_Service_Backupdr_RestoreBackupResponse');
