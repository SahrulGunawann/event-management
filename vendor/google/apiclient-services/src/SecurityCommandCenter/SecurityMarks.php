<?php


namespace Google\Service\SecurityCommandCenter;

class SecurityMarks extends \Google\Model
{
  
  public $canonicalName;
  
  public $marks;
  
  public $name;

  
  public function setCanonicalName($canonicalName)
  {
    $this->canonicalName = $canonicalName;
  }
  
  public function getCanonicalName()
  {
    return $this->canonicalName;
  }
  
  public function setMarks($marks)
  {
    $this->marks = $marks;
  }
  
  public function getMarks()
  {
    return $this->marks;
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


class_alias(SecurityMarks::class, 'Google_Service_SecurityCommandCenter_SecurityMarks');
