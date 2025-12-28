<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CheckGroundingRequest extends \Google\Collection
{
  protected $collection_key = 'facts';
  
  public $answerCandidate;
  protected $factsType = GoogleCloudDiscoveryengineV1GroundingFact::class;
  protected $factsDataType = 'array';
  protected $groundingSpecType = GoogleCloudDiscoveryengineV1CheckGroundingSpec::class;
  protected $groundingSpecDataType = '';
  
  public $userLabels;

  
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
  
  public function setGroundingSpec(GoogleCloudDiscoveryengineV1CheckGroundingSpec $groundingSpec)
  {
    $this->groundingSpec = $groundingSpec;
  }
  
  public function getGroundingSpec()
  {
    return $this->groundingSpec;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CheckGroundingRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CheckGroundingRequest');
