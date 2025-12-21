<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelDataStats extends \Google\Model
{
  
  public $testAnnotationsCount;
  
  public $testDataItemsCount;
  
  public $trainingAnnotationsCount;
  
  public $trainingDataItemsCount;
  
  public $validationAnnotationsCount;
  
  public $validationDataItemsCount;

  
  public function setTestAnnotationsCount($testAnnotationsCount)
  {
    $this->testAnnotationsCount = $testAnnotationsCount;
  }
  
  public function getTestAnnotationsCount()
  {
    return $this->testAnnotationsCount;
  }
  
  public function setTestDataItemsCount($testDataItemsCount)
  {
    $this->testDataItemsCount = $testDataItemsCount;
  }
  
  public function getTestDataItemsCount()
  {
    return $this->testDataItemsCount;
  }
  
  public function setTrainingAnnotationsCount($trainingAnnotationsCount)
  {
    $this->trainingAnnotationsCount = $trainingAnnotationsCount;
  }
  
  public function getTrainingAnnotationsCount()
  {
    return $this->trainingAnnotationsCount;
  }
  
  public function setTrainingDataItemsCount($trainingDataItemsCount)
  {
    $this->trainingDataItemsCount = $trainingDataItemsCount;
  }
  
  public function getTrainingDataItemsCount()
  {
    return $this->trainingDataItemsCount;
  }
  
  public function setValidationAnnotationsCount($validationAnnotationsCount)
  {
    $this->validationAnnotationsCount = $validationAnnotationsCount;
  }
  
  public function getValidationAnnotationsCount()
  {
    return $this->validationAnnotationsCount;
  }
  
  public function setValidationDataItemsCount($validationDataItemsCount)
  {
    $this->validationDataItemsCount = $validationDataItemsCount;
  }
  
  public function getValidationDataItemsCount()
  {
    return $this->validationDataItemsCount;
  }
}


class_alias(GoogleCloudAiplatformV1ModelDataStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelDataStats');
