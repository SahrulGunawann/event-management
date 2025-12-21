<?php


namespace Google\Service\Walletobjects;

class RotatingBarcode extends \Google\Model
{
  public const RENDER_ENCODING_RENDER_ENCODING_UNSPECIFIED = 'RENDER_ENCODING_UNSPECIFIED';
  
  public const RENDER_ENCODING_UTF_8 = 'UTF_8';
  public const TYPE_BARCODE_TYPE_UNSPECIFIED = 'BARCODE_TYPE_UNSPECIFIED';
  
  public const TYPE_AZTEC = 'AZTEC';
  
  public const TYPE_aztec = 'aztec';
  
  public const TYPE_CODE_39 = 'CODE_39';
  
  public const TYPE_code39 = 'code39';
  
  public const TYPE_CODE_128 = 'CODE_128';
  
  public const TYPE_code128 = 'code128';
  
  public const TYPE_CODABAR = 'CODABAR';
  
  public const TYPE_codabar = 'codabar';
  
  public const TYPE_DATA_MATRIX = 'DATA_MATRIX';
  
  public const TYPE_dataMatrix = 'dataMatrix';
  
  public const TYPE_EAN_8 = 'EAN_8';
  
  public const TYPE_ean8 = 'ean8';
  
  public const TYPE_EAN_13 = 'EAN_13';
  
  public const TYPE_ean13 = 'ean13';
  
  public const TYPE_EAN13 = 'EAN13';
  
  public const TYPE_ITF_14 = 'ITF_14';
  
  public const TYPE_itf14 = 'itf14';
  
  public const TYPE_PDF_417 = 'PDF_417';
  
  public const TYPE_pdf417 = 'pdf417';
  
  public const TYPE_PDF417 = 'PDF417';
  
  public const TYPE_QR_CODE = 'QR_CODE';
  
  public const TYPE_qrCode = 'qrCode';
  
  public const TYPE_qrcode = 'qrcode';
  
  public const TYPE_UPC_A = 'UPC_A';
  
  public const TYPE_upcA = 'upcA';
  
  public const TYPE_TEXT_ONLY = 'TEXT_ONLY';
  
  public const TYPE_textOnly = 'textOnly';
  
  public $alternateText;
  protected $initialRotatingBarcodeValuesType = RotatingBarcodeValues::class;
  protected $initialRotatingBarcodeValuesDataType = '';
  
  public $renderEncoding;
  protected $showCodeTextType = LocalizedString::class;
  protected $showCodeTextDataType = '';
  protected $totpDetailsType = RotatingBarcodeTotpDetails::class;
  protected $totpDetailsDataType = '';
  
  public $type;
  
  public $valuePattern;

  
  public function setAlternateText($alternateText)
  {
    $this->alternateText = $alternateText;
  }
  
  public function getAlternateText()
  {
    return $this->alternateText;
  }
  
  public function setInitialRotatingBarcodeValues(RotatingBarcodeValues $initialRotatingBarcodeValues)
  {
    $this->initialRotatingBarcodeValues = $initialRotatingBarcodeValues;
  }
  
  public function getInitialRotatingBarcodeValues()
  {
    return $this->initialRotatingBarcodeValues;
  }
  
  public function setRenderEncoding($renderEncoding)
  {
    $this->renderEncoding = $renderEncoding;
  }
  
  public function getRenderEncoding()
  {
    return $this->renderEncoding;
  }
  
  public function setShowCodeText(LocalizedString $showCodeText)
  {
    $this->showCodeText = $showCodeText;
  }
  
  public function getShowCodeText()
  {
    return $this->showCodeText;
  }
  
  public function setTotpDetails(RotatingBarcodeTotpDetails $totpDetails)
  {
    $this->totpDetails = $totpDetails;
  }
  
  public function getTotpDetails()
  {
    return $this->totpDetails;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValuePattern($valuePattern)
  {
    $this->valuePattern = $valuePattern;
  }
  
  public function getValuePattern()
  {
    return $this->valuePattern;
  }
}


class_alias(RotatingBarcode::class, 'Google_Service_Walletobjects_RotatingBarcode');
