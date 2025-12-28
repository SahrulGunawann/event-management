<?php


namespace Google\Service\AdExchangeBuyerII;

class TargetingCriteria extends \Google\Collection
{
  protected $collection_key = 'inclusions';
  protected $exclusionsType = TargetingValue::class;
  protected $exclusionsDataType = 'array';
  protected $inclusionsType = TargetingValue::class;
  protected $inclusionsDataType = 'array';
  
  public $key;

  
  public function setExclusions($exclusions)
  {
    $this->exclusions = $exclusions;
  }
  
  public function getExclusions()
  {
    return $this->exclusions;
  }
  
  public function setInclusions($inclusions)
  {
    $this->inclusions = $inclusions;
  }
  
  public function getInclusions()
  {
    return $this->inclusions;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(TargetingCriteria::class, 'Google_Service_AdExchangeBuyerII_TargetingCriteria');
