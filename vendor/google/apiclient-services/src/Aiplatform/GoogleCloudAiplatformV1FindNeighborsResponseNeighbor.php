<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FindNeighborsResponseNeighbor extends \Google\Model
{
  protected $datapointType = GoogleCloudAiplatformV1IndexDatapoint::class;
  protected $datapointDataType = '';
  
  public $distance;
  
  public $sparseDistance;

  
  public function setDatapoint(GoogleCloudAiplatformV1IndexDatapoint $datapoint)
  {
    $this->datapoint = $datapoint;
  }
  
  public function getDatapoint()
  {
    return $this->datapoint;
  }
  public function setDistance($distance)
  {
    $this->distance = $distance;
  }
  public function getDistance()
  {
    return $this->distance;
  }
  public function setSparseDistance($sparseDistance)
  {
    $this->sparseDistance = $sparseDistance;
  }
  public function getSparseDistance()
  {
    return $this->sparseDistance;
  }
}


class_alias(GoogleCloudAiplatformV1FindNeighborsResponseNeighbor::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FindNeighborsResponseNeighbor');
