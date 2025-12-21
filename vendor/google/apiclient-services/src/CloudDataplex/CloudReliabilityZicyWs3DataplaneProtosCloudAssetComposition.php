<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosCloudAssetComposition extends \Google\Collection
{
  protected $collection_key = 'childAsset';
  protected $childAssetType = CloudReliabilityZicyWs3DataplaneProtosCloudAsset::class;
  protected $childAssetDataType = 'array';

  
  public function setChildAsset($childAsset)
  {
    $this->childAsset = $childAsset;
  }
  
  public function getChildAsset()
  {
    return $this->childAsset;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosCloudAssetComposition::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosCloudAssetComposition');
