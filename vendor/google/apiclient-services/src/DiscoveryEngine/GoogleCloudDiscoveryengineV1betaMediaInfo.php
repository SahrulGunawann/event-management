<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaMediaInfo extends \Google\Model
{
  
  public $mediaProgressDuration;
  
  public $mediaProgressPercentage;

  
  public function setMediaProgressDuration($mediaProgressDuration)
  {
    $this->mediaProgressDuration = $mediaProgressDuration;
  }
  
  public function getMediaProgressDuration()
  {
    return $this->mediaProgressDuration;
  }
  
  public function setMediaProgressPercentage($mediaProgressPercentage)
  {
    $this->mediaProgressPercentage = $mediaProgressPercentage;
  }
  
  public function getMediaProgressPercentage()
  {
    return $this->mediaProgressPercentage;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaMediaInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaMediaInfo');
