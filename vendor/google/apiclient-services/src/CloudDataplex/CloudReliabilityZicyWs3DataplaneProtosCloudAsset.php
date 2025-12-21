<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosCloudAsset extends \Google\Model
{
  
  public $assetName;
  
  public $assetType;

  
  public function setAssetName($assetName)
  {
    $this->assetName = $assetName;
  }
  
  public function getAssetName()
  {
    return $this->assetName;
  }
  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosCloudAsset::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosCloudAsset');
