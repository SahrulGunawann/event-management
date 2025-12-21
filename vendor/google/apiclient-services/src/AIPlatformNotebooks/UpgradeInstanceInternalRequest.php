<?php


namespace Google\Service\AIPlatformNotebooks;

class UpgradeInstanceInternalRequest extends \Google\Model
{
  
  public $type;
  
  public $vmId;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVmId($vmId)
  {
    $this->vmId = $vmId;
  }
  
  public function getVmId()
  {
    return $this->vmId;
  }
}


class_alias(UpgradeInstanceInternalRequest::class, 'Google_Service_AIPlatformNotebooks_UpgradeInstanceInternalRequest');
