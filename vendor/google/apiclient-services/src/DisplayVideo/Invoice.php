<?php


namespace Google\Service\DisplayVideo;

class Invoice extends \Google\Collection
{
  
  public const INVOICE_TYPE_INVOICE_TYPE_UNSPECIFIED = 'INVOICE_TYPE_UNSPECIFIED';
  
  public const INVOICE_TYPE_INVOICE_TYPE_CREDIT = 'INVOICE_TYPE_CREDIT';
  
  public const INVOICE_TYPE_INVOICE_TYPE_INVOICE = 'INVOICE_TYPE_INVOICE';
  protected $collection_key = 'replacedInvoiceIds';
  
  public $budgetInvoiceGroupingId;
  protected $budgetSummariesType = BudgetSummary::class;
  protected $budgetSummariesDataType = 'array';
  
  public $correctedInvoiceId;
  
  public $currencyCode;
  
  public $displayName;
  protected $dueDateType = Date::class;
  protected $dueDateDataType = '';
  
  public $invoiceId;
  
  public $invoiceType;
  protected $issueDateType = Date::class;
  protected $issueDateDataType = '';
  
  public $name;
  
  public $nonBudgetMicros;
  
  public $paymentsAccountId;
  
  public $paymentsProfileId;
  
  public $pdfUrl;
  
  public $purchaseOrderNumber;
  
  public $replacedInvoiceIds;
  protected $serviceDateRangeType = DateRange::class;
  protected $serviceDateRangeDataType = '';
  
  public $subtotalAmountMicros;
  
  public $totalAmountMicros;
  
  public $totalTaxAmountMicros;

  
  public function setBudgetInvoiceGroupingId($budgetInvoiceGroupingId)
  {
    $this->budgetInvoiceGroupingId = $budgetInvoiceGroupingId;
  }
  
  public function getBudgetInvoiceGroupingId()
  {
    return $this->budgetInvoiceGroupingId;
  }
  
  public function setBudgetSummaries($budgetSummaries)
  {
    $this->budgetSummaries = $budgetSummaries;
  }
  
  public function getBudgetSummaries()
  {
    return $this->budgetSummaries;
  }
  
  public function setCorrectedInvoiceId($correctedInvoiceId)
  {
    $this->correctedInvoiceId = $correctedInvoiceId;
  }
  
  public function getCorrectedInvoiceId()
  {
    return $this->correctedInvoiceId;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDueDate(Date $dueDate)
  {
    $this->dueDate = $dueDate;
  }
  
  public function getDueDate()
  {
    return $this->dueDate;
  }
  
  public function setInvoiceId($invoiceId)
  {
    $this->invoiceId = $invoiceId;
  }
  
  public function getInvoiceId()
  {
    return $this->invoiceId;
  }
  
  public function setInvoiceType($invoiceType)
  {
    $this->invoiceType = $invoiceType;
  }
  
  public function getInvoiceType()
  {
    return $this->invoiceType;
  }
  
  public function setIssueDate(Date $issueDate)
  {
    $this->issueDate = $issueDate;
  }
  
  public function getIssueDate()
  {
    return $this->issueDate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNonBudgetMicros($nonBudgetMicros)
  {
    $this->nonBudgetMicros = $nonBudgetMicros;
  }
  
  public function getNonBudgetMicros()
  {
    return $this->nonBudgetMicros;
  }
  
  public function setPaymentsAccountId($paymentsAccountId)
  {
    $this->paymentsAccountId = $paymentsAccountId;
  }
  
  public function getPaymentsAccountId()
  {
    return $this->paymentsAccountId;
  }
  
  public function setPaymentsProfileId($paymentsProfileId)
  {
    $this->paymentsProfileId = $paymentsProfileId;
  }
  
  public function getPaymentsProfileId()
  {
    return $this->paymentsProfileId;
  }
  
  public function setPdfUrl($pdfUrl)
  {
    $this->pdfUrl = $pdfUrl;
  }
  
  public function getPdfUrl()
  {
    return $this->pdfUrl;
  }
  
  public function setPurchaseOrderNumber($purchaseOrderNumber)
  {
    $this->purchaseOrderNumber = $purchaseOrderNumber;
  }
  
  public function getPurchaseOrderNumber()
  {
    return $this->purchaseOrderNumber;
  }
  
  public function setReplacedInvoiceIds($replacedInvoiceIds)
  {
    $this->replacedInvoiceIds = $replacedInvoiceIds;
  }
  
  public function getReplacedInvoiceIds()
  {
    return $this->replacedInvoiceIds;
  }
  
  public function setServiceDateRange(DateRange $serviceDateRange)
  {
    $this->serviceDateRange = $serviceDateRange;
  }
  
  public function getServiceDateRange()
  {
    return $this->serviceDateRange;
  }
  
  public function setSubtotalAmountMicros($subtotalAmountMicros)
  {
    $this->subtotalAmountMicros = $subtotalAmountMicros;
  }
  
  public function getSubtotalAmountMicros()
  {
    return $this->subtotalAmountMicros;
  }
  
  public function setTotalAmountMicros($totalAmountMicros)
  {
    $this->totalAmountMicros = $totalAmountMicros;
  }
  
  public function getTotalAmountMicros()
  {
    return $this->totalAmountMicros;
  }
  
  public function setTotalTaxAmountMicros($totalTaxAmountMicros)
  {
    $this->totalTaxAmountMicros = $totalTaxAmountMicros;
  }
  
  public function getTotalTaxAmountMicros()
  {
    return $this->totalTaxAmountMicros;
  }
}


class_alias(Invoice::class, 'Google_Service_DisplayVideo_Invoice');
