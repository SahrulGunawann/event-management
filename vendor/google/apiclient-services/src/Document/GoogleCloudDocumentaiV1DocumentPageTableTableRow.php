<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentPageTableTableRow extends \Google\Collection
{
  protected $collection_key = 'cells';
  protected $cellsType = GoogleCloudDocumentaiV1DocumentPageTableTableCell::class;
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


class_alias(GoogleCloudDocumentaiV1DocumentPageTableTableRow::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentPageTableTableRow');
