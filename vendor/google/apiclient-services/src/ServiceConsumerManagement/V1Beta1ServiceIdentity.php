<?php


namespace Google\Service\ServiceConsumerManagement;

class V1Beta1ServiceIdentity extends \Google\Model
{
  
  public $email;
  
  public $name;
  
  public $projectRole;
  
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
  
  public function setProjectRole($projectRole)
  {
    $this->projectRole = $projectRole;
  }
  
  public function getProjectRole()
  {
    return $this->projectRole;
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


class_alias(V1Beta1ServiceIdentity::class, 'Google_Service_ServiceConsumerManagement_V1Beta1ServiceIdentity');
