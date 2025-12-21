<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaBigtableOptions extends \Google\Model
{
  protected $familiesType = GoogleCloudDiscoveryengineV1betaBigtableOptionsBigtableColumnFamily::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaBigtableOptions::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaBigtableOptions');
