<?php


namespace Google\Service\Datastream;

class SalesforceSourceConfig extends \Google\Model
{
  protected $excludeObjectsType = SalesforceOrg::class;
  protected $excludeObjectsDataType = '';
  protected $includeObjectsType = SalesforceOrg::class;
  protected $includeObjectsDataType = '';
  
  public $pollingInterval;

  
  public function setExcludeObjects(SalesforceOrg $excludeObjects)
  {
    $this->excludeObjects = $excludeObjects;
  }
  
  public function getExcludeObjects()
  {
    return $this->excludeObjects;
  }
  
  public function setIncludeObjects(SalesforceOrg $includeObjects)
  {
    $this->includeObjects = $includeObjects;
  }
  
  public function getIncludeObjects()
  {
    return $this->includeObjects;
  }
  
  public function setPollingInterval($pollingInterval)
  {
    $this->pollingInterval = $pollingInterval;
  }
  
  public function getPollingInterval()
  {
    return $this->pollingInterval;
  }
}


class_alias(SalesforceSourceConfig::class, 'Google_Service_Datastream_SalesforceSourceConfig');
