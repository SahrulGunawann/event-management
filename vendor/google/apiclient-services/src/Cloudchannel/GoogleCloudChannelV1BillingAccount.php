<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1BillingAccount extends \Google\Model
{
  
  public $createTime;
  
  public $currencyCode;
  
  public $displayName;
  
  public $name;
  
  public $regionCode;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(GoogleCloudChannelV1BillingAccount::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1BillingAccount');
