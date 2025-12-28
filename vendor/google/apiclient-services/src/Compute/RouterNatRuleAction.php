<?php


namespace Google\Service\Compute;

class RouterNatRuleAction extends \Google\Collection
{
  protected $collection_key = 'sourceNatDrainRanges';
  
  public $sourceNatActiveIps;
  
  public $sourceNatActiveRanges;
  
  public $sourceNatDrainIps;
  
  public $sourceNatDrainRanges;

  
  public function setSourceNatActiveIps($sourceNatActiveIps)
  {
    $this->sourceNatActiveIps = $sourceNatActiveIps;
  }
  
  public function getSourceNatActiveIps()
  {
    return $this->sourceNatActiveIps;
  }
  
  public function setSourceNatActiveRanges($sourceNatActiveRanges)
  {
    $this->sourceNatActiveRanges = $sourceNatActiveRanges;
  }
  
  public function getSourceNatActiveRanges()
  {
    return $this->sourceNatActiveRanges;
  }
  
  public function setSourceNatDrainIps($sourceNatDrainIps)
  {
    $this->sourceNatDrainIps = $sourceNatDrainIps;
  }
  
  public function getSourceNatDrainIps()
  {
    return $this->sourceNatDrainIps;
  }
  
  public function setSourceNatDrainRanges($sourceNatDrainRanges)
  {
    $this->sourceNatDrainRanges = $sourceNatDrainRanges;
  }
  
  public function getSourceNatDrainRanges()
  {
    return $this->sourceNatDrainRanges;
  }
}


class_alias(RouterNatRuleAction::class, 'Google_Service_Compute_RouterNatRuleAction');
