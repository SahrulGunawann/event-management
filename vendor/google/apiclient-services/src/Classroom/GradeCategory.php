<?php


namespace Google\Service\Classroom;

class GradeCategory extends \Google\Model
{
  
  public $defaultGradeDenominator;
  
  public $id;
  
  public $name;
  
  public $weight;

  
  public function setDefaultGradeDenominator($defaultGradeDenominator)
  {
    $this->defaultGradeDenominator = $defaultGradeDenominator;
  }
  
  public function getDefaultGradeDenominator()
  {
    return $this->defaultGradeDenominator;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(GradeCategory::class, 'Google_Service_Classroom_GradeCategory');
