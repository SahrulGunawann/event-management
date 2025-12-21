<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1CreateEntitlementRequest extends \Google\Model
{
  protected $entitlementType = GoogleCloudChannelV1Entitlement::class;
  protected $entitlementDataType = '';
  
  public $requestId;

  
  public function setEntitlement(GoogleCloudChannelV1Entitlement $entitlement)
  {
    $this->entitlement = $entitlement;
  }
  
  public function getEntitlement()
  {
    return $this->entitlement;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleCloudChannelV1CreateEntitlementRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1CreateEntitlementRequest');
