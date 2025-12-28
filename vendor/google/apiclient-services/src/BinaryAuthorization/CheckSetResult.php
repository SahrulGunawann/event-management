<?php


namespace Google\Service\BinaryAuthorization;

class CheckSetResult extends \Google\Model
{
  protected $allowlistResultType = AllowlistResult::class;
  protected $allowlistResultDataType = '';
  protected $checkResultsType = CheckResults::class;
  protected $checkResultsDataType = '';
  
  public $displayName;
  
  public $explanation;
  
  public $index;
  protected $scopeType = Scope::class;
  protected $scopeDataType = '';

  
  public function setAllowlistResult(AllowlistResult $allowlistResult)
  {
    $this->allowlistResult = $allowlistResult;
  }
  
  public function getAllowlistResult()
  {
    return $this->allowlistResult;
  }
  
  public function setCheckResults(CheckResults $checkResults)
  {
    $this->checkResults = $checkResults;
  }
  
  public function getCheckResults()
  {
    return $this->checkResults;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setScope(Scope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(CheckSetResult::class, 'Google_Service_BinaryAuthorization_CheckSetResult');
