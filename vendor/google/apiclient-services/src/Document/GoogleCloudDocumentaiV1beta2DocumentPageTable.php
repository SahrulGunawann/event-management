<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageTable extends \Google\Collection
{
  protected $collection_key = 'headerRows';
  protected $bodyRowsType = GoogleCloudDocumentaiV1beta2DocumentPageTableTableRow::class;
  protected $bodyRowsDataType = 'array';
  protected $detectedLanguagesType = GoogleCloudDocumentaiV1beta2DocumentPageDetectedLanguage::class;
  protected $detectedLanguagesDataType = 'array';
  protected $headerRowsType = GoogleCloudDocumentaiV1beta2DocumentPageTableTableRow::class;
  protected $headerRowsDataType = 'array';
  protected $layoutType = GoogleCloudDocumentaiV1beta2DocumentPageLayout::class;
  protected $layoutDataType = '';
  protected $provenanceType = GoogleCloudDocumentaiV1beta2DocumentProvenance::class;
  protected $provenanceDataType = '';

  
  public function setBodyRows($bodyRows)
  {
    $this->bodyRows = $bodyRows;
  }
  
  public function getBodyRows()
  {
    return $this->bodyRows;
  }
  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
  
  public function setHeaderRows($headerRows)
  {
    $this->headerRows = $headerRows;
  }
  
  public function getHeaderRows()
  {
    return $this->headerRows;
  }
  
  public function setLayout(GoogleCloudDocumentaiV1beta2DocumentPageLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
  
  public function setProvenance(GoogleCloudDocumentaiV1beta2DocumentProvenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageTable::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageTable');
