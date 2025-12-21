<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GroundedGenerationContentPart extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GroundedGenerationContentPart::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GroundedGenerationContentPart');
