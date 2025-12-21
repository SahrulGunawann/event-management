<?php


namespace Google\Service\CloudRun;

class ResourceRecord extends \Google\Model
{
  
  public $name;
  
  public $rrdata;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRrdata($rrdata)
  {
    $this->rrdata = $rrdata;
  }
  
  public function getRrdata()
  {
    return $this->rrdata;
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


class_alias(ResourceRecord::class, 'Google_Service_CloudRun_ResourceRecord');
