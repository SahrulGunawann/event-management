<?php


namespace Google\Service\SearchConsole;

class InspectUrlIndexResponse extends \Google\Model
{
  protected $inspectionResultType = UrlInspectionResult::class;
  protected $inspectionResultDataType = '';

  
  public function setInspectionResult(UrlInspectionResult $inspectionResult)
  {
    $this->inspectionResult = $inspectionResult;
  }
  
  public function getInspectionResult()
  {
    return $this->inspectionResult;
  }
}


class_alias(InspectUrlIndexResponse::class, 'Google_Service_SearchConsole_InspectUrlIndexResponse');
