<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfo extends \Google\Collection
{
  protected $collection_key = 'failureReasons';
  protected $failureReasonsType = GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfoFailureReason::class;
  protected $failureReasonsDataType = 'array';
  
  public $uri;

  
  public function setFailureReasons($failureReasons)
  {
    $this->failureReasons = $failureReasons;
  }
  
  public function getFailureReasons()
  {
    return $this->failureReasons;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfo');
