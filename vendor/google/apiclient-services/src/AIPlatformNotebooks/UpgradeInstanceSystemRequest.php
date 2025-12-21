<?php


namespace Google\Service\AIPlatformNotebooks;

class UpgradeInstanceSystemRequest extends \Google\Model
{
  
  public $vmId;

  
  public function setVmId($vmId)
  {
    $this->vmId = $vmId;
  }
  
  public function getVmId()
  {
    return $this->vmId;
  }
}


class_alias(UpgradeInstanceSystemRequest::class, 'Google_Service_AIPlatformNotebooks_UpgradeInstanceSystemRequest');
