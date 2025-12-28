<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchRequestImageQuery extends \Google\Model
{
  
  public $imageBytes;

  
  public function setImageBytes($imageBytes)
  {
    $this->imageBytes = $imageBytes;
  }
  
  public function getImageBytes()
  {
    return $this->imageBytes;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchRequestImageQuery::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchRequestImageQuery');
