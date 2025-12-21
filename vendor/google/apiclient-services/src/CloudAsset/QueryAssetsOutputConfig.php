<?php


namespace Google\Service\CloudAsset;

class QueryAssetsOutputConfig extends \Google\Model
{
  protected $bigqueryDestinationType = GoogleCloudAssetV1QueryAssetsOutputConfigBigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';

  
  public function setBigqueryDestination(GoogleCloudAssetV1QueryAssetsOutputConfigBigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
}


class_alias(QueryAssetsOutputConfig::class, 'Google_Service_CloudAsset_QueryAssetsOutputConfig');
