<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchRequestImageQuery extends \Google\Model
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


class_alias(GoogleCloudDiscoveryengineV1betaSearchRequestImageQuery::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchRequestImageQuery');
