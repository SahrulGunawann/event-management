<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1AssetMoveAnalysis extends \Google\Collection
{
  protected $collection_key = 'analysisGroups';
  protected $analysisGroupsType = GoogleCloudAssuredworkloadsV1MoveAnalysisGroup::class;
  protected $analysisGroupsDataType = 'array';
  
  public $asset;
  
  public $assetType;

  
  public function setAnalysisGroups($analysisGroups)
  {
    $this->analysisGroups = $analysisGroups;
  }
  
  public function getAnalysisGroups()
  {
    return $this->analysisGroups;
  }
  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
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


class_alias(GoogleCloudAssuredworkloadsV1AssetMoveAnalysis::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1AssetMoveAnalysis');
