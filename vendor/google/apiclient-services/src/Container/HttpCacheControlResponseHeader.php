<?php


namespace Google\Service\Container;

class HttpCacheControlResponseHeader extends \Google\Model
{
  
  public $age;
  
  public $directive;
  
  public $expires;

  
  public function setAge($age)
  {
    $this->age = $age;
  }
  
  public function getAge()
  {
    return $this->age;
  }
  
  public function setDirective($directive)
  {
    $this->directive = $directive;
  }
  
  public function getDirective()
  {
    return $this->directive;
  }
  
  public function setExpires($expires)
  {
    $this->expires = $expires;
  }
  
  public function getExpires()
  {
    return $this->expires;
  }
}


class_alias(HttpCacheControlResponseHeader::class, 'Google_Service_Container_HttpCacheControlResponseHeader');
