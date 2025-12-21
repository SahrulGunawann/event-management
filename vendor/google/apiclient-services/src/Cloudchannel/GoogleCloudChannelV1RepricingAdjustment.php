<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1RepricingAdjustment extends \Google\Model
{
  protected $percentageAdjustmentType = GoogleCloudChannelV1PercentageAdjustment::class;
  protected $percentageAdjustmentDataType = '';

  
  public function setPercentageAdjustment(GoogleCloudChannelV1PercentageAdjustment $percentageAdjustment)
  {
    $this->percentageAdjustment = $percentageAdjustment;
  }
  
  public function getPercentageAdjustment()
  {
    return $this->percentageAdjustment;
  }
}


class_alias(GoogleCloudChannelV1RepricingAdjustment::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1RepricingAdjustment');
