<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Examples extends \Google\Model
{
  protected $exampleGcsSourceType = GoogleCloudAiplatformV1ExamplesExampleGcsSource::class;
  protected $exampleGcsSourceDataType = '';
  
  public $nearestNeighborSearchConfig;
  
  public $neighborCount;
  protected $presetsType = GoogleCloudAiplatformV1Presets::class;
  protected $presetsDataType = '';

  
  public function setExampleGcsSource(GoogleCloudAiplatformV1ExamplesExampleGcsSource $exampleGcsSource)
  {
    $this->exampleGcsSource = $exampleGcsSource;
  }
  
  public function getExampleGcsSource()
  {
    return $this->exampleGcsSource;
  }
  
  public function setNearestNeighborSearchConfig($nearestNeighborSearchConfig)
  {
    $this->nearestNeighborSearchConfig = $nearestNeighborSearchConfig;
  }
  
  public function getNearestNeighborSearchConfig()
  {
    return $this->nearestNeighborSearchConfig;
  }
  
  public function setNeighborCount($neighborCount)
  {
    $this->neighborCount = $neighborCount;
  }
  
  public function getNeighborCount()
  {
    return $this->neighborCount;
  }
  
  public function setPresets(GoogleCloudAiplatformV1Presets $presets)
  {
    $this->presets = $presets;
  }
  
  public function getPresets()
  {
    return $this->presets;
  }
}


class_alias(GoogleCloudAiplatformV1Examples::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Examples');
