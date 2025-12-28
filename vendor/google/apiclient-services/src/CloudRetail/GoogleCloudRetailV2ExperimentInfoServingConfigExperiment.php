<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ExperimentInfoServingConfigExperiment extends \Google\Model
{
  
  public $experimentServingConfig;
  
  public $originalServingConfig;

  
  public function setExperimentServingConfig($experimentServingConfig)
  {
    $this->experimentServingConfig = $experimentServingConfig;
  }
  
  public function getExperimentServingConfig()
  {
    return $this->experimentServingConfig;
  }
  
  public function setOriginalServingConfig($originalServingConfig)
  {
    $this->originalServingConfig = $originalServingConfig;
  }
  
  public function getOriginalServingConfig()
  {
    return $this->originalServingConfig;
  }
}


class_alias(GoogleCloudRetailV2ExperimentInfoServingConfigExperiment::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ExperimentInfoServingConfigExperiment');
