<?php


namespace Google\Service\Merchant;

class MerchantReview extends \Google\Collection
{
  protected $collection_key = 'customAttributes';
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'array';
  
  public $dataSource;
  protected $merchantReviewAttributesType = MerchantReviewAttributes::class;
  protected $merchantReviewAttributesDataType = '';
  
  public $merchantReviewId;
  protected $merchantReviewStatusType = MerchantReviewStatus::class;
  protected $merchantReviewStatusDataType = '';
  
  public $name;

  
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
  
  public function setMerchantReviewAttributes(MerchantReviewAttributes $merchantReviewAttributes)
  {
    $this->merchantReviewAttributes = $merchantReviewAttributes;
  }
  
  public function getMerchantReviewAttributes()
  {
    return $this->merchantReviewAttributes;
  }
  
  public function setMerchantReviewId($merchantReviewId)
  {
    $this->merchantReviewId = $merchantReviewId;
  }
  
  public function getMerchantReviewId()
  {
    return $this->merchantReviewId;
  }
  
  public function setMerchantReviewStatus(MerchantReviewStatus $merchantReviewStatus)
  {
    $this->merchantReviewStatus = $merchantReviewStatus;
  }
  
  public function getMerchantReviewStatus()
  {
    return $this->merchantReviewStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(MerchantReview::class, 'Google_Service_Merchant_MerchantReview');
