<?php


namespace Google\Service\AIPlatformNotebooks;

class UpgradeRuntimeRequest extends \Google\Model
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


class_alias(UpgradeRuntimeRequest::class, 'Google_Service_AIPlatformNotebooks_UpgradeRuntimeRequest');
