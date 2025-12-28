<?php


namespace Google\Service\Dataflow;

class StreamingScalingReportResponse extends \Google\Model
{
  
  public $maximumThreadCount;

  
  public function setMaximumThreadCount($maximumThreadCount)
  {
    $this->maximumThreadCount = $maximumThreadCount;
  }
  
  public function getMaximumThreadCount()
  {
    return $this->maximumThreadCount;
  }
}


class_alias(StreamingScalingReportResponse::class, 'Google_Service_Dataflow_StreamingScalingReportResponse');
