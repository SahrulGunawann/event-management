<?php


namespace Google\Service\FirebaseRules;

class TestRulesetResponse extends \Google\Collection
{
  protected $collection_key = 'testResults';
  protected $issuesType = Issue::class;
  protected $issuesDataType = 'array';
  protected $testResultsType = TestResult::class;
  protected $testResultsDataType = 'array';

  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setTestResults($testResults)
  {
    $this->testResults = $testResults;
  }
  
  public function getTestResults()
  {
    return $this->testResults;
  }
}


class_alias(TestRulesetResponse::class, 'Google_Service_FirebaseRules_TestRulesetResponse');
