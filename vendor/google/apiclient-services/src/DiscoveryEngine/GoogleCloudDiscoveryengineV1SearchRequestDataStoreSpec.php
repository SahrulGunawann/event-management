<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchRequestDataStoreSpec extends \Google\Model
{
  protected $boostSpecType = GoogleCloudDiscoveryengineV1SearchRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  
  public $customSearchOperators;
  
  public $dataStore;
  
  public $filter;

  
  public function setBoostSpec(GoogleCloudDiscoveryengineV1SearchRequestBoostSpec $boostSpec)
  {
    $this->boostSpec = $boostSpec;
  }
  
  public function getBoostSpec()
  {
    return $this->boostSpec;
  }
  
  public function setCustomSearchOperators($customSearchOperators)
  {
    $this->customSearchOperators = $customSearchOperators;
  }
  
  public function getCustomSearchOperators()
  {
    return $this->customSearchOperators;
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
}


class_alias(GoogleCloudDiscoveryengineV1SearchRequestDataStoreSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchRequestDataStoreSpec');
