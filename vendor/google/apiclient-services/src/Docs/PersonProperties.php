<?php


namespace Google\Service\Docs;

class PersonProperties extends \Google\Model
{
  
  public $email;
  
  public $name;

  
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
}


class_alias(PersonProperties::class, 'Google_Service_Docs_PersonProperties');
