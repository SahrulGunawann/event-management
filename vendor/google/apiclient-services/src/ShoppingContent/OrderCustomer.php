<?php


namespace Google\Service\ShoppingContent;

class OrderCustomer extends \Google\Model
{
  
  public $fullName;
  
  public $invoiceReceivingEmail;
  protected $loyaltyInfoType = OrderCustomerLoyaltyInfo::class;
  protected $loyaltyInfoDataType = '';
  protected $marketingRightsInfoType = OrderCustomerMarketingRightsInfo::class;
  protected $marketingRightsInfoDataType = '';

  
  public function setFullName($fullName)
  {
    $this->fullName = $fullName;
  }
  
  public function getFullName()
  {
    return $this->fullName;
  }
  
  public function setInvoiceReceivingEmail($invoiceReceivingEmail)
  {
    $this->invoiceReceivingEmail = $invoiceReceivingEmail;
  }
  
  public function getInvoiceReceivingEmail()
  {
    return $this->invoiceReceivingEmail;
  }
  
  public function setLoyaltyInfo(OrderCustomerLoyaltyInfo $loyaltyInfo)
  {
    $this->loyaltyInfo = $loyaltyInfo;
  }
  
  public function getLoyaltyInfo()
  {
    return $this->loyaltyInfo;
  }
  
  public function setMarketingRightsInfo(OrderCustomerMarketingRightsInfo $marketingRightsInfo)
  {
    $this->marketingRightsInfo = $marketingRightsInfo;
  }
  
  public function getMarketingRightsInfo()
  {
    return $this->marketingRightsInfo;
  }
}


class_alias(OrderCustomer::class, 'Google_Service_ShoppingContent_OrderCustomer');
