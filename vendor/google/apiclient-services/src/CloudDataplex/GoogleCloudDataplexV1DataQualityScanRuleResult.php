<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityScanRuleResult extends \Google\Model
{
  
  public const EVALUTION_TYPE_EVALUATION_TYPE_UNSPECIFIED = 'EVALUATION_TYPE_UNSPECIFIED';
  
  public const EVALUTION_TYPE_PER_ROW = 'PER_ROW';
  
  public const EVALUTION_TYPE_AGGREGATE = 'AGGREGATE';
  
  public const RESULT_RESULT_UNSPECIFIED = 'RESULT_UNSPECIFIED';
  
  public const RESULT_PASSED = 'PASSED';
  
  public const RESULT_FAILED = 'FAILED';
  
  public const RULE_TYPE_RULE_TYPE_UNSPECIFIED = 'RULE_TYPE_UNSPECIFIED';
  
  public const RULE_TYPE_NON_NULL_EXPECTATION = 'NON_NULL_EXPECTATION';
  
  public const RULE_TYPE_RANGE_EXPECTATION = 'RANGE_EXPECTATION';
  
  public const RULE_TYPE_REGEX_EXPECTATION = 'REGEX_EXPECTATION';
  
  public const RULE_TYPE_ROW_CONDITION_EXPECTATION = 'ROW_CONDITION_EXPECTATION';
  
  public const RULE_TYPE_SET_EXPECTATION = 'SET_EXPECTATION';
  
  public const RULE_TYPE_STATISTIC_RANGE_EXPECTATION = 'STATISTIC_RANGE_EXPECTATION';
  
  public const RULE_TYPE_TABLE_CONDITION_EXPECTATION = 'TABLE_CONDITION_EXPECTATION';
  
  public const RULE_TYPE_UNIQUENESS_EXPECTATION = 'UNIQUENESS_EXPECTATION';
  
  public const RULE_TYPE_SQL_ASSERTION = 'SQL_ASSERTION';
  
  public $assertionRowCount;
  
  public $column;
  
  public $dataSource;
  
  public $evaluatedRowCount;
  
  public $evalutionType;
  
  public $jobId;
  
  public $nullRowCount;
  
  public $passedRowCount;
  
  public $result;
  
  public $ruleDimension;
  
  public $ruleName;
  
  public $ruleType;
  
  public $thresholdPercent;

  
  public function setAssertionRowCount($assertionRowCount)
  {
    $this->assertionRowCount = $assertionRowCount;
  }
  
  public function getAssertionRowCount()
  {
    return $this->assertionRowCount;
  }
  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setEvaluatedRowCount($evaluatedRowCount)
  {
    $this->evaluatedRowCount = $evaluatedRowCount;
  }
  
  public function getEvaluatedRowCount()
  {
    return $this->evaluatedRowCount;
  }
  
  public function setEvalutionType($evalutionType)
  {
    $this->evalutionType = $evalutionType;
  }
  
  public function getEvalutionType()
  {
    return $this->evalutionType;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setNullRowCount($nullRowCount)
  {
    $this->nullRowCount = $nullRowCount;
  }
  
  public function getNullRowCount()
  {
    return $this->nullRowCount;
  }
  
  public function setPassedRowCount($passedRowCount)
  {
    $this->passedRowCount = $passedRowCount;
  }
  
  public function getPassedRowCount()
  {
    return $this->passedRowCount;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setRuleDimension($ruleDimension)
  {
    $this->ruleDimension = $ruleDimension;
  }
  
  public function getRuleDimension()
  {
    return $this->ruleDimension;
  }
  
  public function setRuleName($ruleName)
  {
    $this->ruleName = $ruleName;
  }
  
  public function getRuleName()
  {
    return $this->ruleName;
  }
  
  public function setRuleType($ruleType)
  {
    $this->ruleType = $ruleType;
  }
  
  public function getRuleType()
  {
    return $this->ruleType;
  }
  public function setThresholdPercent($thresholdPercent)
  {
    $this->thresholdPercent = $thresholdPercent;
  }
  public function getThresholdPercent()
  {
    return $this->thresholdPercent;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityScanRuleResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityScanRuleResult');
