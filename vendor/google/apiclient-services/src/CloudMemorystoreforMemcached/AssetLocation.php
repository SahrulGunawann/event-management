<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class AssetLocation extends \Google\Collection
{
  protected $collection_key = 'parentAsset';
  
  public $ccfeRmsPath;
  protected $expectedType = IsolationExpectations::class;
  protected $expectedDataType = '';
  protected $extraParametersType = ExtraParameter::class;
  protected $extraParametersDataType = 'array';
  protected $locationDataType = LocationData::class;
  protected $locationDataDataType = 'array';
  protected $parentAssetType = CloudAsset::class;
  protected $parentAssetDataType = 'array';

  
  public function setCcfeRmsPath($ccfeRmsPath)
  {
    $this->ccfeRmsPath = $ccfeRmsPath;
  }
  
  public function getCcfeRmsPath()
  {
    return $this->ccfeRmsPath;
  }
  
  public function setExpected(IsolationExpectations $expected)
  {
    $this->expected = $expected;
  }
  
  public function getExpected()
  {
    return $this->expected;
  }
  
  public function setExtraParameters($extraParameters)
  {
    $this->extraParameters = $extraParameters;
  }
  
  public function getExtraParameters()
  {
    return $this->extraParameters;
  }
  
  public function setLocationData($locationData)
  {
    $this->locationData = $locationData;
  }
  
  public function getLocationData()
  {
    return $this->locationData;
  }
  
  public function setParentAsset($parentAsset)
  {
    $this->parentAsset = $parentAsset;
  }
  
  public function getParentAsset()
  {
    return $this->parentAsset;
  }
}


class_alias(AssetLocation::class, 'Google_Service_CloudMemorystoreforMemcached_AssetLocation');
