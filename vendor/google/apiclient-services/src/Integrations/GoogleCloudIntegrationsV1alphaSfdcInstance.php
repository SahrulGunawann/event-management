<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSfdcInstance extends \Google\Collection
{
  protected $collection_key = 'authConfigId';
  
  public $authConfigId;
  
  public $createTime;
  
  public $deleteTime;
  
  public $description;
  
  public $displayName;
  
  public $name;
  
  public $serviceAuthority;
  
  public $sfdcOrgId;
  
  public $updateTime;

  
  public function setAuthConfigId($authConfigId)
  {
    $this->authConfigId = $authConfigId;
  }
  
  public function getAuthConfigId()
  {
    return $this->authConfigId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAuthority($serviceAuthority)
  {
    $this->serviceAuthority = $serviceAuthority;
  }
  
  public function getServiceAuthority()
  {
    return $this->serviceAuthority;
  }
  
  public function setSfdcOrgId($sfdcOrgId)
  {
    $this->sfdcOrgId = $sfdcOrgId;
  }
  
  public function getSfdcOrgId()
  {
    return $this->sfdcOrgId;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSfdcInstance::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSfdcInstance');
