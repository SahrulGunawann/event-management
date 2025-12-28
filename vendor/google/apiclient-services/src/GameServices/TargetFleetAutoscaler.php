<?php


namespace Google\Service\GameServices;

class TargetFleetAutoscaler extends \Google\Model
{
  
  public $name;
  protected $specSourceType = SpecSource::class;
  protected $specSourceDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSpecSource(SpecSource $specSource)
  {
    $this->specSource = $specSource;
  }
  
  public function getSpecSource()
  {
    return $this->specSource;
  }
}


class_alias(TargetFleetAutoscaler::class, 'Google_Service_GameServices_TargetFleetAutoscaler');
