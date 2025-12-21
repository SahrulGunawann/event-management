<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Disk extends \Google\Model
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


class_alias(GoogleCloudSecuritycenterV2Disk::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Disk');
