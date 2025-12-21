<?php


namespace Google\Service\ShoppingContent;

class LiasettingsCustomBatchRequestEntry extends \Google\Model
{
  
  public $accountId;
  
  public $batchId;
  
  public $contactEmail;
  
  public $contactName;
  
  public $country;
  
  public $gmbEmail;
  protected $liaSettingsType = LiaSettings::class;
  protected $liaSettingsDataType = '';
  
  public $merchantId;
  
  public $method;
  protected $omnichannelExperienceType = LiaOmnichannelExperience::class;
  protected $omnichannelExperienceDataType = '';
  
  public $posDataProviderId;
  
  public $posExternalAccountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setContactEmail($contactEmail)
  {
    $this->contactEmail = $contactEmail;
  }
  
  public function getContactEmail()
  {
    return $this->contactEmail;
  }
  
  public function setContactName($contactName)
  {
    $this->contactName = $contactName;
  }
  
  public function getContactName()
  {
    return $this->contactName;
  }
  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setGmbEmail($gmbEmail)
  {
    $this->gmbEmail = $gmbEmail;
  }
  
  public function getGmbEmail()
  {
    return $this->gmbEmail;
  }
  
  public function setLiaSettings(LiaSettings $liaSettings)
  {
    $this->liaSettings = $liaSettings;
  }
  
  public function getLiaSettings()
  {
    return $this->liaSettings;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setOmnichannelExperience(LiaOmnichannelExperience $omnichannelExperience)
  {
    $this->omnichannelExperience = $omnichannelExperience;
  }
  
  public function getOmnichannelExperience()
  {
    return $this->omnichannelExperience;
  }
  
  public function setPosDataProviderId($posDataProviderId)
  {
    $this->posDataProviderId = $posDataProviderId;
  }
  
  public function getPosDataProviderId()
  {
    return $this->posDataProviderId;
  }
  
  public function setPosExternalAccountId($posExternalAccountId)
  {
    $this->posExternalAccountId = $posExternalAccountId;
  }
  
  public function getPosExternalAccountId()
  {
    return $this->posExternalAccountId;
  }
}


class_alias(LiasettingsCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_LiasettingsCustomBatchRequestEntry');
