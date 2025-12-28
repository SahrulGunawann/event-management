<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV2betaAnalysisResult extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $blockersType = GoogleApiServiceusageV2betaImpact::class;
  protected $blockersDataType = 'array';
  protected $warningsType = GoogleApiServiceusageV2betaImpact::class;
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


class_alias(GoogleApiServiceusageV2betaAnalysisResult::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV2betaAnalysisResult');
