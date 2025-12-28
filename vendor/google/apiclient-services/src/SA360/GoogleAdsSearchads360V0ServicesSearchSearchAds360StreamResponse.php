<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesSearchSearchAds360StreamResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $customColumnHeadersType = GoogleAdsSearchads360V0ServicesCustomColumnHeader::class;
  protected $customColumnHeadersDataType = 'array';
  
  public $fieldMask;
  
  public $requestId;
  protected $resultsType = GoogleAdsSearchads360V0ServicesSearchAds360Row::class;
  protected $resultsDataType = 'array';
  protected $summaryRowType = GoogleAdsSearchads360V0ServicesSearchAds360Row::class;
  protected $summaryRowDataType = '';

  
  public function setCustomColumnHeaders($customColumnHeaders)
  {
    $this->customColumnHeaders = $customColumnHeaders;
  }
  
  public function getCustomColumnHeaders()
  {
    return $this->customColumnHeaders;
  }
  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setSummaryRow(GoogleAdsSearchads360V0ServicesSearchAds360Row $summaryRow)
  {
    $this->summaryRow = $summaryRow;
  }
  
  public function getSummaryRow()
  {
    return $this->summaryRow;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesSearchSearchAds360StreamResponse::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesSearchSearchAds360StreamResponse');
