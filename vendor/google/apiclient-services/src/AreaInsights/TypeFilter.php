<?php


namespace Google\Service\AreaInsights;

class TypeFilter extends \Google\Collection
{
  protected $collection_key = 'includedTypes';
  
  public $excludedPrimaryTypes;
  
  public $excludedTypes;
  
  public $includedPrimaryTypes;
  
  public $includedTypes;

  
  public function setExcludedPrimaryTypes($excludedPrimaryTypes)
  {
    $this->excludedPrimaryTypes = $excludedPrimaryTypes;
  }
  
  public function getExcludedPrimaryTypes()
  {
    return $this->excludedPrimaryTypes;
  }
  
  public function setExcludedTypes($excludedTypes)
  {
    $this->excludedTypes = $excludedTypes;
  }
  
  public function getExcludedTypes()
  {
    return $this->excludedTypes;
  }
  
  public function setIncludedPrimaryTypes($includedPrimaryTypes)
  {
    $this->includedPrimaryTypes = $includedPrimaryTypes;
  }
  
  public function getIncludedPrimaryTypes()
  {
    return $this->includedPrimaryTypes;
  }
  
  public function setIncludedTypes($includedTypes)
  {
    $this->includedTypes = $includedTypes;
  }
  
  public function getIncludedTypes()
  {
    return $this->includedTypes;
  }
}


class_alias(TypeFilter::class, 'Google_Service_AreaInsights_TypeFilter');
