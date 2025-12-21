<?php


namespace Google\Service\Networkconnectivity;

class SpokeSummary extends \Google\Collection
{
  protected $collection_key = 'spokeTypeCounts';
  protected $spokeStateCountsType = SpokeStateCount::class;
  protected $spokeStateCountsDataType = 'array';
  protected $spokeStateReasonCountsType = SpokeStateReasonCount::class;
  protected $spokeStateReasonCountsDataType = 'array';
  protected $spokeTypeCountsType = SpokeTypeCount::class;
  protected $spokeTypeCountsDataType = 'array';

  
  public function setSpokeStateCounts($spokeStateCounts)
  {
    $this->spokeStateCounts = $spokeStateCounts;
  }
  
  public function getSpokeStateCounts()
  {
    return $this->spokeStateCounts;
  }
  
  public function setSpokeStateReasonCounts($spokeStateReasonCounts)
  {
    $this->spokeStateReasonCounts = $spokeStateReasonCounts;
  }
  
  public function getSpokeStateReasonCounts()
  {
    return $this->spokeStateReasonCounts;
  }
  
  public function setSpokeTypeCounts($spokeTypeCounts)
  {
    $this->spokeTypeCounts = $spokeTypeCounts;
  }
  
  public function getSpokeTypeCounts()
  {
    return $this->spokeTypeCounts;
  }
}


class_alias(SpokeSummary::class, 'Google_Service_Networkconnectivity_SpokeSummary');
