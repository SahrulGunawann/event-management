<?php


namespace Google\Service\CloudDomains;

class CustomDns extends \Google\Collection
{
  protected $collection_key = 'nameServers';
  protected $dsRecordsType = DsRecord::class;
  protected $dsRecordsDataType = 'array';
  
  public $nameServers;

  
  public function setDsRecords($dsRecords)
  {
    $this->dsRecords = $dsRecords;
  }
  
  public function getDsRecords()
  {
    return $this->dsRecords;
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


class_alias(CustomDns::class, 'Google_Service_CloudDomains_CustomDns');
