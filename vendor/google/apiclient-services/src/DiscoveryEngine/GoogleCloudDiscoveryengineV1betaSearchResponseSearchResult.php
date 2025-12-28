<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseSearchResult extends \Google\Model
{
  protected $documentType = GoogleCloudDiscoveryengineV1betaDocument::class;
  protected $documentDataType = '';
  
  public $id;
  protected $modelScoresType = GoogleCloudDiscoveryengineV1betaDoubleList::class;
  protected $modelScoresDataType = 'map';

  
  public function setDocument(GoogleCloudDiscoveryengineV1betaDocument $document)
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
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseSearchResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseSearchResult');
