<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DebugSessionTransaction extends \Google\Collection
{
  protected $collection_key = 'point';
  
  public $completed;
  protected $pointType = GoogleCloudApigeeV1Point::class;
  protected $pointDataType = 'array';

  
  public function setCompleted($completed)
  {
    $this->completed = $completed;
  }
  
  public function getCompleted()
  {
    return $this->completed;
  }
  
  public function setPoint($point)
  {
    $this->point = $point;
  }
  
  public function getPoint()
  {
    return $this->point;
  }
}


class_alias(GoogleCloudApigeeV1DebugSessionTransaction::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DebugSessionTransaction');
