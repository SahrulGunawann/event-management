<?php


namespace Google\Service\ServiceConsumerManagement;

class V1DefaultIdentity extends \Google\Model
{
  
  public $email;
  
  public $name;
  
  public $tag;
  
  public $uniqueId;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
  
  public function setUniqueId($uniqueId)
  {
    $this->uniqueId = $uniqueId;
  }
  
  public function getUniqueId()
  {
    return $this->uniqueId;
  }
}


class_alias(V1DefaultIdentity::class, 'Google_Service_ServiceConsumerManagement_V1DefaultIdentity');
