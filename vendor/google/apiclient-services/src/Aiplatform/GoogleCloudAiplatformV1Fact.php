<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Fact extends \Google\Model
{
  protected $chunkType = GoogleCloudAiplatformV1RagChunk::class;
  protected $chunkDataType = '';
  
  public $query;
  
  public $score;
  
  public $summary;
  
  public $title;
  
  public $uri;
  
  public $vectorDistance;

  
  public function setChunk(GoogleCloudAiplatformV1RagChunk $chunk)
  {
    $this->chunk = $chunk;
  }
  
  public function getChunk()
  {
    return $this->chunk;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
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
  public function setVectorDistance($vectorDistance)
  {
    $this->vectorDistance = $vectorDistance;
  }
  public function getVectorDistance()
  {
    return $this->vectorDistance;
  }
}


class_alias(GoogleCloudAiplatformV1Fact::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Fact');
