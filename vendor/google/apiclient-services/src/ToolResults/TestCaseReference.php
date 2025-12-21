<?php


namespace Google\Service\ToolResults;

class TestCaseReference extends \Google\Model
{
  
  public $className;
  
  public $name;
  
  public $testSuiteName;

  
  public function setClassName($className)
  {
    $this->className = $className;
  }
  
  public function getClassName()
  {
    return $this->className;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTestSuiteName($testSuiteName)
  {
    $this->testSuiteName = $testSuiteName;
  }
  
  public function getTestSuiteName()
  {
    return $this->testSuiteName;
  }
}


class_alias(TestCaseReference::class, 'Google_Service_ToolResults_TestCaseReference');
