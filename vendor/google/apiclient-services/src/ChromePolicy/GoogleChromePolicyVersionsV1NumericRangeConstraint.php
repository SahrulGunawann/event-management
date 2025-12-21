<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1NumericRangeConstraint extends \Google\Model
{
  
  public $maximum;
  
  public $minimum;

  
  public function setMaximum($maximum)
  {
    $this->maximum = $maximum;
  }
  
  public function getMaximum()
  {
    return $this->maximum;
  }
  
  public function setMinimum($minimum)
  {
    $this->minimum = $minimum;
  }
  
  public function getMinimum()
  {
    return $this->minimum;
  }
}


class_alias(GoogleChromePolicyVersionsV1NumericRangeConstraint::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1NumericRangeConstraint');
