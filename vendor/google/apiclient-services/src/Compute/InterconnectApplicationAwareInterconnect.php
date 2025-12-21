<?php


namespace Google\Service\Compute;

class InterconnectApplicationAwareInterconnect extends \Google\Collection
{
  protected $collection_key = 'shapeAveragePercentages';
  protected $bandwidthPercentagePolicyType = InterconnectApplicationAwareInterconnectBandwidthPercentagePolicy::class;
  protected $bandwidthPercentagePolicyDataType = '';
  
  public $profileDescription;
  protected $shapeAveragePercentagesType = InterconnectApplicationAwareInterconnectBandwidthPercentage::class;
  protected $shapeAveragePercentagesDataType = 'array';
  protected $strictPriorityPolicyType = InterconnectApplicationAwareInterconnectStrictPriorityPolicy::class;
  protected $strictPriorityPolicyDataType = '';

  
  public function setBandwidthPercentagePolicy(InterconnectApplicationAwareInterconnectBandwidthPercentagePolicy $bandwidthPercentagePolicy)
  {
    $this->bandwidthPercentagePolicy = $bandwidthPercentagePolicy;
  }
  
  public function getBandwidthPercentagePolicy()
  {
    return $this->bandwidthPercentagePolicy;
  }
  
  public function setProfileDescription($profileDescription)
  {
    $this->profileDescription = $profileDescription;
  }
  
  public function getProfileDescription()
  {
    return $this->profileDescription;
  }
  
  public function setShapeAveragePercentages($shapeAveragePercentages)
  {
    $this->shapeAveragePercentages = $shapeAveragePercentages;
  }
  
  public function getShapeAveragePercentages()
  {
    return $this->shapeAveragePercentages;
  }
  
  public function setStrictPriorityPolicy(InterconnectApplicationAwareInterconnectStrictPriorityPolicy $strictPriorityPolicy)
  {
    $this->strictPriorityPolicy = $strictPriorityPolicy;
  }
  
  public function getStrictPriorityPolicy()
  {
    return $this->strictPriorityPolicy;
  }
}


class_alias(InterconnectApplicationAwareInterconnect::class, 'Google_Service_Compute_InterconnectApplicationAwareInterconnect');
