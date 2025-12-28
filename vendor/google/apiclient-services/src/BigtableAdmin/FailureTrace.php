<?php


namespace Google\Service\BigtableAdmin;

class FailureTrace extends \Google\Collection
{
  protected $collection_key = 'frames';
  protected $framesType = Frame::class;
  protected $framesDataType = 'array';

  
  public function setFrames($frames)
  {
    $this->frames = $frames;
  }
  
  public function getFrames()
  {
    return $this->frames;
  }
}


class_alias(FailureTrace::class, 'Google_Service_BigtableAdmin_FailureTrace');
