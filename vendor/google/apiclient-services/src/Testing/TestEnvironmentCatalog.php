<?php


namespace Google\Service\Testing;

class TestEnvironmentCatalog extends \Google\Model
{
  protected $androidDeviceCatalogType = AndroidDeviceCatalog::class;
  protected $androidDeviceCatalogDataType = '';
  protected $deviceIpBlockCatalogType = DeviceIpBlockCatalog::class;
  protected $deviceIpBlockCatalogDataType = '';
  protected $iosDeviceCatalogType = IosDeviceCatalog::class;
  protected $iosDeviceCatalogDataType = '';
  protected $networkConfigurationCatalogType = NetworkConfigurationCatalog::class;
  protected $networkConfigurationCatalogDataType = '';
  protected $softwareCatalogType = ProvidedSoftwareCatalog::class;
  protected $softwareCatalogDataType = '';

  
  public function setAndroidDeviceCatalog(AndroidDeviceCatalog $androidDeviceCatalog)
  {
    $this->androidDeviceCatalog = $androidDeviceCatalog;
  }
  
  public function getAndroidDeviceCatalog()
  {
    return $this->androidDeviceCatalog;
  }
  
  public function setDeviceIpBlockCatalog(DeviceIpBlockCatalog $deviceIpBlockCatalog)
  {
    $this->deviceIpBlockCatalog = $deviceIpBlockCatalog;
  }
  
  public function getDeviceIpBlockCatalog()
  {
    return $this->deviceIpBlockCatalog;
  }
  
  public function setIosDeviceCatalog(IosDeviceCatalog $iosDeviceCatalog)
  {
    $this->iosDeviceCatalog = $iosDeviceCatalog;
  }
  
  public function getIosDeviceCatalog()
  {
    return $this->iosDeviceCatalog;
  }
  
  public function setNetworkConfigurationCatalog(NetworkConfigurationCatalog $networkConfigurationCatalog)
  {
    $this->networkConfigurationCatalog = $networkConfigurationCatalog;
  }
  
  public function getNetworkConfigurationCatalog()
  {
    return $this->networkConfigurationCatalog;
  }
  
  public function setSoftwareCatalog(ProvidedSoftwareCatalog $softwareCatalog)
  {
    $this->softwareCatalog = $softwareCatalog;
  }
  
  public function getSoftwareCatalog()
  {
    return $this->softwareCatalog;
  }
}


class_alias(TestEnvironmentCatalog::class, 'Google_Service_Testing_TestEnvironmentCatalog');
