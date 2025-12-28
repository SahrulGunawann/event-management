<?php


namespace Google\Service\VMwareEngine;

class RepairManagementDnsZoneBindingRequest extends \Google\Model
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


class_alias(RepairManagementDnsZoneBindingRequest::class, 'Google_Service_VMwareEngine_RepairManagementDnsZoneBindingRequest');
