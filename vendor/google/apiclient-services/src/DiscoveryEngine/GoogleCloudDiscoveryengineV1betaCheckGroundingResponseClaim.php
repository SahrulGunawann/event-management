<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCheckGroundingResponseClaim extends \Google\Collection
{
  protected $collection_key = 'citationIndices';
  
  public $citationIndices;
  
  public $claimText;
  
  public $endPos;
  
  public $startPos;

  
  public function setCitationIndices($citationIndices)
  {
    $this->citationIndices = $citationIndices;
  }
  
  public function getCitationIndices()
  {
    return $this->citationIndices;
  }
  
  public function setClaimText($claimText)
  {
    $this->claimText = $claimText;
  }
  
  public function getClaimText()
  {
    return $this->claimText;
  }
  
  public function setEndPos($endPos)
  {
    $this->endPos = $endPos;
  }
  
  public function getEndPos()
  {
    return $this->endPos;
  }
  
  public function setStartPos($startPos)
  {
    $this->startPos = $startPos;
  }
  
  public function getStartPos()
  {
    return $this->startPos;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaCheckGroundingResponseClaim::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCheckGroundingResponseClaim');
