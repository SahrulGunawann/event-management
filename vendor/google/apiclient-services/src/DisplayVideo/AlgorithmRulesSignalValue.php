<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesSignalValue extends \Google\Model
{
  
  public const ACTIVE_VIEW_SIGNAL_ACTIVE_VIEW_SIGNAL_UNSPECIFIED = 'ACTIVE_VIEW_SIGNAL_UNSPECIFIED';
  
  public const ACTIVE_VIEW_SIGNAL_ACTIVE_VIEW_VIEWED = 'ACTIVE_VIEW_VIEWED';
  
  public const ACTIVE_VIEW_SIGNAL_AUDIBLE = 'AUDIBLE';
  
  public const ACTIVE_VIEW_SIGNAL_VIDEO_COMPLETED = 'VIDEO_COMPLETED';
  
  public const ACTIVE_VIEW_SIGNAL_TIME_ON_SCREEN = 'TIME_ON_SCREEN';
  
  public const ACTIVE_VIEW_SIGNAL_VIDEO_PLAYER_SIZE = 'VIDEO_PLAYER_SIZE';
  
  public const ACTIVE_VIEW_SIGNAL_COMPLETED_IN_VIEW_AUDIBLE = 'COMPLETED_IN_VIEW_AUDIBLE';
  
  public $activeViewSignal;
  protected $floodlightActivityConversionSignalType = AlgorithmRulesFloodlightActivityConversionSignal::class;
  protected $floodlightActivityConversionSignalDataType = '';
  
  public $number;

  
  public function setActiveViewSignal($activeViewSignal)
  {
    $this->activeViewSignal = $activeViewSignal;
  }
  
  public function getActiveViewSignal()
  {
    return $this->activeViewSignal;
  }
  
  public function setFloodlightActivityConversionSignal(AlgorithmRulesFloodlightActivityConversionSignal $floodlightActivityConversionSignal)
  {
    $this->floodlightActivityConversionSignal = $floodlightActivityConversionSignal;
  }
  
  public function getFloodlightActivityConversionSignal()
  {
    return $this->floodlightActivityConversionSignal;
  }
  public function setNumber($number)
  {
    $this->number = $number;
  }
  public function getNumber()
  {
    return $this->number;
  }
}


class_alias(AlgorithmRulesSignalValue::class, 'Google_Service_DisplayVideo_AlgorithmRulesSignalValue');
