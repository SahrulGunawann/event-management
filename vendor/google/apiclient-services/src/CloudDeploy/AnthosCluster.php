<?php


namespace Google\Service\CloudDeploy;

class AnthosCluster extends \Google\Model
{
  
  public $membership;

  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
}


class_alias(AnthosCluster::class, 'Google_Service_CloudDeploy_AnthosCluster');
