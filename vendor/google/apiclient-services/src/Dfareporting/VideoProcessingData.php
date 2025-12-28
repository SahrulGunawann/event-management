<?php


namespace Google\Service\Dfareporting;

class VideoProcessingData extends \Google\Model
{
  
  public const PROCESSING_STATE_UNKNOWN = 'UNKNOWN';
  
  public const PROCESSING_STATE_PROCESSING = 'PROCESSING';
  
  public const PROCESSING_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const PROCESSING_STATE_FAILED = 'FAILED';
  
  public $errorReason;
  
  public $processingState;

  
  public function setErrorReason($errorReason)
  {
    $this->errorReason = $errorReason;
  }
  
  public function getErrorReason()
  {
    return $this->errorReason;
  }
  
  public function setProcessingState($processingState)
  {
    $this->processingState = $processingState;
  }
  
  public function getProcessingState()
  {
    return $this->processingState;
  }
}


class_alias(VideoProcessingData::class, 'Google_Service_Dfareporting_VideoProcessingData');
