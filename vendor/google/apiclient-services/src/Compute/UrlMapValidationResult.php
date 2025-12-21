<?php


namespace Google\Service\Compute;

class UrlMapValidationResult extends \Google\Collection
{
  protected $collection_key = 'testFailures';
  
  public $loadErrors;
  
  public $loadSucceeded;
  protected $testFailuresType = TestFailure::class;
  protected $testFailuresDataType = 'array';
  
  public $testPassed;

  
  public function setLoadErrors($loadErrors)
  {
    $this->loadErrors = $loadErrors;
  }
  
  public function getLoadErrors()
  {
    return $this->loadErrors;
  }
  
  public function setLoadSucceeded($loadSucceeded)
  {
    $this->loadSucceeded = $loadSucceeded;
  }
  
  public function getLoadSucceeded()
  {
    return $this->loadSucceeded;
  }
  
  public function setTestFailures($testFailures)
  {
    $this->testFailures = $testFailures;
  }
  
  public function getTestFailures()
  {
    return $this->testFailures;
  }
  
  public function setTestPassed($testPassed)
  {
    $this->testPassed = $testPassed;
  }
  
  public function getTestPassed()
  {
    return $this->testPassed;
  }
}


class_alias(UrlMapValidationResult::class, 'Google_Service_Compute_UrlMapValidationResult');
