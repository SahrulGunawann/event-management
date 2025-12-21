<?php


namespace Google\Service\CloudAsset;

class IamPolicyAnalysis extends \Google\Collection
{
  protected $collection_key = 'nonCriticalErrors';
  protected $analysisQueryType = IamPolicyAnalysisQuery::class;
  protected $analysisQueryDataType = '';
  protected $analysisResultsType = IamPolicyAnalysisResult::class;
  protected $analysisResultsDataType = 'array';
  
  public $fullyExplored;
  protected $nonCriticalErrorsType = IamPolicyAnalysisState::class;
  protected $nonCriticalErrorsDataType = 'array';

  
  public function setAnalysisQuery(IamPolicyAnalysisQuery $analysisQuery)
  {
    $this->analysisQuery = $analysisQuery;
  }
  
  public function getAnalysisQuery()
  {
    return $this->analysisQuery;
  }
  
  public function setAnalysisResults($analysisResults)
  {
    $this->analysisResults = $analysisResults;
  }
  
  public function getAnalysisResults()
  {
    return $this->analysisResults;
  }
  
  public function setFullyExplored($fullyExplored)
  {
    $this->fullyExplored = $fullyExplored;
  }
  
  public function getFullyExplored()
  {
    return $this->fullyExplored;
  }
  
  public function setNonCriticalErrors($nonCriticalErrors)
  {
    $this->nonCriticalErrors = $nonCriticalErrors;
  }
  
  public function getNonCriticalErrors()
  {
    return $this->nonCriticalErrors;
  }
}


class_alias(IamPolicyAnalysis::class, 'Google_Service_CloudAsset_IamPolicyAnalysis');
