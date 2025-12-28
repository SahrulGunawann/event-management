<?php


namespace Google\Service\SecurityCommandCenter;

class ComplianceSnapshot extends \Google\Model
{
  
  public $category;
  
  public $cloudProvider;
  
  public $complianceStandard;
  
  public $complianceVersion;
  
  public $count;
  
  public $leafContainerResource;
  
  public $name;
  
  public $snapshotTime;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCloudProvider($cloudProvider)
  {
    $this->cloudProvider = $cloudProvider;
  }
  
  public function getCloudProvider()
  {
    return $this->cloudProvider;
  }
  
  public function setComplianceStandard($complianceStandard)
  {
    $this->complianceStandard = $complianceStandard;
  }
  
  public function getComplianceStandard()
  {
    return $this->complianceStandard;
  }
  
  public function setComplianceVersion($complianceVersion)
  {
    $this->complianceVersion = $complianceVersion;
  }
  
  public function getComplianceVersion()
  {
    return $this->complianceVersion;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setLeafContainerResource($leafContainerResource)
  {
    $this->leafContainerResource = $leafContainerResource;
  }
  
  public function getLeafContainerResource()
  {
    return $this->leafContainerResource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
}


class_alias(ComplianceSnapshot::class, 'Google_Service_SecurityCommandCenter_ComplianceSnapshot');
