<?php


namespace Google\Service\Genomics;

class CheckInResponse extends \Google\Model
{
  
  public $deadline;
  
  public $features;
  
  public $metadata;

  
  public function setDeadline($deadline)
  {
    $this->deadline = $deadline;
  }
  
  public function getDeadline()
  {
    return $this->deadline;
  }
  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(CheckInResponse::class, 'Google_Service_Genomics_CheckInResponse');
