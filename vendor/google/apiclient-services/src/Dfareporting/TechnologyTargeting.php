<?php


namespace Google\Service\Dfareporting;

class TechnologyTargeting extends \Google\Collection
{
  protected $collection_key = 'platformTypes';
  protected $browsersType = Browser::class;
  protected $browsersDataType = 'array';
  protected $connectionTypesType = ConnectionType::class;
  protected $connectionTypesDataType = 'array';
  protected $mobileCarriersType = MobileCarrier::class;
  protected $mobileCarriersDataType = 'array';
  protected $operatingSystemVersionsType = OperatingSystemVersion::class;
  protected $operatingSystemVersionsDataType = 'array';
  protected $operatingSystemsType = OperatingSystem::class;
  protected $operatingSystemsDataType = 'array';
  protected $platformTypesType = PlatformType::class;
  protected $platformTypesDataType = 'array';

  
  public function setBrowsers($browsers)
  {
    $this->browsers = $browsers;
  }
  
  public function getBrowsers()
  {
    return $this->browsers;
  }
  
  public function setConnectionTypes($connectionTypes)
  {
    $this->connectionTypes = $connectionTypes;
  }
  
  public function getConnectionTypes()
  {
    return $this->connectionTypes;
  }
  
  public function setMobileCarriers($mobileCarriers)
  {
    $this->mobileCarriers = $mobileCarriers;
  }
  
  public function getMobileCarriers()
  {
    return $this->mobileCarriers;
  }
  
  public function setOperatingSystemVersions($operatingSystemVersions)
  {
    $this->operatingSystemVersions = $operatingSystemVersions;
  }
  
  public function getOperatingSystemVersions()
  {
    return $this->operatingSystemVersions;
  }
  
  public function setOperatingSystems($operatingSystems)
  {
    $this->operatingSystems = $operatingSystems;
  }
  
  public function getOperatingSystems()
  {
    return $this->operatingSystems;
  }
  
  public function setPlatformTypes($platformTypes)
  {
    $this->platformTypes = $platformTypes;
  }
  
  public function getPlatformTypes()
  {
    return $this->platformTypes;
  }
}


class_alias(TechnologyTargeting::class, 'Google_Service_Dfareporting_TechnologyTargeting');
