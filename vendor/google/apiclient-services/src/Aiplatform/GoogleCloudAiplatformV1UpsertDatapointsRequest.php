<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UpsertDatapointsRequest extends \Google\Collection
{
  protected $collection_key = 'datapoints';
  protected $datapointsType = GoogleCloudAiplatformV1IndexDatapoint::class;
  protected $datapointsDataType = 'array';
  
  public $updateMask;

  
  public function setDatapoints($datapoints)
  {
    $this->datapoints = $datapoints;
  }
  
  public function getDatapoints()
  {
    return $this->datapoints;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudAiplatformV1UpsertDatapointsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UpsertDatapointsRequest');
