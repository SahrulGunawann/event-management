<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TraceConfigOverride extends \Google\Model
{
  
  public $apiProxy;
  
  public $name;
  protected $samplingConfigType = GoogleCloudApigeeV1TraceSamplingConfig::class;
  protected $samplingConfigDataType = '';

  
  public function setApiProxy($apiProxy)
  {
    $this->apiProxy = $apiProxy;
  }
  
  public function getApiProxy()
  {
    return $this->apiProxy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSamplingConfig(GoogleCloudApigeeV1TraceSamplingConfig $samplingConfig)
  {
    $this->samplingConfig = $samplingConfig;
  }
  
  public function getSamplingConfig()
  {
    return $this->samplingConfig;
  }
}


class_alias(GoogleCloudApigeeV1TraceConfigOverride::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TraceConfigOverride');
