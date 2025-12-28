<?php


namespace Google\Service\ShoppingContent;

class ReturnPolicyOnlineReturnReasonCategoryInfo extends \Google\Model
{
  
  public const RETURN_LABEL_SOURCE_RETURN_LABEL_SOURCE_UNSPECIFIED = 'RETURN_LABEL_SOURCE_UNSPECIFIED';
  
  public const RETURN_LABEL_SOURCE_DOWNLOAD_AND_PRINT = 'DOWNLOAD_AND_PRINT';
  
  public const RETURN_LABEL_SOURCE_IN_THE_BOX = 'IN_THE_BOX';
  
  public const RETURN_LABEL_SOURCE_CUSTOMER_RESPONSIBILITY = 'CUSTOMER_RESPONSIBILITY';
  
  public const RETURN_REASON_CATEGORY_RETURN_REASON_CATEGORY_UNSPECIFIED = 'RETURN_REASON_CATEGORY_UNSPECIFIED';
  
  public const RETURN_REASON_CATEGORY_BUYER_REMORSE = 'BUYER_REMORSE';
  
  public const RETURN_REASON_CATEGORY_ITEM_DEFECT = 'ITEM_DEFECT';
  
  public $returnLabelSource;
  
  public $returnReasonCategory;
  protected $returnShippingFeeType = ReturnPolicyOnlineReturnShippingFee::class;
  protected $returnShippingFeeDataType = '';

  
  public function setReturnLabelSource($returnLabelSource)
  {
    $this->returnLabelSource = $returnLabelSource;
  }
  
  public function getReturnLabelSource()
  {
    return $this->returnLabelSource;
  }
  
  public function setReturnReasonCategory($returnReasonCategory)
  {
    $this->returnReasonCategory = $returnReasonCategory;
  }
  
  public function getReturnReasonCategory()
  {
    return $this->returnReasonCategory;
  }
  
  public function setReturnShippingFee(ReturnPolicyOnlineReturnShippingFee $returnShippingFee)
  {
    $this->returnShippingFee = $returnShippingFee;
  }
  
  public function getReturnShippingFee()
  {
    return $this->returnShippingFee;
  }
}


class_alias(ReturnPolicyOnlineReturnReasonCategoryInfo::class, 'Google_Service_ShoppingContent_ReturnPolicyOnlineReturnReasonCategoryInfo');
