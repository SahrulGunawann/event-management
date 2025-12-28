<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Range extends \Google\Model
{
  protected $endType = GoogleCloudApihubV1Point::class;
  protected $endDataType = '';
  protected $startType = GoogleCloudApihubV1Point::class;
  protected $startDataType = '';

  
  public function setEnd(GoogleCloudApihubV1Point $end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setStart(GoogleCloudApihubV1Point $start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(GoogleCloudApihubV1Range::class, 'Google_Service_APIhub_GoogleCloudApihubV1Range');
