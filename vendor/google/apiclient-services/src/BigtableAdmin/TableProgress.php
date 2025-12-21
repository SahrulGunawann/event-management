<?php


namespace Google\Service\BigtableAdmin;

class TableProgress extends \Google\Model
{
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_COPYING = 'COPYING';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $estimatedCopiedBytes;
  
  public $estimatedSizeBytes;
  
  public $state;

  
  public function setEstimatedCopiedBytes($estimatedCopiedBytes)
  {
    $this->estimatedCopiedBytes = $estimatedCopiedBytes;
  }
  
  public function getEstimatedCopiedBytes()
  {
    return $this->estimatedCopiedBytes;
  }
  
  public function setEstimatedSizeBytes($estimatedSizeBytes)
  {
    $this->estimatedSizeBytes = $estimatedSizeBytes;
  }
  
  public function getEstimatedSizeBytes()
  {
    return $this->estimatedSizeBytes;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(TableProgress::class, 'Google_Service_BigtableAdmin_TableProgress');
