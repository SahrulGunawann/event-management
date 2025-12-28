<?php


namespace Google\Service\CloudDeploy;

class TerminateJobRunRequest extends \Google\Collection
{
  protected $collection_key = 'overrideDeployPolicy';
  
  public $overrideDeployPolicy;

  
  public function setOverrideDeployPolicy($overrideDeployPolicy)
  {
    $this->overrideDeployPolicy = $overrideDeployPolicy;
  }
  
  public function getOverrideDeployPolicy()
  {
    return $this->overrideDeployPolicy;
  }
}


class_alias(TerminateJobRunRequest::class, 'Google_Service_CloudDeploy_TerminateJobRunRequest');
