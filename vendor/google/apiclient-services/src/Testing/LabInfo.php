<?php


namespace Google\Service\Testing;

class LabInfo extends \Google\Model
{
  
  public $name;
  
  public $regionCode;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(LabInfo::class, 'Google_Service_Testing_LabInfo');
