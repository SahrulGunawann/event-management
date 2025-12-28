<?php


namespace Google\Service\AndroidEnterprise;

class ServiceAccountKey extends \Google\Model
{
  
  public const TYPE_googleCredentials = 'googleCredentials';
  
  public const TYPE_pkcs12 = 'pkcs12';
  
  public $data;
  
  public $id;
  
  public $publicData;
  
  public $type;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPublicData($publicData)
  {
    $this->publicData = $publicData;
  }
  
  public function getPublicData()
  {
    return $this->publicData;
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


class_alias(ServiceAccountKey::class, 'Google_Service_AndroidEnterprise_ServiceAccountKey');
