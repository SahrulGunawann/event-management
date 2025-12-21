<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TimestampSplit extends \Google\Model
{
  
  public $key;
  
  public $testFraction;
  
  public $trainingFraction;
  
  public $validationFraction;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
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


class_alias(GoogleCloudAiplatformV1TimestampSplit::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TimestampSplit');
