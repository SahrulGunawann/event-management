<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeploymentGroupConfig extends \Google\Model
{
  
  public const DEPLOYMENT_GROUP_TYPE_DEPLOYMENT_GROUP_TYPE_UNSPECIFIED = 'DEPLOYMENT_GROUP_TYPE_UNSPECIFIED';
  
  public const DEPLOYMENT_GROUP_TYPE_STANDARD = 'STANDARD';
  
  public const DEPLOYMENT_GROUP_TYPE_EXTENSIBLE = 'EXTENSIBLE';
  
  public $deploymentGroupType;
  
  public $name;
  
  public $revisionId;
  
  public $uid;

  
  public function setDeploymentGroupType($deploymentGroupType)
  {
    $this->deploymentGroupType = $deploymentGroupType;
  }
  
  public function getDeploymentGroupType()
  {
    return $this->deploymentGroupType;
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


class_alias(GoogleCloudApigeeV1DeploymentGroupConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeploymentGroupConfig');
