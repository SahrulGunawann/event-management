<?php


namespace Google\Service\YouTube;

class LiveStreamContentDetails extends \Google\Model
{
  
  public $closedCaptionsIngestionUrl;
  
  public $isReusable;

  
  public function setClosedCaptionsIngestionUrl($closedCaptionsIngestionUrl)
  {
    $this->closedCaptionsIngestionUrl = $closedCaptionsIngestionUrl;
  }
  
  public function getClosedCaptionsIngestionUrl()
  {
    return $this->closedCaptionsIngestionUrl;
  }
  
  public function setIsReusable($isReusable)
  {
    $this->isReusable = $isReusable;
  }
  
  public function getIsReusable()
  {
    return $this->isReusable;
  }
}


class_alias(LiveStreamContentDetails::class, 'Google_Service_YouTube_LiveStreamContentDetails');
