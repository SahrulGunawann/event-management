<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutTableRow extends \Google\Collection
{
  protected $collection_key = 'cells';
  protected $cellsType = GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutTableCell::class;
  protected $cellsDataType = 'array';

  
  public function setCells($cells)
  {
    $this->cells = $cells;
  }
  
  public function getCells()
  {
    return $this->cells;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutTableRow::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutTableRow');
