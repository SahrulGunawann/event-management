<?php


namespace Google\Service\Container;

class AdditionalPodRangesConfig extends \Google\Collection
{
  protected $collection_key = 'podRangeNames';
  protected $podRangeInfoType = RangeInfo::class;
  protected $podRangeInfoDataType = 'array';
  
  public $podRangeNames;

  
  public function setPodRangeInfo($podRangeInfo)
  {
    $this->podRangeInfo = $podRangeInfo;
  }
  
  public function getPodRangeInfo()
  {
    return $this->podRangeInfo;
  }
  
  public function setPodRangeNames($podRangeNames)
  {
    $this->podRangeNames = $podRangeNames;
  }
  
  public function getPodRangeNames()
  {
    return $this->podRangeNames;
  }
}


class_alias(AdditionalPodRangesConfig::class, 'Google_Service_Container_AdditionalPodRangesConfig');
