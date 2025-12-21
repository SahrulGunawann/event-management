<?php


namespace Google\Service\YouTube;

class ChannelToStoreLinkDetails extends \Google\Model
{
  protected $billingDetailsType = ChannelToStoreLinkDetailsBillingDetails::class;
  protected $billingDetailsDataType = '';
  protected $merchantAffiliateProgramDetailsType = ChannelToStoreLinkDetailsMerchantAffiliateProgramDetails::class;
  protected $merchantAffiliateProgramDetailsDataType = '';
  
  public $merchantId;
  
  public $storeName;
  
  public $storeUrl;

  
  public function setBillingDetails(ChannelToStoreLinkDetailsBillingDetails $billingDetails)
  {
    $this->billingDetails = $billingDetails;
  }
  
  public function getBillingDetails()
  {
    return $this->billingDetails;
  }
  
  public function setMerchantAffiliateProgramDetails(ChannelToStoreLinkDetailsMerchantAffiliateProgramDetails $merchantAffiliateProgramDetails)
  {
    $this->merchantAffiliateProgramDetails = $merchantAffiliateProgramDetails;
  }
  
  public function getMerchantAffiliateProgramDetails()
  {
    return $this->merchantAffiliateProgramDetails;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setStoreName($storeName)
  {
    $this->storeName = $storeName;
  }
  
  public function getStoreName()
  {
    return $this->storeName;
  }
  
  public function setStoreUrl($storeUrl)
  {
    $this->storeUrl = $storeUrl;
  }
  
  public function getStoreUrl()
  {
    return $this->storeUrl;
  }
}


class_alias(ChannelToStoreLinkDetails::class, 'Google_Service_YouTube_ChannelToStoreLinkDetails');
