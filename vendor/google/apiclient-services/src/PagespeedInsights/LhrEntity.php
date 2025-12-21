<?php


namespace Google\Service\PagespeedInsights;

class LhrEntity extends \Google\Collection
{
  protected $collection_key = 'origins';
  
  public $category;
  
  public $homepage;
  
  public $isFirstParty;
  
  public $isUnrecognized;
  
  public $name;
  
  public $origins;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setHomepage($homepage)
  {
    $this->homepage = $homepage;
  }
  
  public function getHomepage()
  {
    return $this->homepage;
  }
  
  public function setIsFirstParty($isFirstParty)
  {
    $this->isFirstParty = $isFirstParty;
  }
  
  public function getIsFirstParty()
  {
    return $this->isFirstParty;
  }
  
  public function setIsUnrecognized($isUnrecognized)
  {
    $this->isUnrecognized = $isUnrecognized;
  }
  
  public function getIsUnrecognized()
  {
    return $this->isUnrecognized;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrigins($origins)
  {
    $this->origins = $origins;
  }
  
  public function getOrigins()
  {
    return $this->origins;
  }
}


class_alias(LhrEntity::class, 'Google_Service_PagespeedInsights_LhrEntity');
