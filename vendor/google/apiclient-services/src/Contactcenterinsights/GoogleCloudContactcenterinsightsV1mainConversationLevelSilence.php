<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainConversationLevelSilence extends \Google\Model
{
  
  public $silenceDuration;
  
  public $silencePercentage;

  
  public function setSilenceDuration($silenceDuration)
  {
    $this->silenceDuration = $silenceDuration;
  }
  
  public function getSilenceDuration()
  {
    return $this->silenceDuration;
  }
  
  public function setSilencePercentage($silencePercentage)
  {
    $this->silencePercentage = $silencePercentage;
  }
  
  public function getSilencePercentage()
  {
    return $this->silencePercentage;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainConversationLevelSilence::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainConversationLevelSilence');
