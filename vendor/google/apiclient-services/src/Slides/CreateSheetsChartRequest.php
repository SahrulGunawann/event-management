<?php


namespace Google\Service\Slides;

class CreateSheetsChartRequest extends \Google\Model
{
  
  public const LINKING_MODE_NOT_LINKED_IMAGE = 'NOT_LINKED_IMAGE';
  
  public const LINKING_MODE_LINKED = 'LINKED';
  
  public $chartId;
  protected $elementPropertiesType = PageElementProperties::class;
  protected $elementPropertiesDataType = '';
  
  public $linkingMode;
  
  public $objectId;
  
  public $spreadsheetId;

  
  public function setChartId($chartId)
  {
    $this->chartId = $chartId;
  }
  
  public function getChartId()
  {
    return $this->chartId;
  }
  
  public function setElementProperties(PageElementProperties $elementProperties)
  {
    $this->elementProperties = $elementProperties;
  }
  
  public function getElementProperties()
  {
    return $this->elementProperties;
  }
  
  public function setLinkingMode($linkingMode)
  {
    $this->linkingMode = $linkingMode;
  }
  
  public function getLinkingMode()
  {
    return $this->linkingMode;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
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


class_alias(CreateSheetsChartRequest::class, 'Google_Service_Slides_CreateSheetsChartRequest');
