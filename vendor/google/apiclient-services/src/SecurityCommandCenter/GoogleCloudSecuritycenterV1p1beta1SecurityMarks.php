<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1p1beta1SecurityMarks extends \Google\Model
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


class_alias(GoogleCloudSecuritycenterV1p1beta1SecurityMarks::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1p1beta1SecurityMarks');
