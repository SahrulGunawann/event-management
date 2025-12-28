<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeploymentChangeReportRoutingConflict extends \Google\Model
{
  protected $conflictingDeploymentType = GoogleCloudApigeeV1DeploymentChangeReportRoutingDeployment::class;
  protected $conflictingDeploymentDataType = '';
  
  public $description;
  
  public $environmentGroup;

  
  public function setConflictingDeployment(GoogleCloudApigeeV1DeploymentChangeReportRoutingDeployment $conflictingDeployment)
  {
    $this->conflictingDeployment = $conflictingDeployment;
  }
  
  public function getConflictingDeployment()
  {
    return $this->conflictingDeployment;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnvironmentGroup($environmentGroup)
  {
    $this->environmentGroup = $environmentGroup;
  }
  
  public function getEnvironmentGroup()
  {
    return $this->environmentGroup;
  }
}


class_alias(GoogleCloudApigeeV1DeploymentChangeReportRoutingConflict::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeploymentChangeReportRoutingConflict');
