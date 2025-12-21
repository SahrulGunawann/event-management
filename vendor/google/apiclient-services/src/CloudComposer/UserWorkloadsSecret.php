<?php


namespace Google\Service\CloudComposer;

class UserWorkloadsSecret extends \Google\Model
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


class_alias(UserWorkloadsSecret::class, 'Google_Service_CloudComposer_UserWorkloadsSecret');
