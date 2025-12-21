<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1TransferEntitlementsRequest extends \Google\Collection
{
  protected $collection_key = 'entitlements';
  
  public $authToken;
  protected $entitlementsType = GoogleCloudChannelV1Entitlement::class;
  protected $entitlementsDataType = 'array';
  
  public $requestId;

  
  public function setAuthToken($authToken)
  {
    $this->authToken = $authToken;
  }
  
  public function getAuthToken()
  {
    return $this->authToken;
  }
  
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


class_alias(GoogleCloudChannelV1TransferEntitlementsRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1TransferEntitlementsRequest');
