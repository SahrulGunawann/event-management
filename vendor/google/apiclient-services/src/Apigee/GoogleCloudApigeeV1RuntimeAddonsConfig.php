<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RuntimeAddonsConfig extends \Google\Model
{
  protected $analyticsConfigType = GoogleCloudApigeeV1RuntimeAnalyticsConfig::class;
  protected $analyticsConfigDataType = '';
  protected $apiSecurityConfigType = GoogleCloudApigeeV1RuntimeApiSecurityConfig::class;
  protected $apiSecurityConfigDataType = '';
  
  public $name;
  
  public $revisionId;
  
  public $uid;

  
  public function setAnalyticsConfig(GoogleCloudApigeeV1RuntimeAnalyticsConfig $analyticsConfig)
  {
    $this->analyticsConfig = $analyticsConfig;
  }
  
  public function getAnalyticsConfig()
  {
    return $this->analyticsConfig;
  }
  
  public function setApiSecurityConfig(GoogleCloudApigeeV1RuntimeApiSecurityConfig $apiSecurityConfig)
  {
    $this->apiSecurityConfig = $apiSecurityConfig;
  }
  
  public function getApiSecurityConfig()
  {
    return $this->apiSecurityConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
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


class_alias(GoogleCloudApigeeV1RuntimeAddonsConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RuntimeAddonsConfig');
