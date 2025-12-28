<?php


namespace Google\Service\Appengine;

class ResourceRecord extends \Google\Model
{
  
  public const TYPE_RECORD_TYPE_UNSPECIFIED = 'RECORD_TYPE_UNSPECIFIED';
  
  public const TYPE_A = 'A';
  
  public const TYPE_AAAA = 'AAAA';
  
  public const TYPE_CNAME = 'CNAME';
  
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


class_alias(ResourceRecord::class, 'Google_Service_Appengine_ResourceRecord');
