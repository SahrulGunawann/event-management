<?php


namespace Google\Service\CloudDeploy;

class CustomTargetDeployMetadata extends \Google\Model
{
  
  public $skipMessage;

  
  public function setSkipMessage($skipMessage)
  {
    $this->skipMessage = $skipMessage;
  }
  
  public function getSkipMessage()
  {
    return $this->skipMessage;
  }
}


class_alias(CustomTargetDeployMetadata::class, 'Google_Service_CloudDeploy_CustomTargetDeployMetadata');
