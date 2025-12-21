<?php


namespace Google\Service\Dataflow;

class StreamingStageLocation extends \Google\Model
{
  
  public $streamId;

  
  public function setStreamId($streamId)
  {
    $this->streamId = $streamId;
  }
  
  public function getStreamId()
  {
    return $this->streamId;
  }
}


class_alias(StreamingStageLocation::class, 'Google_Service_Dataflow_StreamingStageLocation');
