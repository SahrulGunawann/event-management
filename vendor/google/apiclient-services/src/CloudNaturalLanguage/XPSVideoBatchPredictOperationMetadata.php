<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoBatchPredictOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'outputExamples';
  
  public $outputExamples;

  
  public function setOutputExamples($outputExamples)
  {
    $this->outputExamples = $outputExamples;
  }
  
  public function getOutputExamples()
  {
    return $this->outputExamples;
  }
}


class_alias(XPSVideoBatchPredictOperationMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSVideoBatchPredictOperationMetadata');
