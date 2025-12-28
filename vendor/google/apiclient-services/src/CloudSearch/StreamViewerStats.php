<?php


namespace Google\Service\CloudSearch;

class StreamViewerStats extends \Google\Model
{
  
  public $estimatedViewerCount;

  
  public function setEstimatedViewerCount($estimatedViewerCount)
  {
    $this->estimatedViewerCount = $estimatedViewerCount;
  }
  
  public function getEstimatedViewerCount()
  {
    return $this->estimatedViewerCount;
  }
}


class_alias(StreamViewerStats::class, 'Google_Service_CloudSearch_StreamViewerStats');
