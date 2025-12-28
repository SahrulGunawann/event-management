<?php


namespace Google\Service\Appengine;

class AuthorizedDomain extends \Google\Model
{
  
  public $id;
  
  public $name;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(AuthorizedDomain::class, 'Google_Service_Appengine_AuthorizedDomain');
