<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTimestampStatsGranularStats extends \Google\Model
{
  
  public $buckets;

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
}


class_alias(XPSTimestampStatsGranularStats::class, 'Google_Service_CloudNaturalLanguage_XPSTimestampStatsGranularStats');
