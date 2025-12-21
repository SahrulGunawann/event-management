<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaAssertion extends \Google\Model
{
  
  public const ASSERTION_STRATEGY_ASSERTION_STRATEGY_UNSPECIFIED = 'ASSERTION_STRATEGY_UNSPECIFIED';
  
  public const ASSERTION_STRATEGY_ASSERT_SUCCESSFUL_EXECUTION = 'ASSERT_SUCCESSFUL_EXECUTION';
  
  public const ASSERTION_STRATEGY_ASSERT_FAILED_EXECUTION = 'ASSERT_FAILED_EXECUTION';
  
  public const ASSERTION_STRATEGY_ASSERT_NO_EXECUTION = 'ASSERT_NO_EXECUTION';
  
  public const ASSERTION_STRATEGY_ASSERT_EQUALS = 'ASSERT_EQUALS';
  
  public const ASSERTION_STRATEGY_ASSERT_NOT_EQUALS = 'ASSERT_NOT_EQUALS';
  
  public const ASSERTION_STRATEGY_ASSERT_CONTAINS = 'ASSERT_CONTAINS';
  
  public const ASSERTION_STRATEGY_ASSERT_CONDITION = 'ASSERT_CONDITION';
  
  public $assertionStrategy;
  
  public $condition;
  protected $parameterType = GoogleCloudIntegrationsV1alphaEventParameter::class;
  protected $parameterDataType = '';
  
  public $retryCount;

  
  public function setAssertionStrategy($assertionStrategy)
  {
    $this->assertionStrategy = $assertionStrategy;
  }
  
  public function getAssertionStrategy()
  {
    return $this->assertionStrategy;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setParameter(GoogleCloudIntegrationsV1alphaEventParameter $parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
  
  public function setRetryCount($retryCount)
  {
    $this->retryCount = $retryCount;
  }
  
  public function getRetryCount()
  {
    return $this->retryCount;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaAssertion::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaAssertion');
