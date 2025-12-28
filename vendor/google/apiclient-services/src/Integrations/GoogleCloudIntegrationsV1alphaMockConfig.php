<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaMockConfig extends \Google\Collection
{
  
  public const MOCK_STRATEGY_MOCK_STRATEGY_UNSPECIFIED = 'MOCK_STRATEGY_UNSPECIFIED';
  
  public const MOCK_STRATEGY_NO_MOCK_STRATEGY = 'NO_MOCK_STRATEGY';
  
  public const MOCK_STRATEGY_SPECIFIC_MOCK_STRATEGY = 'SPECIFIC_MOCK_STRATEGY';
  
  public const MOCK_STRATEGY_FAILURE_MOCK_STRATEGY = 'FAILURE_MOCK_STRATEGY';
  
  public const MOCK_STRATEGY_SKIP_MOCK_STRATEGY = 'SKIP_MOCK_STRATEGY';
  protected $collection_key = 'parameters';
  
  public $failedExecutions;
  
  public $mockStrategy;
  protected $parametersType = GoogleCloudIntegrationsV1alphaEventParameter::class;
  protected $parametersDataType = 'array';

  
  public function setFailedExecutions($failedExecutions)
  {
    $this->failedExecutions = $failedExecutions;
  }
  
  public function getFailedExecutions()
  {
    return $this->failedExecutions;
  }
  
  public function setMockStrategy($mockStrategy)
  {
    $this->mockStrategy = $mockStrategy;
  }
  
  public function getMockStrategy()
  {
    return $this->mockStrategy;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaMockConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaMockConfig');
