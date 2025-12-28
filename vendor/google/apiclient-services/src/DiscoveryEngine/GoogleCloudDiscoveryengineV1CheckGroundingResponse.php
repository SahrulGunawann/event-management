<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CheckGroundingResponse extends \Google\Collection
{
  protected $collection_key = 'claims';
  protected $citedChunksType = GoogleCloudDiscoveryengineV1FactChunk::class;
  protected $citedChunksDataType = 'array';
  protected $citedFactsType = GoogleCloudDiscoveryengineV1CheckGroundingResponseCheckGroundingFactChunk::class;
  protected $citedFactsDataType = 'array';
  protected $claimsType = GoogleCloudDiscoveryengineV1CheckGroundingResponseClaim::class;
  protected $claimsDataType = 'array';
  
  public $supportScore;

  
  public function setCitedChunks($citedChunks)
  {
    $this->citedChunks = $citedChunks;
  }
  
  public function getCitedChunks()
  {
    return $this->citedChunks;
  }
  
  public function setCitedFacts($citedFacts)
  {
    $this->citedFacts = $citedFacts;
  }
  
  public function getCitedFacts()
  {
    return $this->citedFacts;
  }
  
  public function setClaims($claims)
  {
    $this->claims = $claims;
  }
  
  public function getClaims()
  {
    return $this->claims;
  }
  
  public function setSupportScore($supportScore)
  {
    $this->supportScore = $supportScore;
  }
  
  public function getSupportScore()
  {
    return $this->supportScore;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CheckGroundingResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CheckGroundingResponse');
