<?php


namespace Google\Service\Dataflow;

class RuntimeMetadata extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = ParameterMetadata::class;
  protected $parametersDataType = 'array';
  protected $sdkInfoType = SDKInfo::class;
  protected $sdkInfoDataType = '';

  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setSdkInfo(SDKInfo $sdkInfo)
  {
    $this->sdkInfo = $sdkInfo;
  }
  
  public function getSdkInfo()
  {
    return $this->sdkInfo;
  }
}


class_alias(RuntimeMetadata::class, 'Google_Service_Dataflow_RuntimeMetadata');
