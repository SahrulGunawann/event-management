<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ActivateEntitlementRequest extends \Google\Model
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


class_alias(GoogleCloudChannelV1ActivateEntitlementRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ActivateEntitlementRequest');
