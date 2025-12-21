<?php


namespace Google\Service\SecurityCommandCenter;

class Asset extends \Google\Model
{
  
  public $canonicalName;
  
  public $createTime;
  protected $iamPolicyType = IamPolicy::class;
  protected $iamPolicyDataType = '';
  
  public $name;
  
  public $resourceProperties;
  protected $securityCenterPropertiesType = SecurityCenterProperties::class;
  protected $securityCenterPropertiesDataType = '';
  protected $securityMarksType = SecurityMarks::class;
  protected $securityMarksDataType = '';
  
  public $updateTime;

  
  public function setCanonicalName($canonicalName)
  {
    $this->canonicalName = $canonicalName;
  }
  
  public function getCanonicalName()
  {
    return $this->canonicalName;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setIamPolicy(IamPolicy $iamPolicy)
  {
    $this->iamPolicy = $iamPolicy;
  }
  
  public function getIamPolicy()
  {
    return $this->iamPolicy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceProperties($resourceProperties)
  {
    $this->resourceProperties = $resourceProperties;
  }
  
  public function getResourceProperties()
  {
    return $this->resourceProperties;
  }
  
  public function setSecurityCenterProperties(SecurityCenterProperties $securityCenterProperties)
  {
    $this->securityCenterProperties = $securityCenterProperties;
  }
  
  public function getSecurityCenterProperties()
  {
    return $this->securityCenterProperties;
  }
  
  public function setSecurityMarks(SecurityMarks $securityMarks)
  {
    $this->securityMarks = $securityMarks;
  }
  
  public function getSecurityMarks()
  {
    return $this->securityMarks;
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


class_alias(Asset::class, 'Google_Service_SecurityCommandCenter_Asset');
