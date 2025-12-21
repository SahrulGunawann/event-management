<?php


namespace Google\Service\CloudSearch;

class YouTubeBroadcastStats extends \Google\Model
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


class_alias(YouTubeBroadcastStats::class, 'Google_Service_CloudSearch_YouTubeBroadcastStats');
