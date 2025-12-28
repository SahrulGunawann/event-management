<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportFractionSplit extends \Google\Model
{
  
  public $testFraction;
  
  public $trainingFraction;
  
  public $validationFraction;

  public function setTestFraction($testFraction)
  {
    $this->testFraction = $testFraction;
  }
  public function getTestFraction()
  {
    return $this->testFraction;
  }
  public function setTrainingFraction($trainingFraction)
  {
    $this->trainingFraction = $trainingFraction;
  }
  public function getTrainingFraction()
  {
    return $this->trainingFraction;
  }
  public function setValidationFraction($validationFraction)
  {
    $this->validationFraction = $validationFraction;
  }
  public function getValidationFraction()
  {
    return $this->validationFraction;
  }
}


class_alias(GoogleCloudAiplatformV1ExportFractionSplit::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportFractionSplit');
