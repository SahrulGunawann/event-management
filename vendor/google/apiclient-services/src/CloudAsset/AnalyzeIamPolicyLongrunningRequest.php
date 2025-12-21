<?php


namespace Google\Service\CloudAsset;

class AnalyzeIamPolicyLongrunningRequest extends \Google\Model
{
  protected $analysisQueryType = IamPolicyAnalysisQuery::class;
  protected $analysisQueryDataType = '';
  protected $outputConfigType = IamPolicyAnalysisOutputConfig::class;
  protected $outputConfigDataType = '';
  
  public $savedAnalysisQuery;

  
  public function setAnalysisQuery(IamPolicyAnalysisQuery $analysisQuery)
  {
    $this->analysisQuery = $analysisQuery;
  }
  
  public function getAnalysisQuery()
  {
    return $this->analysisQuery;
  }
  
  public function setOutputConfig(IamPolicyAnalysisOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
  
  public function setSavedAnalysisQuery($savedAnalysisQuery)
  {
    $this->savedAnalysisQuery = $savedAnalysisQuery;
  }
  
  public function getSavedAnalysisQuery()
  {
    return $this->savedAnalysisQuery;
  }
}


class_alias(AnalyzeIamPolicyLongrunningRequest::class, 'Google_Service_CloudAsset_AnalyzeIamPolicyLongrunningRequest');
