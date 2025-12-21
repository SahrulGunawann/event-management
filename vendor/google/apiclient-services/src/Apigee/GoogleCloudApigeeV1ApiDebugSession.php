<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiDebugSession extends \Google\Model
{
  
  public $apiProxyRevisionId;
  
  public $createTime;
  
  public $environmentId;
  
  public $id;

  
  public function setApiProxyRevisionId($apiProxyRevisionId)
  {
    $this->apiProxyRevisionId = $apiProxyRevisionId;
  }
  
  public function getApiProxyRevisionId()
  {
    return $this->apiProxyRevisionId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEnvironmentId($environmentId)
  {
    $this->environmentId = $environmentId;
  }
  
  public function getEnvironmentId()
  {
    return $this->environmentId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleCloudApigeeV1ApiDebugSession::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiDebugSession');
