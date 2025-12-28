<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageDetectedBarcode extends \Google\Model
{
  protected $barcodeType = GoogleCloudDocumentaiV1Barcode::class;
  protected $barcodeDataType = '';
  protected $layoutType = GoogleCloudDocumentaiV1DocumentPageLayout::class;
  protected $layoutDataType = '';

  
  public function setBarcode(GoogleCloudDocumentaiV1Barcode $barcode)
  {
    $this->barcode = $barcode;
  }
  
  public function getBarcode()
  {
    return $this->barcode;
  }
  
  public function setLayout(GoogleCloudDocumentaiV1DocumentPageLayout $layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageDetectedBarcode::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageDetectedBarcode');
