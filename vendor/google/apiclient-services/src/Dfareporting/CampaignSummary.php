<?php


namespace Google\Service\Dfareporting;

class CampaignSummary extends \Google\Model
{
  
  public $billingInvoiceCode;
  
  public $campaignId;
  
  public $preTaxAmountMicros;
  
  public $taxAmountMicros;
  
  public $totalAmountMicros;

  
  public function setBillingInvoiceCode($billingInvoiceCode)
  {
    $this->billingInvoiceCode = $billingInvoiceCode;
  }
  
  public function getBillingInvoiceCode()
  {
    return $this->billingInvoiceCode;
  }
  
  public function setCampaignId($campaignId)
  {
    $this->campaignId = $campaignId;
  }
  
  public function getCampaignId()
  {
    return $this->campaignId;
  }
  
  public function setPreTaxAmountMicros($preTaxAmountMicros)
  {
    $this->preTaxAmountMicros = $preTaxAmountMicros;
  }
  
  public function getPreTaxAmountMicros()
  {
    return $this->preTaxAmountMicros;
  }
  
  public function setTaxAmountMicros($taxAmountMicros)
  {
    $this->taxAmountMicros = $taxAmountMicros;
  }
  
  public function getTaxAmountMicros()
  {
    return $this->taxAmountMicros;
  }
  
  public function setTotalAmountMicros($totalAmountMicros)
  {
    $this->totalAmountMicros = $totalAmountMicros;
  }
  
  public function getTotalAmountMicros()
  {
    return $this->totalAmountMicros;
  }
}


class_alias(CampaignSummary::class, 'Google_Service_Dfareporting_CampaignSummary');
