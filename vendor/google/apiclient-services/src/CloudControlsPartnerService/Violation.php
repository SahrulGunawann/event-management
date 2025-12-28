<?php


namespace Google\Service\CloudControlsPartnerService;

class Violation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RESOLVED = 'RESOLVED';
  
  public const STATE_UNRESOLVED = 'UNRESOLVED';
  
  public const STATE_EXCEPTION = 'EXCEPTION';
  
  public $beginTime;
  
  public $category;
  
  public $description;
  
  public $folderId;
  
  public $name;
  
  public $nonCompliantOrgPolicy;
  protected $remediationType = Remediation::class;
  protected $remediationDataType = '';
  
  public $resolveTime;
  
  public $state;
  
  public $updateTime;

  
  public function setBeginTime($beginTime)
  {
    $this->beginTime = $beginTime;
  }
  
  public function getBeginTime()
  {
    return $this->beginTime;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFolderId($folderId)
  {
    $this->folderId = $folderId;
  }
  
  public function getFolderId()
  {
    return $this->folderId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNonCompliantOrgPolicy($nonCompliantOrgPolicy)
  {
    $this->nonCompliantOrgPolicy = $nonCompliantOrgPolicy;
  }
  
  public function getNonCompliantOrgPolicy()
  {
    return $this->nonCompliantOrgPolicy;
  }
  
  public function setRemediation(Remediation $remediation)
  {
    $this->remediation = $remediation;
  }
  
  public function getRemediation()
  {
    return $this->remediation;
  }
  
  public function setResolveTime($resolveTime)
  {
    $this->resolveTime = $resolveTime;
  }
  
  public function getResolveTime()
  {
    return $this->resolveTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(Violation::class, 'Google_Service_CloudControlsPartnerService_Violation');
