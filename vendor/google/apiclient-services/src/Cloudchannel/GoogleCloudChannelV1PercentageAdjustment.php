<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1PercentageAdjustment extends \Google\Model
{
  protected $percentageType = GoogleTypeDecimal::class;
  protected $percentageDataType = '';

  
  public function setPercentage(GoogleTypeDecimal $percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
}


class_alias(GoogleCloudChannelV1PercentageAdjustment::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1PercentageAdjustment');
