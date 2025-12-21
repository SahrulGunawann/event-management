<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCheckGroundingRequest extends \Google\Collection
{
  protected $collection_key = 'facts';
  
  public $answerCandidate;
  protected $factsType = GoogleCloudDiscoveryengineV1betaGroundingFact::class;
  protected $factsDataType = 'array';
  protected $groundingSpecType = GoogleCloudDiscoveryengineV1betaCheckGroundingSpec::class;
  protected $groundingSpecDataType = '';

  
  public function setAnswerCandidate($answerCandidate)
  {
    $this->answerCandidate = $answerCandidate;
  }
  
  public function getAnswerCandidate()
  {
    return $this->answerCandidate;
  }
  
  public function setFacts($facts)
  {
    $this->facts = $facts;
  }
  
  public function getFacts()
  {
    return $this->facts;
  }
  
  public function setGroundingSpec(GoogleCloudDiscoveryengineV1betaCheckGroundingSpec $groundingSpec)
  {
    $this->groundingSpec = $groundingSpec;
  }
  
  public function getGroundingSpec()
  {
    return $this->groundingSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaCheckGroundingRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCheckGroundingRequest');
