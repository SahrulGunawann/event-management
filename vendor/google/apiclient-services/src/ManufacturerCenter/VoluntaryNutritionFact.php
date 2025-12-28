<?php


namespace Google\Service\ManufacturerCenter;

class VoluntaryNutritionFact extends \Google\Model
{
  
  public $dailyPercentage;
  
  public $name;
  protected $valueType = FloatUnit::class;
  protected $valueDataType = '';

  public function setDailyPercentage($dailyPercentage)
  {
    $this->dailyPercentage = $dailyPercentage;
  }
  public function getDailyPercentage()
  {
    return $this->dailyPercentage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue(FloatUnit $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(VoluntaryNutritionFact::class, 'Google_Service_ManufacturerCenter_VoluntaryNutritionFact');
