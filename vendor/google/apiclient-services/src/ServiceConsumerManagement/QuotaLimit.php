<?php


namespace Google\Service\ServiceConsumerManagement;

class QuotaLimit extends \Google\Model
{
  
  public $defaultLimit;
  
  public $description;
  
  public $displayName;
  
  public $duration;
  
  public $freeTier;
  
  public $maxLimit;
  
  public $metric;
  
  public $name;
  
  public $unit;
  
  public $values;

  
  public function setDefaultLimit($defaultLimit)
  {
    $this->defaultLimit = $defaultLimit;
  }
  
  public function getDefaultLimit()
  {
    return $this->defaultLimit;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setFreeTier($freeTier)
  {
    $this->freeTier = $freeTier;
  }
  
  public function getFreeTier()
  {
    return $this->freeTier;
  }
  
  public function setMaxLimit($maxLimit)
  {
    $this->maxLimit = $maxLimit;
  }
  
  public function getMaxLimit()
  {
    return $this->maxLimit;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(QuotaLimit::class, 'Google_Service_ServiceConsumerManagement_QuotaLimit');
