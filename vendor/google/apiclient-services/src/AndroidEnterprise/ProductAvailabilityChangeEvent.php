<?php


namespace Google\Service\AndroidEnterprise;

class ProductAvailabilityChangeEvent extends \Google\Model
{
  
  public const AVAILABILITY_STATUS_unknown = 'unknown';
  
  public const AVAILABILITY_STATUS_available = 'available';
  
  public const AVAILABILITY_STATUS_removed = 'removed';
  
  public const AVAILABILITY_STATUS_unpublished = 'unpublished';
  
  public $availabilityStatus;
  
  public $productId;

  
  public function setAvailabilityStatus($availabilityStatus)
  {
    $this->availabilityStatus = $availabilityStatus;
  }
  
  public function getAvailabilityStatus()
  {
    return $this->availabilityStatus;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(ProductAvailabilityChangeEvent::class, 'Google_Service_AndroidEnterprise_ProductAvailabilityChangeEvent');
