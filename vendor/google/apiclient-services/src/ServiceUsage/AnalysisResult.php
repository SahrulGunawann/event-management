<?php


namespace Google\Service\ServiceUsage;

class AnalysisResult extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $blockersType = Impact::class;
  protected $blockersDataType = 'array';
  protected $warningsType = Impact::class;
  protected $warningsDataType = 'array';

  
  public function setBlockers($blockers)
  {
    $this->blockers = $blockers;
  }
  
  public function getBlockers()
  {
    return $this->blockers;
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


class_alias(AnalysisResult::class, 'Google_Service_ServiceUsage_AnalysisResult');
