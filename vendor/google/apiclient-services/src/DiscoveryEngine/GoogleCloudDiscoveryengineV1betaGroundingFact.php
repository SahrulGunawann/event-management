<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaGroundingFact extends \Google\Model
{
  
  public $attributes;
  
  public $factText;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setFactText($factText)
  {
    $this->factText = $factText;
  }
  
  public function getFactText()
  {
    return $this->factText;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaGroundingFact::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaGroundingFact');
