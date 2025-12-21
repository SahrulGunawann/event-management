<?php


namespace Google\Service\CloudSearch;

class FreshnessOptions extends \Google\Model
{
  
  public $freshnessDuration;
  
  public $freshnessProperty;

  
  public function setFreshnessDuration($freshnessDuration)
  {
    $this->freshnessDuration = $freshnessDuration;
  }
  
  public function getFreshnessDuration()
  {
    return $this->freshnessDuration;
  }
  
  public function setFreshnessProperty($freshnessProperty)
  {
    $this->freshnessProperty = $freshnessProperty;
  }
  
  public function getFreshnessProperty()
  {
    return $this->freshnessProperty;
  }
}


class_alias(FreshnessOptions::class, 'Google_Service_CloudSearch_FreshnessOptions');
