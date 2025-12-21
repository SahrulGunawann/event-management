<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTestIntegrationsRequest extends \Google\Model
{
  
  public $clientId;
  
  public $configParameters;
  
  public $deadlineSecondsTime;
  protected $inputParametersType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $inputParametersDataType = 'map';
  protected $integrationVersionType = GoogleCloudIntegrationsV1alphaIntegrationVersion::class;
  protected $integrationVersionDataType = '';
  protected $parametersType = EnterpriseCrmFrontendsEventbusProtoEventParameters::class;
  protected $parametersDataType = '';
  
  public $testMode;
  
  public $triggerId;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setConfigParameters($configParameters)
  {
    $this->configParameters = $configParameters;
  }
  
  public function getConfigParameters()
  {
    return $this->configParameters;
  }
  
  public function setDeadlineSecondsTime($deadlineSecondsTime)
  {
    $this->deadlineSecondsTime = $deadlineSecondsTime;
  }
  
  public function getDeadlineSecondsTime()
  {
    return $this->deadlineSecondsTime;
  }
  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
  }
  
  public function setIntegrationVersion(GoogleCloudIntegrationsV1alphaIntegrationVersion $integrationVersion)
  {
    $this->integrationVersion = $integrationVersion;
  }
  
  public function getIntegrationVersion()
  {
    return $this->integrationVersion;
  }
  
  public function setParameters(EnterpriseCrmFrontendsEventbusProtoEventParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setTestMode($testMode)
  {
    $this->testMode = $testMode;
  }
  
  public function getTestMode()
  {
    return $this->testMode;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaTestIntegrationsRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTestIntegrationsRequest');
