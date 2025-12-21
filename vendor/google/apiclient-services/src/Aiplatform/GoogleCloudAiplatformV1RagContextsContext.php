<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagContextsContext extends \Google\Model
{
  protected $chunkType = GoogleCloudAiplatformV1RagChunk::class;
  protected $chunkDataType = '';
  
  public $score;
  
  public $sourceDisplayName;
  
  public $sourceUri;
  
  public $text;

  
  public function setChunk(GoogleCloudAiplatformV1RagChunk $chunk)
  {
    $this->chunk = $chunk;
  }
  
  public function getChunk()
  {
    return $this->chunk;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSourceDisplayName($sourceDisplayName)
  {
    $this->sourceDisplayName = $sourceDisplayName;
  }
  
  public function getSourceDisplayName()
  {
    return $this->sourceDisplayName;
  }
  
  public function setSourceUri($sourceUri)
  {
    $this->sourceUri = $sourceUri;
  }
  
  public function getSourceUri()
  {
    return $this->sourceUri;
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


class_alias(GoogleCloudAiplatformV1RagContextsContext::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagContextsContext');
