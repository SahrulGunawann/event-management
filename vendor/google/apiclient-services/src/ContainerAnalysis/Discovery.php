<?php


namespace Google\Service\ContainerAnalysis;

class Discovery extends \Google\Model
{
  public $analysisKind;

  public function setAnalysisKind($analysisKind)
  {
    $this->analysisKind = $analysisKind;
  }
  public function getAnalysisKind()
  {
    return $this->analysisKind;
  }
}


class_alias(Discovery::class, 'Google_Service_ContainerAnalysis_Discovery');
