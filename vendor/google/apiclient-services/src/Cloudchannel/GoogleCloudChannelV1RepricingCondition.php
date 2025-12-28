<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1RepricingCondition extends \Google\Model
{
  protected $skuGroupConditionType = GoogleCloudChannelV1SkuGroupCondition::class;
  protected $skuGroupConditionDataType = '';

  
  public function setSkuGroupCondition(GoogleCloudChannelV1SkuGroupCondition $skuGroupCondition)
  {
    $this->skuGroupCondition = $skuGroupCondition;
  }
  
  public function getSkuGroupCondition()
  {
    return $this->skuGroupCondition;
  }
}


class_alias(GoogleCloudChannelV1RepricingCondition::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1RepricingCondition');
