<?php


namespace Google\Service\Dataflow;

class Straggler extends \Google\Model
{
  protected $batchStragglerType = StragglerInfo::class;
  protected $batchStragglerDataType = '';
  protected $streamingStragglerType = StreamingStragglerInfo::class;
  protected $streamingStragglerDataType = '';

  
  public function setBatchStraggler(StragglerInfo $batchStraggler)
  {
    $this->batchStraggler = $batchStraggler;
  }
  
  public function getBatchStraggler()
  {
    return $this->batchStraggler;
  }
  
  public function setStreamingStraggler(StreamingStragglerInfo $streamingStraggler)
  {
    $this->streamingStraggler = $streamingStraggler;
  }
  
  public function getStreamingStraggler()
  {
    return $this->streamingStraggler;
  }
}


class_alias(Straggler::class, 'Google_Service_Dataflow_Straggler');
