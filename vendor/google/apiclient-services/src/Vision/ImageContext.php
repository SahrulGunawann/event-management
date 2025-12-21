<?php


namespace Google\Service\Vision;

class ImageContext extends \Google\Collection
{
  protected $collection_key = 'languageHints';
  protected $cropHintsParamsType = CropHintsParams::class;
  protected $cropHintsParamsDataType = '';
  
  public $languageHints;
  protected $latLongRectType = LatLongRect::class;
  protected $latLongRectDataType = '';
  protected $productSearchParamsType = ProductSearchParams::class;
  protected $productSearchParamsDataType = '';
  protected $textDetectionParamsType = TextDetectionParams::class;
  protected $textDetectionParamsDataType = '';
  protected $webDetectionParamsType = WebDetectionParams::class;
  protected $webDetectionParamsDataType = '';

  
  public function setCropHintsParams(CropHintsParams $cropHintsParams)
  {
    $this->cropHintsParams = $cropHintsParams;
  }
  
  public function getCropHintsParams()
  {
    return $this->cropHintsParams;
  }
  
  public function setLanguageHints($languageHints)
  {
    $this->languageHints = $languageHints;
  }
  
  public function getLanguageHints()
  {
    return $this->languageHints;
  }
  
  public function setLatLongRect(LatLongRect $latLongRect)
  {
    $this->latLongRect = $latLongRect;
  }
  
  public function getLatLongRect()
  {
    return $this->latLongRect;
  }
  
  public function setProductSearchParams(ProductSearchParams $productSearchParams)
  {
    $this->productSearchParams = $productSearchParams;
  }
  
  public function getProductSearchParams()
  {
    return $this->productSearchParams;
  }
  
  public function setTextDetectionParams(TextDetectionParams $textDetectionParams)
  {
    $this->textDetectionParams = $textDetectionParams;
  }
  
  public function getTextDetectionParams()
  {
    return $this->textDetectionParams;
  }
  
  public function setWebDetectionParams(WebDetectionParams $webDetectionParams)
  {
    $this->webDetectionParams = $webDetectionParams;
  }
  
  public function getWebDetectionParams()
  {
    return $this->webDetectionParams;
  }
}


class_alias(ImageContext::class, 'Google_Service_Vision_ImageContext');
