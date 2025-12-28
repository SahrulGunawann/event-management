<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Session extends \Google\Model
{
  
  public $id;
  
  public $timestampMs;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setTimestampMs($timestampMs)
  {
    $this->timestampMs = $timestampMs;
  }
  
  public function getTimestampMs()
  {
    return $this->timestampMs;
  }
}


class_alias(GoogleCloudApigeeV1Session::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Session');
