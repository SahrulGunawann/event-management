<?php


namespace Google\Service\Testing;

class AppBundle extends \Google\Model
{
  protected $apksType = ApkSplits::class;
  protected $apksDataType = '';
  protected $bundleLocationType = FileReference::class;
  protected $bundleLocationDataType = '';

  
  public function setApks(ApkSplits $apks)
  {
    $this->apks = $apks;
  }
  
  public function getApks()
  {
    return $this->apks;
  }
  
  public function setBundleLocation(FileReference $bundleLocation)
  {
    $this->bundleLocation = $bundleLocation;
  }
  
  public function getBundleLocation()
  {
    return $this->bundleLocation;
  }
}


class_alias(AppBundle::class, 'Google_Service_Testing_AppBundle');
