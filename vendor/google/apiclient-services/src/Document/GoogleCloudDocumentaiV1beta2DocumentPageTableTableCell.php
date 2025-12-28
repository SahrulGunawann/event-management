<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageTableTableCell extends \Google\Collection
{
  protected $collection_key = 'detectedLanguages';
  
  public $colSpan;
  protected $detectedLanguagesType = GoogleCloudDocumentaiV1beta2DocumentPageDetectedLanguage::class;
  protected $detectedLanguagesDataType = 'array';
  protected $layoutType = GoogleCloudDocumentaiV1beta2DocumentPageLayout::class;
  protected $layoutDataType = '';
  
  public $rowSpan;

  
  public function setColSpan($colSpan)
  {
    $this->colSpan = $colSpan;
  }
  
  public function getColSpan()
  {
    return $this->colSpan;
  }
  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
  
  public function setLayout(GoogleCloudDocumentaiV1beta2DocumentPageLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
  
  public function setRowSpan($rowSpan)
  {
    $this->rowSpan = $rowSpan;
  }
  
  public function getRowSpan()
  {
    return $this->rowSpan;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageTableTableCell::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageTableTableCell');
