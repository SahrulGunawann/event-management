<?php


namespace Google\Service\Reports;

class ActivityEvents extends \Google\Collection
{
  protected $collection_key = 'resourceIds';
  
  public $name;
  protected $parametersType = ActivityEventsParameters::class;
  protected $parametersDataType = 'array';
  
  public $resourceIds;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setResourceIds($resourceIds)
  {
    $this->resourceIds = $resourceIds;
  }
  
  public function getResourceIds()
  {
    return $this->resourceIds;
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


class_alias(ActivityEvents::class, 'Google_Service_Reports_ActivityEvents');
