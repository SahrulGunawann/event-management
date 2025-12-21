<?php


namespace Google\Service\CloudSearch;

class HangoutVideoEventMetadata extends \Google\Model
{
  
  public $hangoutVideoType;

  
  public function setHangoutVideoType($hangoutVideoType)
  {
    $this->hangoutVideoType = $hangoutVideoType;
  }
  
  public function getHangoutVideoType()
  {
    return $this->hangoutVideoType;
  }
}


class_alias(HangoutVideoEventMetadata::class, 'Google_Service_CloudSearch_HangoutVideoEventMetadata');
