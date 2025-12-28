<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaControlBoostAction extends \Google\Model
{
  
  public $boost;
  
  public $dataStore;
  
  public $filter;
  
  public $fixedBoost;
  protected $interpolationBoostSpecType = GoogleCloudDiscoveryengineV1alphaControlBoostActionInterpolationBoostSpec::class;
  protected $interpolationBoostSpecDataType = '';

  
  public function setBoost($boost)
  {
    $this->boost = $boost;
  }
  
  public function getBoost()
  {
    return $this->boost;
  }
  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setFixedBoost($fixedBoost)
  {
    $this->fixedBoost = $fixedBoost;
  }
  
  public function getFixedBoost()
  {
    return $this->fixedBoost;
  }
  
  public function setInterpolationBoostSpec(GoogleCloudDiscoveryengineV1alphaControlBoostActionInterpolationBoostSpec $interpolationBoostSpec)
  {
    $this->interpolationBoostSpec = $interpolationBoostSpec;
  }
  
  public function getInterpolationBoostSpec()
  {
    return $this->interpolationBoostSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaControlBoostAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaControlBoostAction');
