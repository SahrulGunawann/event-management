<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaRecommendResponseRecommendationResult extends \Google\Model
{
  protected $documentType = GoogleCloudDiscoveryengineV1betaDocument::class;
  protected $documentDataType = '';
  
  public $id;
  
  public $metadata;

  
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
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaRecommendResponseRecommendationResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaRecommendResponseRecommendationResult');
