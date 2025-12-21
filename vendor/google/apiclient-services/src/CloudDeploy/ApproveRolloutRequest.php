<?php


namespace Google\Service\CloudDeploy;

class ApproveRolloutRequest extends \Google\Collection
{
  protected $collection_key = 'overrideDeployPolicy';
  
  public $approved;
  
  public $overrideDeployPolicy;

  
  public function setApproved($approved)
  {
    $this->approved = $approved;
  }
  
  public function getApproved()
  {
    return $this->approved;
  }
  
  public function setOverrideDeployPolicy($overrideDeployPolicy)
  {
    $this->overrideDeployPolicy = $overrideDeployPolicy;
  }
  
  public function getOverrideDeployPolicy()
  {
    return $this->overrideDeployPolicy;
  }
}


class_alias(ApproveRolloutRequest::class, 'Google_Service_CloudDeploy_ApproveRolloutRequest');
