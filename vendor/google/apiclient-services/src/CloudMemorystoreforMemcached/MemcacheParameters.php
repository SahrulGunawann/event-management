<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class MemcacheParameters extends \Google\Model
{
  
  public $id;
  
  public $params;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
}


class_alias(MemcacheParameters::class, 'Google_Service_CloudMemorystoreforMemcached_MemcacheParameters');
