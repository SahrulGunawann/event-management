<?php


namespace Google\Service\AnalyticsHub;

class StoredProcedureConfig extends \Google\Collection
{
  protected $collection_key = 'allowedStoredProcedureTypes';
  
  public $allowedStoredProcedureTypes;
  
  public $enabled;

  
  public function setAllowedStoredProcedureTypes($allowedStoredProcedureTypes)
  {
    $this->allowedStoredProcedureTypes = $allowedStoredProcedureTypes;
  }
  
  public function getAllowedStoredProcedureTypes()
  {
    return $this->allowedStoredProcedureTypes;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(StoredProcedureConfig::class, 'Google_Service_AnalyticsHub_StoredProcedureConfig');
