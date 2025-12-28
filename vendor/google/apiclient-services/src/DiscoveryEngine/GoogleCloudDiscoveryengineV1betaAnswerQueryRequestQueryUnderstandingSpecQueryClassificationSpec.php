<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryClassificationSpec extends \Google\Collection
{
  protected $collection_key = 'types';
  
  public $types;

  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryClassificationSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryRequestQueryUnderstandingSpecQueryClassificationSpec');
