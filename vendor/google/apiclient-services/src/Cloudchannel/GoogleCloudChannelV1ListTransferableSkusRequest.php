<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListTransferableSkusRequest extends \Google\Model
{
  
  public $authToken;
  
  public $cloudIdentityId;
  
  public $customerName;
  
  public $languageCode;
  
  public $pageSize;
  
  public $pageToken;

  
  public function setAuthToken($authToken)
  {
    $this->authToken = $authToken;
  }
  
  public function getAuthToken()
  {
    return $this->authToken;
  }
  
  public function setCloudIdentityId($cloudIdentityId)
  {
    $this->cloudIdentityId = $cloudIdentityId;
  }
  
  public function getCloudIdentityId()
  {
    return $this->cloudIdentityId;
  }
  
  public function setCustomerName($customerName)
  {
    $this->customerName = $customerName;
  }
  
  public function getCustomerName()
  {
    return $this->customerName;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
}


class_alias(GoogleCloudChannelV1ListTransferableSkusRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListTransferableSkusRequest');
