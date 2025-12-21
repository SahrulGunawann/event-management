<?php


namespace Google\Service\CloudDomains;

class GoogleDomainsDns extends \Google\Collection
{
  
  public const DS_STATE_DS_STATE_UNSPECIFIED = 'DS_STATE_UNSPECIFIED';
  
  public const DS_STATE_DS_RECORDS_UNPUBLISHED = 'DS_RECORDS_UNPUBLISHED';
  
  public const DS_STATE_DS_RECORDS_PUBLISHED = 'DS_RECORDS_PUBLISHED';
  protected $collection_key = 'nameServers';
  protected $dsRecordsType = DsRecord::class;
  protected $dsRecordsDataType = 'array';
  
  public $dsState;
  
  public $nameServers;

  
  public function setDsRecords($dsRecords)
  {
    $this->dsRecords = $dsRecords;
  }
  
  public function getDsRecords()
  {
    return $this->dsRecords;
  }
  
  public function setDsState($dsState)
  {
    $this->dsState = $dsState;
  }
  
  public function getDsState()
  {
    return $this->dsState;
  }
  
  public function setNameServers($nameServers)
  {
    $this->nameServers = $nameServers;
  }
  
  public function getNameServers()
  {
    return $this->nameServers;
  }
}


class_alias(GoogleDomainsDns::class, 'Google_Service_CloudDomains_GoogleDomainsDns');
