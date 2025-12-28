<?php


namespace Google\Service\DisplayVideo;

class ProductMatchDimension extends \Google\Model
{
  protected $customLabelType = CustomLabel::class;
  protected $customLabelDataType = '';
  
  public $productOfferId;

  
  public function setCustomLabel(CustomLabel $customLabel)
  {
    $this->customLabel = $customLabel;
  }
  
  public function getCustomLabel()
  {
    return $this->customLabel;
  }
  
  public function setProductOfferId($productOfferId)
  {
    $this->productOfferId = $productOfferId;
  }
  
  public function getProductOfferId()
  {
    return $this->productOfferId;
  }
}


class_alias(ProductMatchDimension::class, 'Google_Service_DisplayVideo_ProductMatchDimension');
