<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaRecommendResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $attributionToken;
  
  public $missingIds;
  protected $resultsType = GoogleCloudDiscoveryengineV1betaRecommendResponseRecommendationResult::class;
  protected $resultsDataType = 'array';
  
  public $validateOnly;

  
  public function setAttributionToken($attributionToken)
  {
    $this->attributionToken = $attributionToken;
  }
  
  public function getAttributionToken()
  {
    return $this->attributionToken;
  }
  
  public function setMissingIds($missingIds)
  {
    $this->missingIds = $missingIds;
  }
  
  public function getMissingIds()
  {
    return $this->missingIds;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaRecommendResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaRecommendResponse');
