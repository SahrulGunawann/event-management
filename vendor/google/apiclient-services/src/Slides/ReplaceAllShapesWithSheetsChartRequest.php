<?php


namespace Google\Service\Slides;

class ReplaceAllShapesWithSheetsChartRequest extends \Google\Collection
{
  
  public const LINKING_MODE_NOT_LINKED_IMAGE = 'NOT_LINKED_IMAGE';
  
  public const LINKING_MODE_LINKED = 'LINKED';
  protected $collection_key = 'pageObjectIds';
  
  public $chartId;
  protected $containsTextType = SubstringMatchCriteria::class;
  protected $containsTextDataType = '';
  
  public $linkingMode;
  
  public $pageObjectIds;
  
  public $spreadsheetId;

  
  public function setChartId($chartId)
  {
    $this->chartId = $chartId;
  }
  
  public function getChartId()
  {
    return $this->chartId;
  }
  
  public function setContainsText(SubstringMatchCriteria $containsText)
  {
    $this->containsText = $containsText;
  }
  
  public function getContainsText()
  {
    return $this->containsText;
  }
  
  public function setLinkingMode($linkingMode)
  {
    $this->linkingMode = $linkingMode;
  }
  
  public function getLinkingMode()
  {
    return $this->linkingMode;
  }
  
  public function setPageObjectIds($pageObjectIds)
  {
    $this->pageObjectIds = $pageObjectIds;
  }
  
  public function getPageObjectIds()
  {
    return $this->pageObjectIds;
  }
  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
}


class_alias(ReplaceAllShapesWithSheetsChartRequest::class, 'Google_Service_Slides_ReplaceAllShapesWithSheetsChartRequest');
