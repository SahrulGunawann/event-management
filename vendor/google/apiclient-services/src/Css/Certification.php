<?php


namespace Google\Service\Css;

class Certification extends \Google\Model
{
  
  public $authority;
  
  public $code;
  
  public $name;

  
  public function setAuthority($authority)
  {
    $this->authority = $authority;
  }
  
  public function getAuthority()
  {
    return $this->authority;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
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


class_alias(Certification::class, 'Google_Service_Css_Certification');
