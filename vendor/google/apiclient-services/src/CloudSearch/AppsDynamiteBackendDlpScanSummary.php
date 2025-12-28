<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteBackendDlpScanSummary extends \Google\Model
{
  
  public $scanId;
  
  public $scanNotApplicableForContext;
  
  public $scanOutcome;

  
  public function setScanId($scanId)
  {
    $this->scanId = $scanId;
  }
  
  public function getScanId()
  {
    return $this->scanId;
  }
  
  public function setScanNotApplicableForContext($scanNotApplicableForContext)
  {
    $this->scanNotApplicableForContext = $scanNotApplicableForContext;
  }
  
  public function getScanNotApplicableForContext()
  {
    return $this->scanNotApplicableForContext;
  }
  
  public function setScanOutcome($scanOutcome)
  {
    $this->scanOutcome = $scanOutcome;
  }
  
  public function getScanOutcome()
  {
    return $this->scanOutcome;
  }
}


class_alias(AppsDynamiteBackendDlpScanSummary::class, 'Google_Service_CloudSearch_AppsDynamiteBackendDlpScanSummary');
