<?php


namespace Google\Service\SearchConsole;

class UrlInspectionResult extends \Google\Model
{
  protected $ampResultType = AmpInspectionResult::class;
  protected $ampResultDataType = '';
  protected $indexStatusResultType = IndexStatusInspectionResult::class;
  protected $indexStatusResultDataType = '';
  
  public $inspectionResultLink;
  protected $mobileUsabilityResultType = MobileUsabilityInspectionResult::class;
  protected $mobileUsabilityResultDataType = '';
  protected $richResultsResultType = RichResultsInspectionResult::class;
  protected $richResultsResultDataType = '';

  
  public function setAmpResult(AmpInspectionResult $ampResult)
  {
    $this->ampResult = $ampResult;
  }
  
  public function getAmpResult()
  {
    return $this->ampResult;
  }
  
  public function setIndexStatusResult(IndexStatusInspectionResult $indexStatusResult)
  {
    $this->indexStatusResult = $indexStatusResult;
  }
  
  public function getIndexStatusResult()
  {
    return $this->indexStatusResult;
  }
  
  public function setInspectionResultLink($inspectionResultLink)
  {
    $this->inspectionResultLink = $inspectionResultLink;
  }
  
  public function getInspectionResultLink()
  {
    return $this->inspectionResultLink;
  }
  
  public function setMobileUsabilityResult(MobileUsabilityInspectionResult $mobileUsabilityResult)
  {
    $this->mobileUsabilityResult = $mobileUsabilityResult;
  }
  
  public function getMobileUsabilityResult()
  {
    return $this->mobileUsabilityResult;
  }
  
  public function setRichResultsResult(RichResultsInspectionResult $richResultsResult)
  {
    $this->richResultsResult = $richResultsResult;
  }
  
  public function getRichResultsResult()
  {
    return $this->richResultsResult;
  }
}


class_alias(UrlInspectionResult::class, 'Google_Service_SearchConsole_UrlInspectionResult');
