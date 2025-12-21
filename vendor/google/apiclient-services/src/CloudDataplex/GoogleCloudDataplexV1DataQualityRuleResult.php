<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleResult extends \Google\Model
{
  
  public $assertionRowCount;
  
  public $evaluatedCount;
  
  public $failingRowsQuery;
  
  public $nullCount;
  
  public $passRatio;
  
  public $passed;
  
  public $passedCount;
  protected $ruleType = GoogleCloudDataplexV1DataQualityRule::class;
  protected $ruleDataType = '';

  
  public function setAssertionRowCount($assertionRowCount)
  {
    $this->assertionRowCount = $assertionRowCount;
  }
  
  public function getAssertionRowCount()
  {
    return $this->assertionRowCount;
  }
  
  public function setEvaluatedCount($evaluatedCount)
  {
    $this->evaluatedCount = $evaluatedCount;
  }
  
  public function getEvaluatedCount()
  {
    return $this->evaluatedCount;
  }
  
  public function setFailingRowsQuery($failingRowsQuery)
  {
    $this->failingRowsQuery = $failingRowsQuery;
  }
  
  public function getFailingRowsQuery()
  {
    return $this->failingRowsQuery;
  }
  
  public function setNullCount($nullCount)
  {
    $this->nullCount = $nullCount;
  }
  
  public function getNullCount()
  {
    return $this->nullCount;
  }
  public function setPassRatio($passRatio)
  {
    $this->passRatio = $passRatio;
  }
  public function getPassRatio()
  {
    return $this->passRatio;
  }
  
  public function setPassed($passed)
  {
    $this->passed = $passed;
  }
  
  public function getPassed()
  {
    return $this->passed;
  }
  
  public function setPassedCount($passedCount)
  {
    $this->passedCount = $passedCount;
  }
  
  public function getPassedCount()
  {
    return $this->passedCount;
  }
  
  public function setRule(GoogleCloudDataplexV1DataQualityRule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityRuleResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleResult');
