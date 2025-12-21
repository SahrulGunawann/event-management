<?php


namespace Google\Service\CloudSearch;

class Triggers extends \Google\Collection
{
  protected $collection_key = 'triggers';
  protected $triggersType = Trigger::class;
  protected $triggersDataType = 'array';

  
  public function setTriggers($triggers)
  {
    $this->triggers = $triggers;
  }
  
  public function getTriggers()
  {
    return $this->triggers;
  }
}


class_alias(Triggers::class, 'Google_Service_CloudSearch_Triggers');
