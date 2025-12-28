<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadIndexDatapointsResponse extends \Google\Collection
{
  protected $collection_key = 'datapoints';
  protected $datapointsType = GoogleCloudAiplatformV1IndexDatapoint::class;
  protected $datapointsDataType = 'array';

  
  public function setDatapoints($datapoints)
  {
    $this->datapoints = $datapoints;
  }
  
  public function getDatapoints()
  {
    return $this->datapoints;
  }
}


class_alias(GoogleCloudAiplatformV1ReadIndexDatapointsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadIndexDatapointsResponse');
