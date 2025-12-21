<?php


namespace Google\Service\CloudDeploy;

class ReleaseReadyCondition extends \Google\Model
{
  
  public $status;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ReleaseReadyCondition::class, 'Google_Service_CloudDeploy_ReleaseReadyCondition');
