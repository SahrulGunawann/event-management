<?php


namespace Google\Service\CloudResourceManager;

class EffectiveTagBindingCollection extends \Google\Model
{
  
  public $effectiveTags;
  
  public $fullResourceName;
  
  public $name;

  
  public function setEffectiveTags($effectiveTags)
  {
    $this->effectiveTags = $effectiveTags;
  }
  
  public function getEffectiveTags()
  {
    return $this->effectiveTags;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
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


class_alias(EffectiveTagBindingCollection::class, 'Google_Service_CloudResourceManager_EffectiveTagBindingCollection');
