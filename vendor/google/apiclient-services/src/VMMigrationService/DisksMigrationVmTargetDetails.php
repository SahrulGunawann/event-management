<?php


namespace Google\Service\VMMigrationService;

class DisksMigrationVmTargetDetails extends \Google\Model
{
  
  public $vmUri;

  
  public function setVmUri($vmUri)
  {
    $this->vmUri = $vmUri;
  }
  
  public function getVmUri()
  {
    return $this->vmUri;
  }
}


class_alias(DisksMigrationVmTargetDetails::class, 'Google_Service_VMMigrationService_DisksMigrationVmTargetDetails');
