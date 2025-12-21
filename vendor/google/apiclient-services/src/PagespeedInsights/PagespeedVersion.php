<?php


namespace Google\Service\PagespeedInsights;

class PagespeedVersion extends \Google\Model
{
  
  public $major;
  
  public $minor;

  
  public function setMajor($major)
  {
    $this->major = $major;
  }
  
  public function getMajor()
  {
    return $this->major;
  }
  
  public function setMinor($minor)
  {
    $this->minor = $minor;
  }
  
  public function getMinor()
  {
    return $this->minor;
  }
}


class_alias(PagespeedVersion::class, 'Google_Service_PagespeedInsights_PagespeedVersion');
