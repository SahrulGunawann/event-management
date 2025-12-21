<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1DataflowJobDetails extends \Google\Model
{
  
  public $currentWorkers;
  
  public $resourceInfo;
  protected $sdkVersionType = GoogleCloudDatapipelinesV1SdkVersion::class;
  protected $sdkVersionDataType = '';

  
  public function setCurrentWorkers($currentWorkers)
  {
    $this->currentWorkers = $currentWorkers;
  }
  
  public function getCurrentWorkers()
  {
    return $this->currentWorkers;
  }
  public function setResourceInfo($resourceInfo)
  {
    $this->resourceInfo = $resourceInfo;
  }
  public function getResourceInfo()
  {
    return $this->resourceInfo;
  }
  
  public function setSdkVersion(GoogleCloudDatapipelinesV1SdkVersion $sdkVersion)
  {
    $this->sdkVersion = $sdkVersion;
  }
  
  public function getSdkVersion()
  {
    return $this->sdkVersion;
  }
}


class_alias(GoogleCloudDatapipelinesV1DataflowJobDetails::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1DataflowJobDetails');
