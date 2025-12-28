<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingChunkMaps extends \Google\Model
{
  protected $placeAnswerSourcesType = GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSources::class;
  protected $placeAnswerSourcesDataType = '';
  
  public $placeId;
  
  public $text;
  
  public $title;
  
  public $uri;

  
  public function setPlaceAnswerSources(GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSources $placeAnswerSources)
  {
    $this->placeAnswerSources = $placeAnswerSources;
  }
  
  public function getPlaceAnswerSources()
  {
    return $this->placeAnswerSources;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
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


class_alias(GoogleCloudAiplatformV1GroundingChunkMaps::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingChunkMaps');
