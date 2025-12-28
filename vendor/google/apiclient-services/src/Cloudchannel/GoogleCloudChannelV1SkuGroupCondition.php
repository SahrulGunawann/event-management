<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1SkuGroupCondition extends \Google\Model
{
  
  public $skuGroup;

  
  public function setSkuGroup($skuGroup)
  {
    $this->skuGroup = $skuGroup;
  }
  
  public function getSkuGroup()
  {
    return $this->skuGroup;
  }
}


class_alias(GoogleCloudChannelV1SkuGroupCondition::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1SkuGroupCondition');
