<?php


namespace Google\Service\Slides;

class SheetsChart extends \Google\Model
{
  
  public $chartId;
  
  public $contentUrl;
  protected $sheetsChartPropertiesType = SheetsChartProperties::class;
  protected $sheetsChartPropertiesDataType = '';
  
  public $spreadsheetId;

  
  public function setChartId($chartId)
  {
    $this->chartId = $chartId;
  }
  
  public function getChartId()
  {
    return $this->chartId;
  }
  
  public function setContentUrl($contentUrl)
  {
    $this->contentUrl = $contentUrl;
  }
  
  public function getContentUrl()
  {
    return $this->contentUrl;
  }
  
  public function setSheetsChartProperties(SheetsChartProperties $sheetsChartProperties)
  {
    $this->sheetsChartProperties = $sheetsChartProperties;
  }
  
  public function getSheetsChartProperties()
  {
    return $this->sheetsChartProperties;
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


class_alias(SheetsChart::class, 'Google_Service_Slides_SheetsChart');
