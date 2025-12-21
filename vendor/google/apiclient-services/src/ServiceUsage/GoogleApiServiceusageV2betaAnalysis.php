<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV2betaAnalysis extends \Google\Model
{
  
  public const ANALYSIS_TYPE_ANALYSIS_TYPE_UNSPECIFIED = 'ANALYSIS_TYPE_UNSPECIFIED';
  
  public const ANALYSIS_TYPE_ANALYSIS_TYPE_DEPENDENCY = 'ANALYSIS_TYPE_DEPENDENCY';
  
  public const ANALYSIS_TYPE_ANALYSIS_TYPE_RESOURCE_USAGE = 'ANALYSIS_TYPE_RESOURCE_USAGE';
  protected $analysisResultType = GoogleApiServiceusageV2betaAnalysisResult::class;
  protected $analysisResultDataType = '';
  
  public $analysisType;
  
  public $displayName;
  
  public $service;

  
  public function setAnalysisResult(GoogleApiServiceusageV2betaAnalysisResult $analysisResult)
  {
    $this->analysisResult = $analysisResult;
  }
  
  public function getAnalysisResult()
  {
    return $this->analysisResult;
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


class_alias(GoogleApiServiceusageV2betaAnalysis::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV2betaAnalysis');
