<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ComplianceDetails extends \Google\Collection
{
  protected $collection_key = 'frameworks';
  protected $cloudControlType = GoogleCloudSecuritycenterV2CloudControl::class;
  protected $cloudControlDataType = '';
  
  public $cloudControlDeploymentNames;
  protected $frameworksType = GoogleCloudSecuritycenterV2Framework::class;
  protected $frameworksDataType = 'array';

  
  public function setCloudControl(GoogleCloudSecuritycenterV2CloudControl $cloudControl)
  {
    $this->cloudControl = $cloudControl;
  }
  
  public function getCloudControl()
  {
    return $this->cloudControl;
  }
  
  public function setCloudControlDeploymentNames($cloudControlDeploymentNames)
  {
    $this->cloudControlDeploymentNames = $cloudControlDeploymentNames;
  }
  
  public function getCloudControlDeploymentNames()
  {
    return $this->cloudControlDeploymentNames;
  }
  
  public function setFrameworks($frameworks)
  {
    $this->frameworks = $frameworks;
  }
  
  public function getFrameworks()
  {
    return $this->frameworks;
  }
}


class_alias(GoogleCloudSecuritycenterV2ComplianceDetails::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ComplianceDetails');
