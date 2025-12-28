<?php


namespace Google\Service\ServiceUsage;

class Analysis extends \Google\Model
{
  
  public const ANALYSIS_TYPE_ANALYSIS_TYPE_UNSPECIFIED = 'ANALYSIS_TYPE_UNSPECIFIED';
  
  public const ANALYSIS_TYPE_ANALYSIS_TYPE_DEPENDENCY = 'ANALYSIS_TYPE_DEPENDENCY';
  
  public const ANALYSIS_TYPE_ANALYSIS_TYPE_RESOURCE_USAGE = 'ANALYSIS_TYPE_RESOURCE_USAGE';
  
  public const ANALYSIS_TYPE_ANALYSIS_TYPE_RESOURCE_EXISTENCE = 'ANALYSIS_TYPE_RESOURCE_EXISTENCE';
  protected $analysisDataType = '';
  
  public $analysisType;
  
  public $displayName;
  
  public $service;

  
  public function setAnalysis(AnalysisResult $analysis)
  {
    $this->analysis = $analysis;
  }
  
  public function getAnalysis()
  {
    return $this->analysis;
  }
  
  public function setAnalysisType($analysisType)
  {
    $this->analysisType = $analysisType;
  }
  
  public function getAnalysisType()
  {
    return $this->analysisType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(Analysis::class, 'Google_Service_ServiceUsage_Analysis');
