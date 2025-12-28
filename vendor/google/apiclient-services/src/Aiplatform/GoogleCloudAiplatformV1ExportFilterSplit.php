<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportFilterSplit extends \Google\Model
{
  
  public $testFilter;
  
  public $trainingFilter;
  
  public $validationFilter;

  
  public function setTestFilter($testFilter)
  {
    $this->testFilter = $testFilter;
  }
  
  public function getTestFilter()
  {
    return $this->testFilter;
  }
  
  public function setTrainingFilter($trainingFilter)
  {
    $this->trainingFilter = $trainingFilter;
  }
  
  public function getTrainingFilter()
  {
    return $this->trainingFilter;
  }
  
  public function setValidationFilter($validationFilter)
  {
    $this->validationFilter = $validationFilter;
  }
  
  public function getValidationFilter()
  {
    return $this->validationFilter;
  }
}


class_alias(GoogleCloudAiplatformV1ExportFilterSplit::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportFilterSplit');
