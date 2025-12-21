<?php


namespace Google\Service\AndroidEnterprise;

class ServiceAccount extends \Google\Model
{
  protected $keyType = ServiceAccountKey::class;
  protected $keyDataType = '';
  
  public $name;

  
  public function setKey(ServiceAccountKey $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(ServiceAccount::class, 'Google_Service_AndroidEnterprise_ServiceAccount');
