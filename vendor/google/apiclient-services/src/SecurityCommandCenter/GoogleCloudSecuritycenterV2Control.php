<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Control extends \Google\Model
{
  
  public $controlName;
  
  public $displayName;

  
  public function setControlName($controlName)
  {
    $this->controlName = $controlName;
  }
  
  public function getControlName()
  {
    return $this->controlName;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudSecuritycenterV2Control::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Control');
