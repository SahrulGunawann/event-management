<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSBatchPredictResponse extends \Google\Model
{
  protected $exampleSetType = XPSExampleSet::class;
  protected $exampleSetDataType = '';

  
  public function setExampleSet(XPSExampleSet $exampleSet)
  {
    $this->exampleSet = $exampleSet;
  }
  
  public function getExampleSet()
  {
    return $this->exampleSet;
  }
}


class_alias(XPSBatchPredictResponse::class, 'Google_Service_CloudNaturalLanguage_XPSBatchPredictResponse');
