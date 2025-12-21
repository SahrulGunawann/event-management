<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1MoveAnalysisResult extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $blockersType = GoogleCloudAssuredworkloadsV1MoveImpact::class;
  protected $blockersDataType = 'array';
  protected $warningsType = GoogleCloudAssuredworkloadsV1MoveImpact::class;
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


class_alias(GoogleCloudAssuredworkloadsV1MoveAnalysisResult::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1MoveAnalysisResult');
