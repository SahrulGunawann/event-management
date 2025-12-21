<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1CloudIdentityCustomerAccount extends \Google\Model
{
  
  public const CUSTOMER_TYPE_CUSTOMER_TYPE_UNSPECIFIED = 'CUSTOMER_TYPE_UNSPECIFIED';
  
  public const CUSTOMER_TYPE_DOMAIN = 'DOMAIN';
  
  public const CUSTOMER_TYPE_TEAM = 'TEAM';
  
  public $channelPartnerCloudIdentityId;
  
  public $customerCloudIdentityId;
  
  public $customerName;
  
  public $customerType;
  
  public $existing;
  
  public $owned;

  
  public function setChannelPartnerCloudIdentityId($channelPartnerCloudIdentityId)
  {
    $this->channelPartnerCloudIdentityId = $channelPartnerCloudIdentityId;
  }
  
  public function getChannelPartnerCloudIdentityId()
  {
    return $this->channelPartnerCloudIdentityId;
  }
  
  public function setCustomerCloudIdentityId($customerCloudIdentityId)
  {
    $this->customerCloudIdentityId = $customerCloudIdentityId;
  }
  
  public function getCustomerCloudIdentityId()
  {
    return $this->customerCloudIdentityId;
  }
  
  public function setCustomerName($customerName)
  {
    $this->customerName = $customerName;
  }
  
  public function getCustomerName()
  {
    return $this->customerName;
  }
  
  public function setCustomerType($customerType)
  {
    $this->customerType = $customerType;
  }
  
  public function getCustomerType()
  {
    return $this->customerType;
  }
  
  public function setExisting($existing)
  {
    $this->existing = $existing;
  }
  
  public function getExisting()
  {
    return $this->existing;
  }
  
  public function setOwned($owned)
  {
    $this->owned = $owned;
  }
  
  public function getOwned()
  {
    return $this->owned;
  }
}


class_alias(GoogleCloudChannelV1CloudIdentityCustomerAccount::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1CloudIdentityCustomerAccount');
