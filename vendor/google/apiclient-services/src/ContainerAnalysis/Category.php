<?php


namespace Google\Service\ContainerAnalysis;

class Category extends \Google\Model
{
  
  public $categoryId;
  
  public $name;

  
  public function setCategoryId($categoryId)
  {
    $this->categoryId = $categoryId;
  }
  
  public function getCategoryId()
  {
    return $this->categoryId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Category::class, 'Google_Service_ContainerAnalysis_Category');
