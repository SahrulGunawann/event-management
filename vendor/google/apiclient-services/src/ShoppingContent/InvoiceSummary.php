<?php


namespace Google\Service\ShoppingContent;

class InvoiceSummary extends \Google\Collection
{
  protected $collection_key = 'additionalChargeSummaries';
  protected $additionalChargeSummariesType = InvoiceSummaryAdditionalChargeSummary::class;
  protected $additionalChargeSummariesDataType = 'array';
  protected $productTotalType = Amount::class;
  protected $productTotalDataType = '';

  
  public function setAdditionalChargeSummaries($additionalChargeSummaries)
  {
    $this->additionalChargeSummaries = $additionalChargeSummaries;
  }
  
  public function getAdditionalChargeSummaries()
  {
    return $this->additionalChargeSummaries;
  }
  
  public function setProductTotal(Amount $productTotal)
  {
    $this->productTotal = $productTotal;
  }
  
  public function getProductTotal()
  {
    return $this->productTotal;
  }
}


class_alias(InvoiceSummary::class, 'Google_Service_ShoppingContent_InvoiceSummary');
