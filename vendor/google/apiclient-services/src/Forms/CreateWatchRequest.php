<?php


namespace Google\Service\Forms;

class CreateWatchRequest extends \Google\Model
{
  protected $watchType = Watch::class;
  protected $watchDataType = '';
  
  public $watchId;

  
  public function setWatch(Watch $watch)
  {
    $this->watch = $watch;
  }
  
  public function getWatch()
  {
    return $this->watch;
  }
  
  public function setWatchId($watchId)
  {
    $this->watchId = $watchId;
  }
  
  public function getWatchId()
  {
    return $this->watchId;
  }
}


class_alias(CreateWatchRequest::class, 'Google_Service_Forms_CreateWatchRequest');
