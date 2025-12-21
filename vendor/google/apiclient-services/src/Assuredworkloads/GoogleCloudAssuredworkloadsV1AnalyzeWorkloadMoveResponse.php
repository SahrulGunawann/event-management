<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1AnalyzeWorkloadMoveResponse extends \Google\Collection
{
  protected $collection_key = 'assetMoveAnalyses';
  protected $assetMoveAnalysesType = GoogleCloudAssuredworkloadsV1AssetMoveAnalysis::class;
  protected $assetMoveAnalysesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssetMoveAnalyses($assetMoveAnalyses)
  {
    $this->assetMoveAnalyses = $assetMoveAnalyses;
  }
  
  public function getAssetMoveAnalyses()
  {
    return $this->assetMoveAnalyses;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1AnalyzeWorkloadMoveResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1AnalyzeWorkloadMoveResponse');
