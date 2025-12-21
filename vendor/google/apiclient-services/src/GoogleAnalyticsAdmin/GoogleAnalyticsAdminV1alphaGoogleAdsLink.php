<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaGoogleAdsLink extends \Google\Model
{
  
  public $adsPersonalizationEnabled;
  
  public $canManageClients;
  
  public $createTime;
  
  public $creatorEmailAddress;
  
  public $customerId;
  
  public $name;
  
  public $updateTime;

  
  public function setAdsPersonalizationEnabled($adsPersonalizationEnabled)
  {
    $this->adsPersonalizationEnabled = $adsPersonalizationEnabled;
  }
  
  public function getAdsPersonalizationEnabled()
  {
    return $this->adsPersonalizationEnabled;
  }
  
  public function setCanManageClients($canManageClients)
  {
    $this->canManageClients = $canManageClients;
  }
  
  public function getCanManageClients()
  {
    return $this->canManageClients;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorEmailAddress($creatorEmailAddress)
  {
    $this->creatorEmailAddress = $creatorEmailAddress;
  }
  
  public function getCreatorEmailAddress()
  {
    return $this->creatorEmailAddress;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaGoogleAdsLink::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaGoogleAdsLink');
