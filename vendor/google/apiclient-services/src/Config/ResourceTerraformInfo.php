<?php


namespace Google\Service\Config;

class ResourceTerraformInfo extends \Google\Model
{
  
  public $address;
  
  public $id;
  
  public $type;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ResourceTerraformInfo::class, 'Google_Service_Config_ResourceTerraformInfo');
