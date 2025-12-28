<?php


namespace Google\Service\CloudAsset;

class IamPolicyAnalysisOutputConfig extends \Google\Model
{
  protected $bigqueryDestinationType = GoogleCloudAssetV1BigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  protected $gcsDestinationType = GoogleCloudAssetV1GcsDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setBigqueryDestination(GoogleCloudAssetV1BigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setGcsDestination(GoogleCloudAssetV1GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(IamPolicyAnalysisOutputConfig::class, 'Google_Service_CloudAsset_IamPolicyAnalysisOutputConfig');
