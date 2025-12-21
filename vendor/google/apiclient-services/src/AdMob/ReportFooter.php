<?php


namespace Google\Service\AdMob;

class ReportFooter extends \Google\Collection
{
  protected $collection_key = 'warnings';
  
  public $matchingRowCount;
  protected $warningsType = ReportWarning::class;
  protected $warningsDataType = 'array';

  
  public function setMatchingRowCount($matchingRowCount)
  {
    $this->matchingRowCount = $matchingRowCount;
  }
  
  public function getMatchingRowCount()
  {
    return $this->matchingRowCount;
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


class_alias(ReportFooter::class, 'Google_Service_AdMob_ReportFooter');
