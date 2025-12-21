<?php


namespace Google\Service\AndroidPublisher;

class TrackConfig extends \Google\Model
{
  
  public const FORM_FACTOR_FORM_FACTOR_UNSPECIFIED = 'FORM_FACTOR_UNSPECIFIED';
  
  public const FORM_FACTOR_DEFAULT = 'DEFAULT';
  
  public const FORM_FACTOR_WEAR = 'WEAR';
  
  public const FORM_FACTOR_AUTOMOTIVE = 'AUTOMOTIVE';
  
  public const TYPE_TRACK_TYPE_UNSPECIFIED = 'TRACK_TYPE_UNSPECIFIED';
  
  public const TYPE_CLOSED_TESTING = 'CLOSED_TESTING';
  
  public $formFactor;
  
  public $track;
  
  public $type;

  
  public function setFormFactor($formFactor)
  {
    $this->formFactor = $formFactor;
  }
  
  public function getFormFactor()
  {
    return $this->formFactor;
  }
  
  public function setTrack($track)
  {
    $this->track = $track;
  }
  
  public function getTrack()
  {
    return $this->track;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(TrackConfig::class, 'Google_Service_AndroidPublisher_TrackConfig');
