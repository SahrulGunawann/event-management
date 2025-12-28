<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryWorkloadProperties extends \Google\Collection
{
  protected $collection_key = 'softwareComponentVersions';
  protected $productVersionsType = SapDiscoveryWorkloadPropertiesProductVersion::class;
  protected $productVersionsDataType = 'array';
  protected $softwareComponentVersionsType = SapDiscoveryWorkloadPropertiesSoftwareComponentProperties::class;
  protected $softwareComponentVersionsDataType = 'array';

  
  public function setProductVersions($productVersions)
  {
    $this->productVersions = $productVersions;
  }
  
  public function getProductVersions()
  {
    return $this->productVersions;
  }
  
  public function setSoftwareComponentVersions($softwareComponentVersions)
  {
    $this->softwareComponentVersions = $softwareComponentVersions;
  }
  
  public function getSoftwareComponentVersions()
  {
    return $this->softwareComponentVersions;
  }
}


class_alias(SapDiscoveryWorkloadProperties::class, 'Google_Service_WorkloadManager_SapDiscoveryWorkloadProperties');
