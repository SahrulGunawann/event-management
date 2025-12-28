<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ExperimentInfo extends \Google\Model
{
  
  public $experiment;
  protected $servingConfigExperimentType = GoogleCloudRetailV2ExperimentInfoServingConfigExperiment::class;
  protected $servingConfigExperimentDataType = '';

  
  public function setExperiment($experiment)
  {
    $this->experiment = $experiment;
  }
  
  public function getExperiment()
  {
    return $this->experiment;
  }
  
  public function setServingConfigExperiment(GoogleCloudRetailV2ExperimentInfoServingConfigExperiment $servingConfigExperiment)
  {
    $this->servingConfigExperiment = $servingConfigExperiment;
  }
  
  public function getServingConfigExperiment()
  {
    return $this->servingConfigExperiment;
  }
}


class_alias(GoogleCloudRetailV2ExperimentInfo::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ExperimentInfo');
