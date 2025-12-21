<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Product extends \Google\Model
{
  protected $marketingInfoType = GoogleCloudChannelV1MarketingInfo::class;
  protected $marketingInfoDataType = '';
  
  public $name;

  
  public function setMarketingInfo(GoogleCloudChannelV1MarketingInfo $marketingInfo)
  {
    $this->marketingInfo = $marketingInfo;
  }
  
  public function getMarketingInfo()
  {
    return $this->marketingInfo;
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


class_alias(GoogleCloudChannelV1Product::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Product');
