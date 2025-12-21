<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ChannelPartnerRepricingConfig extends \Google\Model
{
  
  public $name;
  protected $repricingConfigType = GoogleCloudChannelV1RepricingConfig::class;
  protected $repricingConfigDataType = '';
  
  public $updateTime;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRepricingConfig(GoogleCloudChannelV1RepricingConfig $repricingConfig)
  {
    $this->repricingConfig = $repricingConfig;
  }
  
  public function getRepricingConfig()
  {
    return $this->repricingConfig;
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


class_alias(GoogleCloudChannelV1ChannelPartnerRepricingConfig::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ChannelPartnerRepricingConfig');
