<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1betaTopic extends \Google\Model
{
  
  public $displayName;
  
  public $mid;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMid($mid)
  {
    $this->mid = $mid;
  }
  
  public function getMid()
  {
    return $this->mid;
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


class_alias(GoogleSearchIdeahubV1betaTopic::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1betaTopic');
