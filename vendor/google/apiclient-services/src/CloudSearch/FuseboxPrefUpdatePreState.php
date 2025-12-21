<?php


namespace Google\Service\CloudSearch;

class FuseboxPrefUpdatePreState extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(FuseboxPrefUpdatePreState::class, 'Google_Service_CloudSearch_FuseboxPrefUpdatePreState');
