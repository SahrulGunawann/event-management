<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResultChunkInfo extends \Google\Model
{
  
  public $chunk;
  
  public $content;
  
  public $relevanceScore;

  
  public function setChunk($chunk)
  {
    $this->chunk = $chunk;
  }
  
  public function getChunk()
  {
    return $this->chunk;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setRelevanceScore($relevanceScore)
  {
    $this->relevanceScore = $relevanceScore;
  }
  
  public function getRelevanceScore()
  {
    return $this->relevanceScore;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResultChunkInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResultChunkInfo');
