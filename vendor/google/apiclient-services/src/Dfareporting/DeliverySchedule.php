<?php


namespace Google\Service\Dfareporting;

class DeliverySchedule extends \Google\Model
{
  public const PRIORITY_AD_PRIORITY_01 = 'AD_PRIORITY_01';
  public const PRIORITY_AD_PRIORITY_02 = 'AD_PRIORITY_02';
  public const PRIORITY_AD_PRIORITY_03 = 'AD_PRIORITY_03';
  public const PRIORITY_AD_PRIORITY_04 = 'AD_PRIORITY_04';
  public const PRIORITY_AD_PRIORITY_05 = 'AD_PRIORITY_05';
  public const PRIORITY_AD_PRIORITY_06 = 'AD_PRIORITY_06';
  public const PRIORITY_AD_PRIORITY_07 = 'AD_PRIORITY_07';
  public const PRIORITY_AD_PRIORITY_08 = 'AD_PRIORITY_08';
  public const PRIORITY_AD_PRIORITY_09 = 'AD_PRIORITY_09';
  public const PRIORITY_AD_PRIORITY_10 = 'AD_PRIORITY_10';
  public const PRIORITY_AD_PRIORITY_11 = 'AD_PRIORITY_11';
  public const PRIORITY_AD_PRIORITY_12 = 'AD_PRIORITY_12';
  public const PRIORITY_AD_PRIORITY_13 = 'AD_PRIORITY_13';
  public const PRIORITY_AD_PRIORITY_14 = 'AD_PRIORITY_14';
  public const PRIORITY_AD_PRIORITY_15 = 'AD_PRIORITY_15';
  public const PRIORITY_AD_PRIORITY_16 = 'AD_PRIORITY_16';
  protected $frequencyCapType = FrequencyCap::class;
  protected $frequencyCapDataType = '';
  
  public $hardCutoff;
  
  public $impressionRatio;
  
  public $priority;

  
  public function setFrequencyCap(FrequencyCap $frequencyCap)
  {
    $this->frequencyCap = $frequencyCap;
  }
  
  public function getFrequencyCap()
  {
    return $this->frequencyCap;
  }
  
  public function setHardCutoff($hardCutoff)
  {
    $this->hardCutoff = $hardCutoff;
  }
  
  public function getHardCutoff()
  {
    return $this->hardCutoff;
  }
  
  public function setImpressionRatio($impressionRatio)
  {
    $this->impressionRatio = $impressionRatio;
  }
  
  public function getImpressionRatio()
  {
    return $this->impressionRatio;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
}


class_alias(DeliverySchedule::class, 'Google_Service_Dfareporting_DeliverySchedule');
