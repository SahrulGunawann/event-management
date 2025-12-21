<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingChunk extends \Google\Model
{
  protected $mapsType = GoogleCloudAiplatformV1GroundingChunkMaps::class;
  protected $mapsDataType = '';
  protected $retrievedContextType = GoogleCloudAiplatformV1GroundingChunkRetrievedContext::class;
  protected $retrievedContextDataType = '';
  protected $webType = GoogleCloudAiplatformV1GroundingChunkWeb::class;
  protected $webDataType = '';

  
  public function setMaps(GoogleCloudAiplatformV1GroundingChunkMaps $maps)
  {
    $this->maps = $maps;
  }
  
  public function getMaps()
  {
    return $this->maps;
  }
  
  public function setRetrievedContext(GoogleCloudAiplatformV1GroundingChunkRetrievedContext $retrievedContext)
  {
    $this->retrievedContext = $retrievedContext;
  }
  
  public function getRetrievedContext()
  {
    return $this->retrievedContext;
  }
  
  public function setWeb(GoogleCloudAiplatformV1GroundingChunkWeb $web)
  {
    $this->web = $web;
  }
  
  public function getWeb()
  {
    return $this->web;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingChunk::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingChunk');
