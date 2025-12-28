<?php


namespace Google\Service\OnDemandScanning;

class AnalyzePackagesRequestV1 extends \Google\Collection
{
  protected $collection_key = 'packages';
  
  public $includeOsvData;
  protected $packagesType = PackageData::class;
  protected $packagesDataType = 'array';
  
  public $resourceUri;

  
  public function setIncludeOsvData($includeOsvData)
  {
    $this->includeOsvData = $includeOsvData;
  }
  
  public function getIncludeOsvData()
  {
    return $this->includeOsvData;
  }
  
  public function setPackages($packages)
  {
    $this->packages = $packages;
  }
  
  public function getPackages()
  {
    return $this->packages;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
}


class_alias(AnalyzePackagesRequestV1::class, 'Google_Service_OnDemandScanning_AnalyzePackagesRequestV1');
