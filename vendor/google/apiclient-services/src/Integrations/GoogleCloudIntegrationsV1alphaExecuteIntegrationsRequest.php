<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecuteIntegrationsRequest extends \Google\Collection
{
  protected $collection_key = 'parameterEntries';
  
  public $doNotPropagateError;
  
  public $executionId;
  protected $inputParametersType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $inputParametersDataType = 'map';
  protected $parameterEntriesType = EnterpriseCrmFrontendsEventbusProtoParameterEntry::class;
  protected $parameterEntriesDataType = 'array';
  protected $parametersType = EnterpriseCrmFrontendsEventbusProtoEventParameters::class;
  protected $parametersDataType = '';
  
  public $requestId;
  
  public $triggerId;

  
  public function setDoNotPropagateError($doNotPropagateError)
  {
    $this->doNotPropagateError = $doNotPropagateError;
  }
  
  public function getDoNotPropagateError()
  {
    return $this->doNotPropagateError;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
  }
  
  public function setParameterEntries($parameterEntries)
  {
    $this->parameterEntries = $parameterEntries;
  }
  
  public function getParameterEntries()
  {
    return $this->parameterEntries;
  }
  
  public function setParameters(EnterpriseCrmFrontendsEventbusProtoEventParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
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


class_alias(GoogleCloudIntegrationsV1alphaExecuteIntegrationsRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecuteIntegrationsRequest');
