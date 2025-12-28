<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2OutputConfig extends \Google\Model
{
  protected $bigqueryDestinationType = GoogleCloudRetailV2OutputConfigBigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  protected $gcsDestinationType = GoogleCloudRetailV2OutputConfigGcsDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setBigqueryDestination(GoogleCloudRetailV2OutputConfigBigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setGcsDestination(GoogleCloudRetailV2OutputConfigGcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(GoogleCloudRetailV2OutputConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2OutputConfig');
