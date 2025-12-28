<?php


namespace Google\Service\SecurityPosture;

class PostureDetails extends \Google\Model
{
  
  public $policySet;
  
  public $posture;
  
  public $postureDeployment;
  
  public $postureDeploymentTargetResource;
  
  public $postureRevisionId;

  
  public function setPolicySet($policySet)
  {
    $this->policySet = $policySet;
  }
  
  public function getPolicySet()
  {
    return $this->policySet;
  }
  
  public function setPosture($posture)
  {
    $this->posture = $posture;
  }
  
  public function getPosture()
  {
    return $this->posture;
  }
  
  public function setPostureDeployment($postureDeployment)
  {
    $this->postureDeployment = $postureDeployment;
  }
  
  public function getPostureDeployment()
  {
    return $this->postureDeployment;
  }
  
  public function setPostureDeploymentTargetResource($postureDeploymentTargetResource)
  {
    $this->postureDeploymentTargetResource = $postureDeploymentTargetResource;
  }
  
  public function getPostureDeploymentTargetResource()
  {
    return $this->postureDeploymentTargetResource;
  }
  
  public function setPostureRevisionId($postureRevisionId)
  {
    $this->postureRevisionId = $postureRevisionId;
  }
  
  public function getPostureRevisionId()
  {
    return $this->postureRevisionId;
  }
}


class_alias(PostureDetails::class, 'Google_Service_SecurityPosture_PostureDetails');
