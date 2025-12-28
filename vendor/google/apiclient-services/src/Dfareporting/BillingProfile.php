<?php


namespace Google\Service\Dfareporting;

class BillingProfile extends \Google\Model
{
  public const INVOICE_LEVEL_ACCOUNT_LEVEL = 'ACCOUNT_LEVEL';
  public const INVOICE_LEVEL_ADVERTISER_LEVEL = 'ADVERTISER_LEVEL';
  public const INVOICE_LEVEL_CAMPAIGN_LEVEL = 'CAMPAIGN_LEVEL';
  public const STATUS_UNDER_REVIEW = 'UNDER_REVIEW';
  public const STATUS_ACTIVE = 'ACTIVE';
  public const STATUS_ARCHIVED = 'ARCHIVED';
  
  public $consolidatedInvoice;
  
  public $countryCode;
  
  public $currencyCode;
  
  public $id;
  
  public $invoiceLevel;
  
  public $isDefault;
  
  public $kind;
  
  public $name;
  
  public $paymentsAccountId;
  
  public $paymentsCustomerId;
  
  public $purchaseOrder;
  
  public $secondaryPaymentsCustomerId;
  
  public $status;

  
  public function setConsolidatedInvoice($consolidatedInvoice)
  {
    $this->consolidatedInvoice = $consolidatedInvoice;
  }
  
  public function getConsolidatedInvoice()
  {
    return $this->consolidatedInvoice;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInvoiceLevel($invoiceLevel)
  {
    $this->invoiceLevel = $invoiceLevel;
  }
  
  public function getInvoiceLevel()
  {
    return $this->invoiceLevel;
  }
  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPaymentsAccountId($paymentsAccountId)
  {
    $this->paymentsAccountId = $paymentsAccountId;
  }
  
  public function getPaymentsAccountId()
  {
    return $this->paymentsAccountId;
  }
  
  public function setPaymentsCustomerId($paymentsCustomerId)
  {
    $this->paymentsCustomerId = $paymentsCustomerId;
  }
  
  public function getPaymentsCustomerId()
  {
    return $this->paymentsCustomerId;
  }
  
  public function setPurchaseOrder($purchaseOrder)
  {
    $this->purchaseOrder = $purchaseOrder;
  }
  
  public function getPurchaseOrder()
  {
    return $this->purchaseOrder;
  }
  
  public function setSecondaryPaymentsCustomerId($secondaryPaymentsCustomerId)
  {
    $this->secondaryPaymentsCustomerId = $secondaryPaymentsCustomerId;
  }
  
  public function getSecondaryPaymentsCustomerId()
  {
    return $this->secondaryPaymentsCustomerId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(BillingProfile::class, 'Google_Service_Dfareporting_BillingProfile');
