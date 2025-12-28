<?php


namespace Google\Service\FirebaseDynamicLinks;

class DynamicLinkStats extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $linkEventStatsType = DynamicLinkEventStat::class;
  protected $linkEventStatsDataType = 'array';
  protected $warningsType = DynamicLinkWarning::class;
  protected $warningsDataType = 'array';

  
  public function setLinkEventStats($linkEventStats)
  {
    $this->linkEventStats = $linkEventStats;
  }
  
  public function getLinkEventStats()
  {
    return $this->linkEventStats;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(DynamicLinkStats::class, 'Google_Service_FirebaseDynamicLinks_DynamicLinkStats');
