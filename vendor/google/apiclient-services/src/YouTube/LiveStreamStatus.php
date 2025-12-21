<?php


namespace Google\Service\YouTube;

class LiveStreamStatus extends \Google\Model
{
  public const STREAM_STATUS_created = 'created';
  public const STREAM_STATUS_ready = 'ready';
  public const STREAM_STATUS_active = 'active';
  public const STREAM_STATUS_inactive = 'inactive';
  public const STREAM_STATUS_error = 'error';
  protected $healthStatusType = LiveStreamHealthStatus::class;
  protected $healthStatusDataType = '';
  
  public $streamStatus;

  
  public function setHealthStatus(LiveStreamHealthStatus $healthStatus)
  {
    $this->healthStatus = $healthStatus;
  }
  
  public function getHealthStatus()
  {
    return $this->healthStatus;
  }
  
  public function setStreamStatus($streamStatus)
  {
    $this->streamStatus = $streamStatus;
  }
  
  public function getStreamStatus()
  {
    return $this->streamStatus;
  }
}


class_alias(LiveStreamStatus::class, 'Google_Service_YouTube_LiveStreamStatus');
