<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCheckGroundingResponse extends \Google\Collection
{
  protected $collection_key = 'claims';
  protected $citedChunksType = GoogleCloudDiscoveryengineV1betaFactChunk::class;
  protected $citedChunksDataType = 'array';
  protected $claimsType = GoogleCloudDiscoveryengineV1betaCheckGroundingResponseClaim::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaCheckGroundingResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCheckGroundingResponse');
