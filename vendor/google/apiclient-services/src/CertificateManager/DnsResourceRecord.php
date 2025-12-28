<?php


namespace Google\Service\CertificateManager;

class DnsResourceRecord extends \Google\Model
{
  
  public $data;
  
  public $name;
  
  public $type;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(DnsResourceRecord::class, 'Google_Service_CertificateManager_DnsResourceRecord');
