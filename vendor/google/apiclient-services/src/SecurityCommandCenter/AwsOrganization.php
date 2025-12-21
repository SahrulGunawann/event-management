<?php


namespace Google\Service\SecurityCommandCenter;

class AwsOrganization extends \Google\Model
{
  
  public $id;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(AwsOrganization::class, 'Google_Service_SecurityCommandCenter_AwsOrganization');
