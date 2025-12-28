<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2SecurityPosture extends \Google\Collection
{
  protected $collection_key = 'policyDriftDetails';
  
  public $changedPolicy;
  
  public $name;
  
  public $policy;
  protected $policyDriftDetailsType = GoogleCloudSecuritycenterV2PolicyDriftDetails::class;
  protected $policyDriftDetailsDataType = 'array';
  
  public $policySet;
  
  public $postureDeployment;
  
  public $postureDeploymentResource;
  
  public $revisionId;

  
  public function setChangedPolicy($changedPolicy)
  {
    $this->changedPolicy = $changedPolicy;
  }
  
  public function getChangedPolicy()
  {
    return $this->changedPolicy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setPolicyDriftDetails($policyDriftDetails)
  {
    $this->policyDriftDetails = $policyDriftDetails;
  }
  
  public function getPolicyDriftDetails()
  {
    return $this->policyDriftDetails;
  }
  
  public function setPolicySet($policySet)
  {
    $this->policySet = $policySet;
  }
  
  public function getPolicySet()
  {
    return $this->policySet;
  }
  
  public function setPostureDeployment($postureDeployment)
  {
    $this->postureDeployment = $postureDeployment;
  }
  
  public function getPostureDeployment()
  {
    return $this->postureDeployment;
  }
  
  public function setPostureDeploymentResource($postureDeploymentResource)
  {
    $this->postureDeploymentResource = $postureDeploymentResource;
  }
  
  public function getPostureDeploymentResource()
  {
    return $this->postureDeploymentResource;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(GoogleCloudSecuritycenterV2SecurityPosture::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2SecurityPosture');
