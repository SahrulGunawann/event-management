<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageDetectedBarcode extends \Google\Model
{
  protected $barcodeType = GoogleCloudDocumentaiV1beta2Barcode::class;
  protected $barcodeDataType = '';
  protected $layoutType = GoogleCloudDocumentaiV1beta2DocumentPageLayout::class;
  protected $layoutDataType = '';

  
  public function setBarcode(GoogleCloudDocumentaiV1beta2Barcode $barcode)
  {
    $this->barcode = $barcode;
  }
  
  public function getBarcode()
  {
    return $this->barcode;
  }
  
  public function setLayout(GoogleCloudDocumentaiV1beta2DocumentPageLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageDetectedBarcode::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageDetectedBarcode');
