<?php


namespace Google\Service\FirebaseRules;

class TestSuite extends \Google\Collection
{
  protected $collection_key = 'testCases';
  protected $testCasesType = TestCase::class;
  protected $testCasesDataType = 'array';

  
  public function setTestCases($testCases)
  {
    $this->testCases = $testCases;
  }
  
  public function getTestCases()
  {
    return $this->testCases;
  }
}


class_alias(TestSuite::class, 'Google_Service_FirebaseRules_TestSuite');
