<?php


namespace Google\Service\ToolResults;

class AndroidInstrumentationTest extends \Google\Collection
{
  protected $collection_key = 'testTargets';
  
  public $testPackageId;
  
  public $testRunnerClass;
  
  public $testTargets;
  
  public $useOrchestrator;

  
  public function setTestPackageId($testPackageId)
  {
    $this->testPackageId = $testPackageId;
  }
  
  public function getTestPackageId()
  {
    return $this->testPackageId;
  }
  
  public function setTestRunnerClass($testRunnerClass)
  {
    $this->testRunnerClass = $testRunnerClass;
  }
  
  public function getTestRunnerClass()
  {
    return $this->testRunnerClass;
  }
  
  public function setTestTargets($testTargets)
  {
    $this->testTargets = $testTargets;
  }
  
  public function getTestTargets()
  {
    return $this->testTargets;
  }
  
  public function setUseOrchestrator($useOrchestrator)
  {
    $this->useOrchestrator = $useOrchestrator;
  }
  
  public function getUseOrchestrator()
  {
    return $this->useOrchestrator;
  }
}


class_alias(AndroidInstrumentationTest::class, 'Google_Service_ToolResults_AndroidInstrumentationTest');
