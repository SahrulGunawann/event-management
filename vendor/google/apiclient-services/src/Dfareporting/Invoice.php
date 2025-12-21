<?php


namespace Google\Service\Dfareporting;

class Invoice extends \Google\Collection
{
  public const INVOICE_TYPE_INVOICE_TYPE_UNSPECIFIED = 'INVOICE_TYPE_UNSPECIFIED';
  public const INVOICE_TYPE_INVOICE_TYPE_CREDIT = 'INVOICE_TYPE_CREDIT';
  public const INVOICE_TYPE_INVOICE_TYPE_INVOICE = 'INVOICE_TYPE_INVOICE';
  protected $collection_key = 'replacedInvoiceIds';
  protected $internal_gapi_mappings = [
        "campaignSummaries" => "campaign_summaries",
  ];
  protected $campaignSummariesType = CampaignSummary::class;
  protected $campaignSummariesDataType = 'array';
  
  public $correctedInvoiceId;
  
  public $currencyCode;
  
  public $dueDate;
  
  public $id;
  
  public $invoiceType;
  
  public $issueDate;
  
  public $kind;
  
  public $paymentsAccountId;
  
  public $paymentsProfileId;
  
  public $pdfUrl;
  
  public $purchaseOrderNumber;
  
  public $replacedInvoiceIds;
  
  public $serviceEndDate;
  
  public $serviceStartDate;
  
  public $subtotalAmountMicros;
  
  public $totalAmountMicros;
  
  public $totalTaxAmountMicros;

  
  public function setCampaignSummaries($campaignSummaries)
  {
    $this->campaignSummaries = $campaignSummaries;
  }
  
  public function getCampaignSummaries()
  {
    return $this->campaignSummaries;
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
  
  public function setDueDate($dueDate)
  {
    $this->dueDate = $dueDate;
  }
  
  public function getDueDate()
  {
    return $this->dueDate;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInvoiceType($invoiceType)
  {
    $this->invoiceType = $invoiceType;
  }
  
  public function getInvoiceType()
  {
    return $this->invoiceType;
  }
  
  public function setIssueDate($issueDate)
  {
    $this->issueDate = $issueDate;
  }
  
  public function getIssueDate()
  {
    return $this->issueDate;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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
  
  public function setServiceEndDate($serviceEndDate)
  {
    $this->serviceEndDate = $serviceEndDate;
  }
  
  public function getServiceEndDate()
  {
    return $this->serviceEndDate;
  }
  
  public function setServiceStartDate($serviceStartDate)
  {
    $this->serviceStartDate = $serviceStartDate;
  }
  
  public function getServiceStartDate()
  {
    return $this->serviceStartDate;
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


class_alias(Invoice::class, 'Google_Service_Dfareporting_Invoice');
