<?php


namespace Google\Service\OnDemandScanning;

class AnalysisCompleted extends \Google\Collection
{
  protected $collection_key = 'analysisType';
  
  public $analysisType;

  
  public function setAnalysisType($analysisType)
  {
    $this->analysisType = $analysisType;
  }
  
  public function getAnalysisType()
  {
    return $this->analysisType;
  }
}


class_alias(AnalysisCompleted::class, 'Google_Service_OnDemandScanning_AnalysisCompleted');
