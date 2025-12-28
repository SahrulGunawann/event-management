<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1TrainProcessorVersionRequestCustomDocumentExtractionOptions extends \Google\Model
{
  public const TRAINING_METHOD_TRAINING_METHOD_UNSPECIFIED = 'TRAINING_METHOD_UNSPECIFIED';
  public const TRAINING_METHOD_MODEL_BASED = 'MODEL_BASED';
  public const TRAINING_METHOD_TEMPLATE_BASED = 'TEMPLATE_BASED';
  
  public $trainingMethod;

  
  public function setTrainingMethod($trainingMethod)
  {
    $this->trainingMethod = $trainingMethod;
  }
  
  public function getTrainingMethod()
  {
    return $this->trainingMethod;
  }
}


class_alias(GoogleCloudDocumentaiV1TrainProcessorVersionRequestCustomDocumentExtractionOptions::class, 'Google_Service_Document_GoogleCloudDocumentaiV1TrainProcessorVersionRequestCustomDocumentExtractionOptions');
