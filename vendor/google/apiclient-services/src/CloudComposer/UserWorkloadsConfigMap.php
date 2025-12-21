<?php


namespace Google\Service\CloudComposer;

class UserWorkloadsConfigMap extends \Google\Model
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


class_alias(UserWorkloadsConfigMap::class, 'Google_Service_CloudComposer_UserWorkloadsConfigMap');
