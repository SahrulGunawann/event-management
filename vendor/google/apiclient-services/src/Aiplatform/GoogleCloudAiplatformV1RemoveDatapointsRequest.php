<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RemoveDatapointsRequest extends \Google\Collection
{
  protected $collection_key = 'datapointIds';
  
  public $datapointIds;

  
  public function setDatapointIds($datapointIds)
  {
    $this->datapointIds = $datapointIds;
  }
  
  public function getDatapointIds()
  {
    return $this->datapointIds;
  }
}


class_alias(GoogleCloudAiplatformV1RemoveDatapointsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RemoveDatapointsRequest');
