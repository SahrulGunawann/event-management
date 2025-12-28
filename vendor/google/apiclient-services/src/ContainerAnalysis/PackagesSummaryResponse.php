<?php


namespace Google\Service\ContainerAnalysis;

class PackagesSummaryResponse extends \Google\Collection
{
  protected $collection_key = 'licensesSummary';
  protected $licensesSummaryType = LicensesSummary::class;
  protected $licensesSummaryDataType = 'array';
  
  public $resourceUrl;

  
  public function setLicensesSummary($licensesSummary)
  {
    $this->licensesSummary = $licensesSummary;
  }
  
  public function getLicensesSummary()
  {
    return $this->licensesSummary;
  }
  
  public function setResourceUrl($resourceUrl)
  {
    $this->resourceUrl = $resourceUrl;
  }
  
  public function getResourceUrl()
  {
    return $this->resourceUrl;
  }
}


class_alias(PackagesSummaryResponse::class, 'Google_Service_ContainerAnalysis_PackagesSummaryResponse');
