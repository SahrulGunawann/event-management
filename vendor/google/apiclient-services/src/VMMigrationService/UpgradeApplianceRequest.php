<?php


namespace Google\Service\VMMigrationService;

class UpgradeApplianceRequest extends \Google\Model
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


class_alias(UpgradeApplianceRequest::class, 'Google_Service_VMMigrationService_UpgradeApplianceRequest');
