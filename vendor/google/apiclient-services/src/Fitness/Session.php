<?php


namespace Google\Service\Fitness;

class Session extends \Google\Model
{
  
  public $activeTimeMillis;
  
  public $activityType;
  protected $applicationType = Application::class;
  protected $applicationDataType = '';
  
  public $description;
  
  public $endTimeMillis;
  
  public $id;
  
  public $modifiedTimeMillis;
  
  public $name;
  
  public $startTimeMillis;

  
  public function setActiveTimeMillis($activeTimeMillis)
  {
    $this->activeTimeMillis = $activeTimeMillis;
  }
  
  public function getActiveTimeMillis()
  {
    return $this->activeTimeMillis;
  }
  
  public function setActivityType($activityType)
  {
    $this->activityType = $activityType;
  }
  
  public function getActivityType()
  {
    return $this->activityType;
  }
  
  public function setApplication(Application $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndTimeMillis($endTimeMillis)
  {
    $this->endTimeMillis = $endTimeMillis;
  }
  
  public function getEndTimeMillis()
  {
    return $this->endTimeMillis;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setModifiedTimeMillis($modifiedTimeMillis)
  {
    $this->modifiedTimeMillis = $modifiedTimeMillis;
  }
  
  public function getModifiedTimeMillis()
  {
    return $this->modifiedTimeMillis;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTimeMillis($startTimeMillis)
  {
    $this->startTimeMillis = $startTimeMillis;
  }
  
  public function getStartTimeMillis()
  {
    return $this->startTimeMillis;
  }
}


class_alias(Session::class, 'Google_Service_Fitness_Session');
