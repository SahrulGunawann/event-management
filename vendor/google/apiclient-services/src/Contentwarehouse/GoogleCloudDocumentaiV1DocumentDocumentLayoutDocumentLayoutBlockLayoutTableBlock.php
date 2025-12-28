<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableBlock extends \Google\Collection
{
  protected $collection_key = 'headerRows';
  protected $bodyRowsType = GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableRow::class;
  protected $bodyRowsDataType = 'array';
  
  public $caption;
  protected $headerRowsType = GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableRow::class;
  protected $headerRowsDataType = 'array';

  
  public function setBodyRows($bodyRows)
  {
    $this->bodyRows = $bodyRows;
  }
  
  public function getBodyRows()
  {
    return $this->bodyRows;
  }
  
  public function setCaption($caption)
  {
    $this->caption = $caption;
  }
  
  public function getCaption()
  {
    return $this->caption;
  }
  
  public function setHeaderRows($headerRows)
  {
    $this->headerRows = $headerRows;
  }
  
  public function getHeaderRows()
  {
    return $this->headerRows;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableBlock::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableBlock');
