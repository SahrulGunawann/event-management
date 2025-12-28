<?php


namespace Google\Service\Baremetalsolution;

class SnapshotSchedulePolicy extends \Google\Collection
{
  protected $collection_key = 'schedules';
  
  public $description;
  
  public $id;
  
  public $labels;
  
  public $name;
  protected $schedulesType = Schedule::class;
  protected $schedulesDataType = 'array';
  
  public $state;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchedules($schedules)
  {
    $this->schedules = $schedules;
  }
  
  public function getSchedules()
  {
    return $this->schedules;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(SnapshotSchedulePolicy::class, 'Google_Service_Baremetalsolution_SnapshotSchedulePolicy');
