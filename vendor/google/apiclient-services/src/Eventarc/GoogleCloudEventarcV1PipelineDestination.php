<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineDestination extends \Google\Model
{
  protected $authenticationConfigType = GoogleCloudEventarcV1PipelineDestinationAuthenticationConfig::class;
  protected $authenticationConfigDataType = '';
  protected $httpEndpointType = GoogleCloudEventarcV1PipelineDestinationHttpEndpoint::class;
  protected $httpEndpointDataType = '';
  
  public $messageBus;
  protected $networkConfigType = GoogleCloudEventarcV1PipelineDestinationNetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $outputPayloadFormatType = GoogleCloudEventarcV1PipelineMessagePayloadFormat::class;
  protected $outputPayloadFormatDataType = '';
  
  public $topic;
  
  public $workflow;

  
  public function setAuthenticationConfig(GoogleCloudEventarcV1PipelineDestinationAuthenticationConfig $authenticationConfig)
  {
    $this->authenticationConfig = $authenticationConfig;
  }
  
  public function getAuthenticationConfig()
  {
    return $this->authenticationConfig;
  }
  
  public function setHttpEndpoint(GoogleCloudEventarcV1PipelineDestinationHttpEndpoint $httpEndpoint)
  {
    $this->httpEndpoint = $httpEndpoint;
  }
  
  public function getHttpEndpoint()
  {
    return $this->httpEndpoint;
  }
  
  public function setMessageBus($messageBus)
  {
    $this->messageBus = $messageBus;
  }
  
  public function getMessageBus()
  {
    return $this->messageBus;
  }
  
  public function setNetworkConfig(GoogleCloudEventarcV1PipelineDestinationNetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setOutputPayloadFormat(GoogleCloudEventarcV1PipelineMessagePayloadFormat $outputPayloadFormat)
  {
    $this->outputPayloadFormat = $outputPayloadFormat;
  }
  
  public function getOutputPayloadFormat()
  {
    return $this->outputPayloadFormat;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
  
  public function setWorkflow($workflow)
  {
    $this->workflow = $workflow;
  }
  
  public function getWorkflow()
  {
    return $this->workflow;
  }
}


class_alias(GoogleCloudEventarcV1PipelineDestination::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineDestination');
