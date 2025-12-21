<?php


namespace Google\Service\AndroidEnterprise;

class ProductApprovalEvent extends \Google\Model
{
  
  public const APPROVED_unknown = 'unknown';
  
  public const APPROVED_approved = 'approved';
  
  public const APPROVED_unapproved = 'unapproved';
  
  public $approved;
  
  public $productId;

  
  public function setApproved($approved)
  {
    $this->approved = $approved;
  }
  
  public function getApproved()
  {
    return $this->approved;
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


class_alias(ProductApprovalEvent::class, 'Google_Service_AndroidEnterprise_ProductApprovalEvent');
