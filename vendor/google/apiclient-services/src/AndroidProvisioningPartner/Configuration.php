<?php


namespace Google\Service\AndroidProvisioningPartner;

class Configuration extends \Google\Model
{
  
  public $companyName;
  
  public $configurationId;
  
  public $configurationName;
  
  public $contactEmail;
  
  public $contactPhone;
  
  public $customMessage;
  
  public $dpcExtras;
  
  public $dpcResourcePath;
  
  public $forcedResetTime;
  
  public $isDefault;
  
  public $name;

  
  public function setCompanyName($companyName)
  {
    $this->companyName = $companyName;
  }
  
  public function getCompanyName()
  {
    return $this->companyName;
  }
  
  public function setConfigurationId($configurationId)
  {
    $this->configurationId = $configurationId;
  }
  
  public function getConfigurationId()
  {
    return $this->configurationId;
  }
  
  public function setConfigurationName($configurationName)
  {
    $this->configurationName = $configurationName;
  }
  
  public function getConfigurationName()
  {
    return $this->configurationName;
  }
  
  public function setContactEmail($contactEmail)
  {
    $this->contactEmail = $contactEmail;
  }
  
  public function getContactEmail()
  {
    return $this->contactEmail;
  }
  
  public function setContactPhone($contactPhone)
  {
    $this->contactPhone = $contactPhone;
  }
  
  public function getContactPhone()
  {
    return $this->contactPhone;
  }
  
  public function setCustomMessage($customMessage)
  {
    $this->customMessage = $customMessage;
  }
  
  public function getCustomMessage()
  {
    return $this->customMessage;
  }
  
  public function setDpcExtras($dpcExtras)
  {
    $this->dpcExtras = $dpcExtras;
  }
  
  public function getDpcExtras()
  {
    return $this->dpcExtras;
  }
  
  public function setDpcResourcePath($dpcResourcePath)
  {
    $this->dpcResourcePath = $dpcResourcePath;
  }
  
  public function getDpcResourcePath()
  {
    return $this->dpcResourcePath;
  }
  
  public function setForcedResetTime($forcedResetTime)
  {
    $this->forcedResetTime = $forcedResetTime;
  }
  
  public function getForcedResetTime()
  {
    return $this->forcedResetTime;
  }
  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Configuration::class, 'Google_Service_AndroidProvisioningPartner_Configuration');
