<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RuntimeTraceConfigOverride extends \Google\Model
{
  
  public $apiProxy;
  
  public $name;
  
  public $revisionCreateTime;
  
  public $revisionId;
  protected $samplingConfigType = GoogleCloudApigeeV1RuntimeTraceSamplingConfig::class;
  protected $samplingConfigDataType = '';
  
  public $uid;

  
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
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setSamplingConfig(GoogleCloudApigeeV1RuntimeTraceSamplingConfig $samplingConfig)
  {
    $this->samplingConfig = $samplingConfig;
  }
  
  public function getSamplingConfig()
  {
    return $this->samplingConfig;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(GoogleCloudApigeeV1RuntimeTraceConfigOverride::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RuntimeTraceConfigOverride');
