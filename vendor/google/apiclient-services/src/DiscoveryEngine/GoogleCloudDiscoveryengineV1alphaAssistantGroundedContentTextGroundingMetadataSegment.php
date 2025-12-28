<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataSegment extends \Google\Collection
{
  protected $collection_key = 'referenceIndices';
  
  public $endIndex;
  
  public $groundingScore;
  
  public $referenceIndices;
  
  public $startIndex;
  
  public $text;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setGroundingScore($groundingScore)
  {
    $this->groundingScore = $groundingScore;
  }
  
  public function getGroundingScore()
  {
    return $this->groundingScore;
  }
  
  public function setReferenceIndices($referenceIndices)
  {
    $this->referenceIndices = $referenceIndices;
  }
  
  public function getReferenceIndices()
  {
    return $this->referenceIndices;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataSegment::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataSegment');
