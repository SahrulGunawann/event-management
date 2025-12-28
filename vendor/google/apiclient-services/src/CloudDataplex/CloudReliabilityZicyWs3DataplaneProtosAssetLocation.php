<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosAssetLocation extends \Google\Collection
{
  protected $collection_key = 'parentAsset';
  
  public $ccfeRmsPath;
  protected $expectedType = CloudReliabilityZicyWs3DataplaneProtosAssetLocationIsolationExpectations::class;
  protected $expectedDataType = '';
  protected $extraParametersType = CloudReliabilityZicyWs3DataplaneProtosExtraParameter::class;
  protected $extraParametersDataType = 'array';
  protected $locationDataType = CloudReliabilityZicyWs3DataplaneProtosLocationData::class;
  protected $locationDataDataType = 'array';
  protected $parentAssetType = CloudReliabilityZicyWs3DataplaneProtosCloudAsset::class;
  protected $parentAssetDataType = 'array';

  
  public function setCcfeRmsPath($ccfeRmsPath)
  {
    $this->ccfeRmsPath = $ccfeRmsPath;
  }
  
  public function getCcfeRmsPath()
  {
    return $this->ccfeRmsPath;
  }
  
  public function setExpected(CloudReliabilityZicyWs3DataplaneProtosAssetLocationIsolationExpectations $expected)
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


class_alias(CloudReliabilityZicyWs3DataplaneProtosAssetLocation::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosAssetLocation');
