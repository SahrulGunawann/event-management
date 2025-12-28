<?php


namespace Google\Service\SecretManager;

class Topic extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Topic::class, 'Google_Service_SecretManager_Topic');
