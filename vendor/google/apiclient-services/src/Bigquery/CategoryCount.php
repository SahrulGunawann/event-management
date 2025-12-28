<?php


namespace Google\Service\Bigquery;

class CategoryCount extends \Google\Model
{
  
  public $category;
  
  public $count;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
}


class_alias(CategoryCount::class, 'Google_Service_Bigquery_CategoryCount');
