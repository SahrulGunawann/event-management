<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AwsOrganizationalUnit extends \Google\Model
{
  
  public $id;
  
  public $name;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudSecuritycenterV2AwsOrganizationalUnit::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AwsOrganizationalUnit');
