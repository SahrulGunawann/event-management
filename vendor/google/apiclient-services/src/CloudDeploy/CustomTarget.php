<?php


namespace Google\Service\CloudDeploy;

class CustomTarget extends \Google\Model
{
  
  public $customTargetType;

  
  public function setCustomTargetType($customTargetType)
  {
    $this->customTargetType = $customTargetType;
  }
  
  public function getCustomTargetType()
  {
    return $this->customTargetType;
  }
}


class_alias(CustomTarget::class, 'Google_Service_CloudDeploy_CustomTarget');
