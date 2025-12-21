<?php


namespace Google\Service\Spanner;

class AdapterSession extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AdapterSession::class, 'Google_Service_Spanner_AdapterSession');
