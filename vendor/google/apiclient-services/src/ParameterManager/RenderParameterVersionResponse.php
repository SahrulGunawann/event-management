<?php


namespace Google\Service\ParameterManager;

class RenderParameterVersionResponse extends \Google\Model
{
  
  public $parameterVersion;
  protected $payloadType = ParameterVersionPayload::class;
  protected $payloadDataType = '';
  
  public $renderedPayload;

  
  public function setParameterVersion($parameterVersion)
  {
    $this->parameterVersion = $parameterVersion;
  }
  
  public function getParameterVersion()
  {
    return $this->parameterVersion;
  }
  
  public function setPayload(ParameterVersionPayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setRenderedPayload($renderedPayload)
  {
    $this->renderedPayload = $renderedPayload;
  }
  
  public function getRenderedPayload()
  {
    return $this->renderedPayload;
  }
}


class_alias(RenderParameterVersionResponse::class, 'Google_Service_ParameterManager_RenderParameterVersionResponse');
