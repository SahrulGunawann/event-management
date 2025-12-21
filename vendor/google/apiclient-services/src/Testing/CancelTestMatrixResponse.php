<?php


namespace Google\Service\Testing;

class CancelTestMatrixResponse extends \Google\Model
{
  
  public const TEST_STATE_TEST_STATE_UNSPECIFIED = 'TEST_STATE_UNSPECIFIED';
  
  public const TEST_STATE_VALIDATING = 'VALIDATING';
  
  public const TEST_STATE_PENDING = 'PENDING';
  
  public const TEST_STATE_RUNNING = 'RUNNING';
  
  public const TEST_STATE_FINISHED = 'FINISHED';
  
  public const TEST_STATE_ERROR = 'ERROR';
  
  public const TEST_STATE_UNSUPPORTED_ENVIRONMENT = 'UNSUPPORTED_ENVIRONMENT';
  
  public const TEST_STATE_INCOMPATIBLE_ENVIRONMENT = 'INCOMPATIBLE_ENVIRONMENT';
  
  public const TEST_STATE_INCOMPATIBLE_ARCHITECTURE = 'INCOMPATIBLE_ARCHITECTURE';
  
  public const TEST_STATE_CANCELLED = 'CANCELLED';
  
  public const TEST_STATE_INVALID = 'INVALID';
  
  public $testState;

  
  public function setTestState($testState)
  {
    $this->testState = $testState;
  }
  
  public function getTestState()
  {
    return $this->testState;
  }
}


class_alias(CancelTestMatrixResponse::class, 'Google_Service_Testing_CancelTestMatrixResponse');
