<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1TrainProcessorVersionRequestFoundationModelTuningOptions extends \Google\Model
{
  
  public $learningRateMultiplier;
  
  public $trainSteps;

  
  public function setLearningRateMultiplier($learningRateMultiplier)
  {
    $this->learningRateMultiplier = $learningRateMultiplier;
  }
  
  public function getLearningRateMultiplier()
  {
    return $this->learningRateMultiplier;
  }
  
  public function setTrainSteps($trainSteps)
  {
    $this->trainSteps = $trainSteps;
  }
  
  public function getTrainSteps()
  {
    return $this->trainSteps;
  }
}


class_alias(GoogleCloudDocumentaiV1TrainProcessorVersionRequestFoundationModelTuningOptions::class, 'Google_Service_Document_GoogleCloudDocumentaiV1TrainProcessorVersionRequestFoundationModelTuningOptions');
