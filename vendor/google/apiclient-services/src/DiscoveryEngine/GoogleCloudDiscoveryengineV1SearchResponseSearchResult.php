<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponseSearchResult extends \Google\Model
{
  protected $chunkType = GoogleCloudDiscoveryengineV1Chunk::class;
  protected $chunkDataType = '';
  protected $documentType = GoogleCloudDiscoveryengineV1Document::class;
  protected $documentDataType = '';
  
  public $id;
  protected $modelScoresType = GoogleCloudDiscoveryengineV1DoubleList::class;
  protected $modelScoresDataType = 'map';
  protected $rankSignalsType = GoogleCloudDiscoveryengineV1SearchResponseSearchResultRankSignals::class;
  protected $rankSignalsDataType = '';

  
  public function setChunk(GoogleCloudDiscoveryengineV1Chunk $chunk)
  {
    $this->chunk = $chunk;
  }
  
  public function getChunk()
  {
    return $this->chunk;
  }
  
  public function setDocument(GoogleCloudDiscoveryengineV1Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setModelScores($modelScores)
  {
    $this->modelScores = $modelScores;
  }
  
  public function getModelScores()
  {
    return $this->modelScores;
  }
  
  public function setRankSignals(GoogleCloudDiscoveryengineV1SearchResponseSearchResultRankSignals $rankSignals)
  {
    $this->rankSignals = $rankSignals;
  }
  
  public function getRankSignals()
  {
    return $this->rankSignals;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchResponseSearchResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponseSearchResult');
