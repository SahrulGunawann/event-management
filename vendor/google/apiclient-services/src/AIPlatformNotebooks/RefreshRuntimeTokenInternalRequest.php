<?php


namespace Google\Service\AIPlatformNotebooks;

class RefreshRuntimeTokenInternalRequest extends \Google\Model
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


class_alias(RefreshRuntimeTokenInternalRequest::class, 'Google_Service_AIPlatformNotebooks_RefreshRuntimeTokenInternalRequest');
