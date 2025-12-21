<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityMonitoringCondition extends \Google\Model
{
  
  public $createTime;
  protected $includeType = GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArray::class;
  protected $includeDataType = '';
  protected $includeAllResourcesType = GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestIncludeAll::class;
  protected $includeAllResourcesDataType = '';
  
  public $name;
  
  public $profile;
  
  public $scope;
  
  public $totalDeployedResources;
  
  public $totalMonitoredResources;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInclude(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArray $include)
  {
    $this->include = $include;
  }
  
  public function getInclude()
  {
    return $this->include;
  }
  
  public function setIncludeAllResources(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestIncludeAll $includeAllResources)
  {
    $this->includeAllResources = $includeAllResources;
  }
  
  public function getIncludeAllResources()
  {
    return $this->includeAllResources;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProfile($profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setTotalDeployedResources($totalDeployedResources)
  {
    $this->totalDeployedResources = $totalDeployedResources;
  }
  
  public function getTotalDeployedResources()
  {
    return $this->totalDeployedResources;
  }
  
  public function setTotalMonitoredResources($totalMonitoredResources)
  {
    $this->totalMonitoredResources = $totalMonitoredResources;
  }
  
  public function getTotalMonitoredResources()
  {
    return $this->totalMonitoredResources;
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


class_alias(GoogleCloudApigeeV1SecurityMonitoringCondition::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityMonitoringCondition');
