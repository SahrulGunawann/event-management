<?php


namespace Google\Service\Games;

class Category extends \Google\Model
{
  
  public $category;
  
  public $experiencePoints;
  
  public $kind;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setExperiencePoints($experiencePoints)
  {
    $this->experiencePoints = $experiencePoints;
  }
  
  public function getExperiencePoints()
  {
    return $this->experiencePoints;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(Category::class, 'Google_Service_Games_Category');
