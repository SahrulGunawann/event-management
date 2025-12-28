<?php


namespace Google\Service\Backupdr;

class TargetResource extends \Google\Model
{
  protected $gcpResourceType = GcpResource::class;
  protected $gcpResourceDataType = '';

  
  public function setGcpResource(GcpResource $gcpResource)
  {
    $this->gcpResource = $gcpResource;
  }
  
  public function getGcpResource()
  {
    return $this->gcpResource;
  }
}


class_alias(TargetResource::class, 'Google_Service_Backupdr_TargetResource');
