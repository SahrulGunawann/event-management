<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataGroundingSupport extends \Google\Collection
{
  protected $collection_key = 'supportChunkIndices';
  
  public $claimText;
  
  public $supportChunkIndices;
  
  public $supportScore;

  
  public function setClaimText($claimText)
  {
    $this->claimText = $claimText;
  }
  
  public function getClaimText()
  {
    return $this->claimText;
  }
  
  public function setSupportChunkIndices($supportChunkIndices)
  {
    $this->supportChunkIndices = $supportChunkIndices;
  }
  
  public function getSupportChunkIndices()
  {
    return $this->supportChunkIndices;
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


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataGroundingSupport::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataGroundingSupport');
