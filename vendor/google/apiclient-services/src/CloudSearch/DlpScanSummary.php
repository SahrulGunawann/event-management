<?php


namespace Google\Service\CloudSearch;

class DlpScanSummary extends \Google\Model
{
  protected $dlpActionType = DlpAction::class;
  protected $dlpActionDataType = '';
  
  public $scanId;
  
  public $scanNotApplicableForContext;
  
  public $scanOutcome;
  
  public $scanTrigger;

  
  public function setDlpAction(DlpAction $dlpAction)
  {
    $this->dlpAction = $dlpAction;
  }
  
  public function getDlpAction()
  {
    return $this->dlpAction;
  }
  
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
  
  public function setScanTrigger($scanTrigger)
  {
    $this->scanTrigger = $scanTrigger;
  }
  
  public function getScanTrigger()
  {
    return $this->scanTrigger;
  }
}


class_alias(DlpScanSummary::class, 'Google_Service_CloudSearch_DlpScanSummary');
