<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaScheduleIntegrationsRequest extends \Google\Collection
{
  protected $collection_key = 'parameterEntries';
  protected $inputParametersType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $inputParametersDataType = 'map';
  protected $parameterEntriesType = EnterpriseCrmFrontendsEventbusProtoParameterEntry::class;
  protected $parameterEntriesDataType = 'array';
  protected $parametersType = EnterpriseCrmEventbusProtoEventParameters::class;
  protected $parametersDataType = '';
  
  public $requestId;
  
  public $scheduleTime;
  
  public $triggerId;
  
  public $userGeneratedExecutionId;

  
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
  
  public function setParameters(EnterpriseCrmEventbusProtoEventParameters $parameters)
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
  
  public function setScheduleTime($scheduleTime)
  {
    $this->scheduleTime = $scheduleTime;
  }
  
  public function getScheduleTime()
  {
    return $this->scheduleTime;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
  
  public function setUserGeneratedExecutionId($userGeneratedExecutionId)
  {
    $this->userGeneratedExecutionId = $userGeneratedExecutionId;
  }
  
  public function getUserGeneratedExecutionId()
  {
    return $this->userGeneratedExecutionId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaScheduleIntegrationsRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaScheduleIntegrationsRequest');
