<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeploymentChangeReportRoutingChange extends \Google\Model
{
  
  public $description;
  
  public $environmentGroup;
  protected $fromDeploymentType = GoogleCloudApigeeV1DeploymentChangeReportRoutingDeployment::class;
  protected $fromDeploymentDataType = '';
  
  public $shouldSequenceRollout;
  protected $toDeploymentType = GoogleCloudApigeeV1DeploymentChangeReportRoutingDeployment::class;
  protected $toDeploymentDataType = '';

  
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
  
  public function setFromDeployment(GoogleCloudApigeeV1DeploymentChangeReportRoutingDeployment $fromDeployment)
  {
    $this->fromDeployment = $fromDeployment;
  }
  
  public function getFromDeployment()
  {
    return $this->fromDeployment;
  }
  
  public function setShouldSequenceRollout($shouldSequenceRollout)
  {
    $this->shouldSequenceRollout = $shouldSequenceRollout;
  }
  
  public function getShouldSequenceRollout()
  {
    return $this->shouldSequenceRollout;
  }
  
  public function setToDeployment(GoogleCloudApigeeV1DeploymentChangeReportRoutingDeployment $toDeployment)
  {
    $this->toDeployment = $toDeployment;
  }
  
  public function getToDeployment()
  {
    return $this->toDeployment;
  }
}


class_alias(GoogleCloudApigeeV1DeploymentChangeReportRoutingChange::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeploymentChangeReportRoutingChange');
