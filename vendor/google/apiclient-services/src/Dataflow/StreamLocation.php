<?php


namespace Google\Service\Dataflow;

class StreamLocation extends \Google\Model
{
  protected $customSourceLocationType = CustomSourceLocation::class;
  protected $customSourceLocationDataType = '';
  protected $pubsubLocationType = PubsubLocation::class;
  protected $pubsubLocationDataType = '';
  protected $sideInputLocationType = StreamingSideInputLocation::class;
  protected $sideInputLocationDataType = '';
  protected $streamingStageLocationType = StreamingStageLocation::class;
  protected $streamingStageLocationDataType = '';

  
  public function setCustomSourceLocation(CustomSourceLocation $customSourceLocation)
  {
    $this->customSourceLocation = $customSourceLocation;
  }
  
  public function getCustomSourceLocation()
  {
    return $this->customSourceLocation;
  }
  
  public function setPubsubLocation(PubsubLocation $pubsubLocation)
  {
    $this->pubsubLocation = $pubsubLocation;
  }
  
  public function getPubsubLocation()
  {
    return $this->pubsubLocation;
  }
  
  public function setSideInputLocation(StreamingSideInputLocation $sideInputLocation)
  {
    $this->sideInputLocation = $sideInputLocation;
  }
  
  public function getSideInputLocation()
  {
    return $this->sideInputLocation;
  }
  
  public function setStreamingStageLocation(StreamingStageLocation $streamingStageLocation)
  {
    $this->streamingStageLocation = $streamingStageLocation;
  }
  
  public function getStreamingStageLocation()
  {
    return $this->streamingStageLocation;
  }
}


class_alias(StreamLocation::class, 'Google_Service_Dataflow_StreamLocation');
