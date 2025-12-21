<?php


namespace Google\Service\MigrationCenterAPI;

class PayloadFile extends \Google\Model
{
  
  public $data;
  
  public $name;

  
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
}


class_alias(PayloadFile::class, 'Google_Service_MigrationCenterAPI_PayloadFile');
