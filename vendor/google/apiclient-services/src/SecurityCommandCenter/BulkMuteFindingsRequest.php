<?php


namespace Google\Service\SecurityCommandCenter;

class BulkMuteFindingsRequest extends \Google\Model
{
  
  public const MUTE_STATE_MUTE_STATE_UNSPECIFIED = 'MUTE_STATE_UNSPECIFIED';
  
  public const MUTE_STATE_MUTED = 'MUTED';
  
  public const MUTE_STATE_UNDEFINED = 'UNDEFINED';
  
  public $filter;
  
  public $muteAnnotation;
  
  public $muteState;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMuteAnnotation($muteAnnotation)
  {
    $this->muteAnnotation = $muteAnnotation;
  }
  
  public function getMuteAnnotation()
  {
    return $this->muteAnnotation;
  }
  
  public function setMuteState($muteState)
  {
    $this->muteState = $muteState;
  }
  
  public function getMuteState()
  {
    return $this->muteState;
  }
}


class_alias(BulkMuteFindingsRequest::class, 'Google_Service_SecurityCommandCenter_BulkMuteFindingsRequest');
