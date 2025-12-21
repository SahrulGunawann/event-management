<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponseSearchResultRankSignals extends \Google\Collection
{
  protected $collection_key = 'customSignals';
  
  public $boostingFactor;
  protected $customSignalsType = GoogleCloudDiscoveryengineV1SearchResponseSearchResultRankSignalsCustomSignal::class;
  protected $customSignalsDataType = 'array';
  
  public $defaultRank;
  
  public $documentAge;
  
  public $keywordSimilarityScore;
  
  public $pctrRank;
  
  public $relevanceScore;
  
  public $semanticSimilarityScore;
  
  public $topicalityRank;

  
  public function setBoostingFactor($boostingFactor)
  {
    $this->boostingFactor = $boostingFactor;
  }
  
  public function getBoostingFactor()
  {
    return $this->boostingFactor;
  }
  
  public function setCustomSignals($customSignals)
  {
    $this->customSignals = $customSignals;
  }
  
  public function getCustomSignals()
  {
    return $this->customSignals;
  }
  
  public function setDefaultRank($defaultRank)
  {
    $this->defaultRank = $defaultRank;
  }
  
  public function getDefaultRank()
  {
    return $this->defaultRank;
  }
  
  public function setDocumentAge($documentAge)
  {
    $this->documentAge = $documentAge;
  }
  
  public function getDocumentAge()
  {
    return $this->documentAge;
  }
  
  public function setKeywordSimilarityScore($keywordSimilarityScore)
  {
    $this->keywordSimilarityScore = $keywordSimilarityScore;
  }
  
  public function getKeywordSimilarityScore()
  {
    return $this->keywordSimilarityScore;
  }
  
  public function setPctrRank($pctrRank)
  {
    $this->pctrRank = $pctrRank;
  }
  
  public function getPctrRank()
  {
    return $this->pctrRank;
  }
  
  public function setRelevanceScore($relevanceScore)
  {
    $this->relevanceScore = $relevanceScore;
  }
  
  public function getRelevanceScore()
  {
    return $this->relevanceScore;
  }
  
  public function setSemanticSimilarityScore($semanticSimilarityScore)
  {
    $this->semanticSimilarityScore = $semanticSimilarityScore;
  }
  
  public function getSemanticSimilarityScore()
  {
    return $this->semanticSimilarityScore;
  }
  
  public function setTopicalityRank($topicalityRank)
  {
    $this->topicalityRank = $topicalityRank;
  }
  
  public function getTopicalityRank()
  {
    return $this->topicalityRank;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchResponseSearchResultRankSignals::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponseSearchResultRankSignals');
