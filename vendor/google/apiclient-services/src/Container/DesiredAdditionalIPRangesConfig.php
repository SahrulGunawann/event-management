<?php


namespace Google\Service\Container;

class DesiredAdditionalIPRangesConfig extends \Google\Collection
{
  protected $collection_key = 'additionalIpRangesConfigs';
  protected $additionalIpRangesConfigsType = AdditionalIPRangesConfig::class;
  protected $additionalIpRangesConfigsDataType = 'array';

  
  public function setAdditionalIpRangesConfigs($additionalIpRangesConfigs)
  {
    $this->additionalIpRangesConfigs = $additionalIpRangesConfigs;
  }
  
  public function getAdditionalIpRangesConfigs()
  {
    return $this->additionalIpRangesConfigs;
  }
}


class_alias(DesiredAdditionalIPRangesConfig::class, 'Google_Service_Container_DesiredAdditionalIPRangesConfig');
