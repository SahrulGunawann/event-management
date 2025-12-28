<?php


namespace Google\Service\PagespeedInsights;

class CategoryGroupV5 extends \Google\Model
{
  
  public $description;
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(CategoryGroupV5::class, 'Google_Service_PagespeedInsights_CategoryGroupV5');
