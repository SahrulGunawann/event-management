<?php


namespace Google\Service\Merchant;

class ProductReview extends \Google\Collection
{
  protected $collection_key = 'customAttributes';
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'array';
  
  public $dataSource;
  
  public $name;
  protected $productReviewAttributesType = ProductReviewAttributes::class;
  protected $productReviewAttributesDataType = '';
  
  public $productReviewId;
  protected $productReviewStatusType = ProductReviewStatus::class;
  protected $productReviewStatusDataType = '';

  
  public function setCustomAttributes($customAttributes)
  {
    $this->customAttributes = $customAttributes;
  }
  
  public function getCustomAttributes()
  {
    return $this->customAttributes;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProductReviewAttributes(ProductReviewAttributes $productReviewAttributes)
  {
    $this->productReviewAttributes = $productReviewAttributes;
  }
  
  public function getProductReviewAttributes()
  {
    return $this->productReviewAttributes;
  }
  
  public function setProductReviewId($productReviewId)
  {
    $this->productReviewId = $productReviewId;
  }
  
  public function getProductReviewId()
  {
    return $this->productReviewId;
  }
  
  public function setProductReviewStatus(ProductReviewStatus $productReviewStatus)
  {
    $this->productReviewStatus = $productReviewStatus;
  }
  
  public function getProductReviewStatus()
  {
    return $this->productReviewStatus;
  }
}


class_alias(ProductReview::class, 'Google_Service_Merchant_ProductReview');
