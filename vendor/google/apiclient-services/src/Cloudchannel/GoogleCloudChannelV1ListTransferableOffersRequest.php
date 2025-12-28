<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListTransferableOffersRequest extends \Google\Model
{
  
  public $billingAccount;
  
  public $cloudIdentityId;
  
  public $customerName;
  
  public $languageCode;
  
  public $pageSize;
  
  public $pageToken;
  
  public $sku;

  
  public function setBillingAccount($billingAccount)
  {
    $this->billingAccount = $billingAccount;
  }
  
  public function getBillingAccount()
  {
    return $this->billingAccount;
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
  
  public function setSku($sku)
  {
    $this->sku = $sku;
  }
  
  public function getSku()
  {
    return $this->sku;
  }
}


class_alias(GoogleCloudChannelV1ListTransferableOffersRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListTransferableOffersRequest');
