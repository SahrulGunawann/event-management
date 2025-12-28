<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FunctionCallingConfig extends \Google\Collection
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_AUTO = 'AUTO';
  
  public const MODE_ANY = 'ANY';
  
  public const MODE_NONE = 'NONE';
  protected $collection_key = 'allowedFunctionNames';
  
  public $allowedFunctionNames;
  
  public $mode;
  
  public $streamFunctionCallArguments;

  
  public function setAllowedFunctionNames($allowedFunctionNames)
  {
    $this->allowedFunctionNames = $allowedFunctionNames;
  }
  
  public function getAllowedFunctionNames()
  {
    return $this->allowedFunctionNames;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setStreamFunctionCallArguments($streamFunctionCallArguments)
  {
    $this->streamFunctionCallArguments = $streamFunctionCallArguments;
  }
  
  public function getStreamFunctionCallArguments()
  {
    return $this->streamFunctionCallArguments;
  }
}


class_alias(GoogleCloudAiplatformV1FunctionCallingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FunctionCallingConfig');
