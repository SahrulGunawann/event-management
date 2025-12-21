<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Stats extends \Google\Collection
{
  protected $collection_key = 'hosts';
  protected $environmentsType = GoogleCloudApigeeV1StatsEnvironmentStats::class;
  protected $environmentsDataType = 'array';
  protected $hostsType = GoogleCloudApigeeV1StatsHostStats::class;
  protected $hostsDataType = 'array';
  protected $metaDataType = GoogleCloudApigeeV1Metadata::class;
  protected $metaDataDataType = '';

  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
  }
  
  public function setHosts($hosts)
  {
    $this->hosts = $hosts;
  }
  
  public function getHosts()
  {
    return $this->hosts;
  }
  
  public function setMetaData(GoogleCloudApigeeV1Metadata $metaData)
  {
    $this->metaData = $metaData;
  }
  
  public function getMetaData()
  {
    return $this->metaData;
  }
}


class_alias(GoogleCloudApigeeV1Stats::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Stats');
