<?php


namespace Google\Service\Analytics;

class GoalParentLink extends \Google\Model
{
  
  public $href;
  
  public $type;

  
  public function setHref($href)
  {
    $this->href = $href;
  }
  
  public function getHref()
  {
    return $this->href;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoalParentLink::class, 'Google_Service_Analytics_GoalParentLink');
