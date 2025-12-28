<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfig extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $disableAttribution;
  protected $sourcesType = GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfigSourceEntry::class;
  protected $sourcesDataType = 'array';

  
  public function setDisableAttribution($disableAttribution)
  {
    $this->disableAttribution = $disableAttribution;
  }
  
  public function getDisableAttribution()
  {
    return $this->disableAttribution;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfig');
