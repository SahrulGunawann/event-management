<?php


namespace Google\Service\Walletobjects;

class Issuer extends \Google\Model
{
  protected $callbackOptionsType = CallbackOptions::class;
  protected $callbackOptionsDataType = '';
  protected $contactInfoType = IssuerContactInfo::class;
  protected $contactInfoDataType = '';
  
  public $homepageUrl;
  
  public $issuerId;
  
  public $name;
  protected $smartTapMerchantDataType = SmartTapMerchantData::class;
  protected $smartTapMerchantDataDataType = '';

  
  public function setCallbackOptions(CallbackOptions $callbackOptions)
  {
    $this->callbackOptions = $callbackOptions;
  }
  
  public function getCallbackOptions()
  {
    return $this->callbackOptions;
  }
  
  public function setContactInfo(IssuerContactInfo $contactInfo)
  {
    $this->contactInfo = $contactInfo;
  }
  
  public function getContactInfo()
  {
    return $this->contactInfo;
  }
  
  public function setHomepageUrl($homepageUrl)
  {
    $this->homepageUrl = $homepageUrl;
  }
  
  public function getHomepageUrl()
  {
    return $this->homepageUrl;
  }
  
  public function setIssuerId($issuerId)
  {
    $this->issuerId = $issuerId;
  }
  
  public function getIssuerId()
  {
    return $this->issuerId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSmartTapMerchantData(SmartTapMerchantData $smartTapMerchantData)
  {
    $this->smartTapMerchantData = $smartTapMerchantData;
  }
  
  public function getSmartTapMerchantData()
  {
    return $this->smartTapMerchantData;
  }
}


class_alias(Issuer::class, 'Google_Service_Walletobjects_Issuer');
