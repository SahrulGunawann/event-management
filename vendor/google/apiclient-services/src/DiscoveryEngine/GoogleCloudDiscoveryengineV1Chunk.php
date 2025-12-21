<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Chunk extends \Google\Collection
{
  protected $collection_key = 'dataUrls';
  
  public $annotationContents;
  protected $annotationMetadataType = GoogleCloudDiscoveryengineV1ChunkAnnotationMetadata::class;
  protected $annotationMetadataDataType = 'array';
  protected $chunkMetadataType = GoogleCloudDiscoveryengineV1ChunkChunkMetadata::class;
  protected $chunkMetadataDataType = '';
  
  public $content;
  
  public $dataUrls;
  
  public $derivedStructData;
  protected $documentMetadataType = GoogleCloudDiscoveryengineV1ChunkDocumentMetadata::class;
  protected $documentMetadataDataType = '';
  
  public $id;
  
  public $name;
  protected $pageSpanType = GoogleCloudDiscoveryengineV1ChunkPageSpan::class;
  protected $pageSpanDataType = '';
  
  public $relevanceScore;

  
  public function setAnnotationContents($annotationContents)
  {
    $this->annotationContents = $annotationContents;
  }
  
  public function getAnnotationContents()
  {
    return $this->annotationContents;
  }
  
  public function setAnnotationMetadata($annotationMetadata)
  {
    $this->annotationMetadata = $annotationMetadata;
  }
  
  public function getAnnotationMetadata()
  {
    return $this->annotationMetadata;
  }
  
  public function setChunkMetadata(GoogleCloudDiscoveryengineV1ChunkChunkMetadata $chunkMetadata)
  {
    $this->chunkMetadata = $chunkMetadata;
  }
  
  public function getChunkMetadata()
  {
    return $this->chunkMetadata;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDataUrls($dataUrls)
  {
    $this->dataUrls = $dataUrls;
  }
  
  public function getDataUrls()
  {
    return $this->dataUrls;
  }
  
  public function setDerivedStructData($derivedStructData)
  {
    $this->derivedStructData = $derivedStructData;
  }
  
  public function getDerivedStructData()
  {
    return $this->derivedStructData;
  }
  
  public function setDocumentMetadata(GoogleCloudDiscoveryengineV1ChunkDocumentMetadata $documentMetadata)
  {
    $this->documentMetadata = $documentMetadata;
  }
  
  public function getDocumentMetadata()
  {
    return $this->documentMetadata;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPageSpan(GoogleCloudDiscoveryengineV1ChunkPageSpan $pageSpan)
  {
    $this->pageSpan = $pageSpan;
  }
  
  public function getPageSpan()
  {
    return $this->pageSpan;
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


class_alias(GoogleCloudDiscoveryengineV1Chunk::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Chunk');
