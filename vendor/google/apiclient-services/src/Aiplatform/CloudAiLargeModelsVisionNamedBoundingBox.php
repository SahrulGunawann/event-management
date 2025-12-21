<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionNamedBoundingBox extends \Google\Collection
{
  protected $collection_key = 'scores';
  
  public $classes;
  
  public $entities;
  
  public $scores;
  
  public $x1;
  
  public $x2;
  
  public $y1;
  
  public $y2;

  
  public function setClasses($classes)
  {
    $this->classes = $classes;
  }
  
  public function getClasses()
  {
    return $this->classes;
  }
  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setScores($scores)
  {
    $this->scores = $scores;
  }
  
  public function getScores()
  {
    return $this->scores;
  }
  
  public function setX1($x1)
  {
    $this->x1 = $x1;
  }
  
  public function getX1()
  {
    return $this->x1;
  }
  
  public function setX2($x2)
  {
    $this->x2 = $x2;
  }
  
  public function getX2()
  {
    return $this->x2;
  }
  
  public function setY1($y1)
  {
    $this->y1 = $y1;
  }
  
  public function getY1()
  {
    return $this->y1;
  }
  
  public function setY2($y2)
  {
    $this->y2 = $y2;
  }
  
  public function getY2()
  {
    return $this->y2;
  }
}


class_alias(CloudAiLargeModelsVisionNamedBoundingBox::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionNamedBoundingBox');
