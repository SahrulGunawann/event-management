<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1TransferEntitlementsToGoogleRequest extends \Google\Collection
{
  protected $collection_key = 'entitlements';
  protected $entitlementsType = GoogleCloudChannelV1Entitlement::class;
  protected $entitlementsDataType = 'array';
  
  public $requestId;

  
  public function setEntitlements($entitlements)
  {
    $this->entitlements = $entitlements;
  }
  
  public function getEntitlements()
  {
    return $this->entitlements;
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


class_alias(GoogleCloudChannelV1TransferEntitlementsToGoogleRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1TransferEntitlementsToGoogleRequest');
