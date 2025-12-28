<?php


namespace Google\Service\Compute;

class InterconnectApplicationAwareInterconnectBandwidthPercentagePolicy extends \Google\Collection
{
  protected $collection_key = 'bandwidthPercentages';
  protected $bandwidthPercentagesType = InterconnectApplicationAwareInterconnectBandwidthPercentage::class;
  protected $bandwidthPercentagesDataType = 'array';

  
  public function setBandwidthPercentages($bandwidthPercentages)
  {
    $this->bandwidthPercentages = $bandwidthPercentages;
  }
  
  public function getBandwidthPercentages()
  {
    return $this->bandwidthPercentages;
  }
}


class_alias(InterconnectApplicationAwareInterconnectBandwidthPercentagePolicy::class, 'Google_Service_Compute_InterconnectApplicationAwareInterconnectBandwidthPercentagePolicy');
