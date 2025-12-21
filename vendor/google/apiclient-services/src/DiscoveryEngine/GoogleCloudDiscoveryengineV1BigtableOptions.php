<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BigtableOptions extends \Google\Model
{
  protected $familiesType = GoogleCloudDiscoveryengineV1BigtableOptionsBigtableColumnFamily::class;
  protected $familiesDataType = 'map';
  
  public $keyFieldName;

  
  public function setFamilies($families)
  {
    $this->families = $families;
  }
  
  public function getFamilies()
  {
    return $this->families;
  }
  
  public function setKeyFieldName($keyFieldName)
  {
    $this->keyFieldName = $keyFieldName;
  }
  
  public function getKeyFieldName()
  {
    return $this->keyFieldName;
  }
}


class_alias(GoogleCloudDiscoveryengineV1BigtableOptions::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BigtableOptions');
