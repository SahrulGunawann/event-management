<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1TextDetectionConfig extends \Google\Collection
{
  protected $collection_key = 'languageHints';
  
  public $languageHints;
  
  public $model;

  
  public function setLanguageHints($languageHints)
  {
    $this->languageHints = $languageHints;
  }
  
  public function getLanguageHints()
  {
    return $this->languageHints;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(GoogleCloudVideointelligenceV1TextDetectionConfig::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1TextDetectionConfig');
