<?php


namespace Google\Service\CloudIAP;

class IapResource extends \Google\Collection
{
  protected $collection_key = 'locations';
  
  public $expectedNextState;
  
  public $labels;
  
  public $locations;
  
  public $name;
  protected $nextStateOfTagsType = NextStateOfTags::class;
  protected $nextStateOfTagsDataType = '';
  
  public $service;
  
  public $type;

  
  public function setExpectedNextState($expectedNextState)
  {
    $this->expectedNextState = $expectedNextState;
  }
  
  public function getExpectedNextState()
  {
    return $this->expectedNextState;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNextStateOfTags(NextStateOfTags $nextStateOfTags)
  {
    $this->nextStateOfTags = $nextStateOfTags;
  }
  
  public function getNextStateOfTags()
  {
    return $this->nextStateOfTags;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(IapResource::class, 'Google_Service_CloudIAP_IapResource');
