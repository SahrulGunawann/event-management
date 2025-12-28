<?php


namespace Google\Service\Vision;

class ProductSet extends \Google\Model
{
  
  public $displayName;
  protected $indexErrorType = Status::class;
  protected $indexErrorDataType = '';
  
  public $indexTime;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIndexError(Status $indexError)
  {
    $this->indexError = $indexError;
  }
  
  public function getIndexError()
  {
    return $this->indexError;
  }
  
  public function setIndexTime($indexTime)
  {
    $this->indexTime = $indexTime;
  }
  
  public function getIndexTime()
  {
    return $this->indexTime;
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


class_alias(ProductSet::class, 'Google_Service_Vision_ProductSet');
