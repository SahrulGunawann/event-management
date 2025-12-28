<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingChunkRetrievedContext extends \Google\Model
{
  
  public $documentName;
  protected $ragChunkType = GoogleCloudAiplatformV1RagChunk::class;
  protected $ragChunkDataType = '';
  
  public $text;
  
  public $title;
  
  public $uri;

  
  public function setDocumentName($documentName)
  {
    $this->documentName = $documentName;
  }
  
  public function getDocumentName()
  {
    return $this->documentName;
  }
  
  public function setRagChunk(GoogleCloudAiplatformV1RagChunk $ragChunk)
  {
    $this->ragChunk = $ragChunk;
  }
  
  public function getRagChunk()
  {
    return $this->ragChunk;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingChunkRetrievedContext::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingChunkRetrievedContext');
