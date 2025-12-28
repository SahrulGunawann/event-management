<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageMaterialIcon extends \Google\Model
{
  
  public $fill;
  
  public $grade;
  
  public $name;
  
  public $weight;

  
  public function setFill($fill)
  {
    $this->fill = $fill;
  }
  
  public function getFill()
  {
    return $this->fill;
  }
  
  public function setGrade($grade)
  {
    $this->grade = $grade;
  }
  
  public function getGrade()
  {
    return $this->grade;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(AppsDynamiteStorageMaterialIcon::class, 'Google_Service_CloudSearch_AppsDynamiteStorageMaterialIcon');
