<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2OrgPolicy extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudSecuritycenterV2OrgPolicy::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2OrgPolicy');
