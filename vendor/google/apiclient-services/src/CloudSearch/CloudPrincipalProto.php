<?php


namespace Google\Service\CloudSearch;

class CloudPrincipalProto extends \Google\Model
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


class_alias(CloudPrincipalProto::class, 'Google_Service_CloudSearch_CloudPrincipalProto');
