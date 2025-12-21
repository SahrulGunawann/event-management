<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentPageDetectedBarcode extends \Google\Model
{
  protected $barcodeType = GoogleCloudDocumentaiV1beta1Barcode::class;
  protected $barcodeDataType = '';
  protected $layoutType = GoogleCloudDocumentaiV1beta1DocumentPageLayout::class;
  protected $layoutDataType = '';

  
  public function setBarcode(GoogleCloudDocumentaiV1beta1Barcode $barcode)
  {
    $this->barcode = $barcode;
  }
  
  public function getBarcode()
  {
    return $this->barcode;
  }
  
  public function setLayout(GoogleCloudDocumentaiV1beta1DocumentPageLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentPageDetectedBarcode::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentPageDetectedBarcode');
