<?php


namespace Google\Service\CloudSearch;

class BroadcastStats extends \Google\Model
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


class_alias(BroadcastStats::class, 'Google_Service_CloudSearch_BroadcastStats');
