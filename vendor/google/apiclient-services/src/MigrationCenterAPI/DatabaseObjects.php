<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseObjects extends \Google\Model
{
  
  public const CATEGORY_CATEGORY_UNSPECIFIED = 'CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_TABLE = 'TABLE';
  
  public const CATEGORY_INDEX = 'INDEX';
  
  public const CATEGORY_CONSTRAINTS = 'CONSTRAINTS';
  
  public const CATEGORY_VIEWS = 'VIEWS';
  
  public const CATEGORY_SOURCE_CODE = 'SOURCE_CODE';
  
  public const CATEGORY_OTHER = 'OTHER';
  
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


class_alias(DatabaseObjects::class, 'Google_Service_MigrationCenterAPI_DatabaseObjects');
