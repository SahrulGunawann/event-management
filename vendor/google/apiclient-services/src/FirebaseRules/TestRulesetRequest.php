<?php


namespace Google\Service\FirebaseRules;

class TestRulesetRequest extends \Google\Model
{
  protected $sourceType = Source::class;
  protected $sourceDataType = '';
  protected $testSuiteType = TestSuite::class;
  protected $testSuiteDataType = '';

  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTestSuite(TestSuite $testSuite)
  {
    $this->testSuite = $testSuite;
  }
  
  public function getTestSuite()
  {
    return $this->testSuite;
  }
}


class_alias(TestRulesetRequest::class, 'Google_Service_FirebaseRules_TestRulesetRequest');
