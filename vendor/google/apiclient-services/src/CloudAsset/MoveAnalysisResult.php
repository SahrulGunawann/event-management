<?php


namespace Google\Service\CloudAsset;

class MoveAnalysisResult extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $blockersType = MoveImpact::class;
  protected $blockersDataType = 'array';
  protected $warningsType = MoveImpact::class;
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


class_alias(MoveAnalysisResult::class, 'Google_Service_CloudAsset_MoveAnalysisResult');
