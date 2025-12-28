<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesSearchSearchAds360Response extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $conversionCustomDimensionHeadersType = GoogleAdsSearchads360V0ServicesConversionCustomDimensionHeader::class;
  protected $conversionCustomDimensionHeadersDataType = 'array';
  protected $conversionCustomMetricHeadersType = GoogleAdsSearchads360V0ServicesConversionCustomMetricHeader::class;
  protected $conversionCustomMetricHeadersDataType = 'array';
  protected $customColumnHeadersType = GoogleAdsSearchads360V0ServicesCustomColumnHeader::class;
  protected $customColumnHeadersDataType = 'array';
  
  public $fieldMask;
  
  public $nextPageToken;
  protected $rawEventConversionDimensionHeadersType = GoogleAdsSearchads360V0ServicesRawEventConversionDimensionHeader::class;
  protected $rawEventConversionDimensionHeadersDataType = 'array';
  protected $rawEventConversionMetricHeadersType = GoogleAdsSearchads360V0ServicesRawEventConversionMetricHeader::class;
  protected $rawEventConversionMetricHeadersDataType = 'array';
  protected $resultsType = GoogleAdsSearchads360V0ServicesSearchAds360Row::class;
  protected $resultsDataType = 'array';
  protected $summaryRowType = GoogleAdsSearchads360V0ServicesSearchAds360Row::class;
  protected $summaryRowDataType = '';
  
  public $totalResultsCount;

  
  public function setConversionCustomDimensionHeaders($conversionCustomDimensionHeaders)
  {
    $this->conversionCustomDimensionHeaders = $conversionCustomDimensionHeaders;
  }
  
  public function getConversionCustomDimensionHeaders()
  {
    return $this->conversionCustomDimensionHeaders;
  }
  
  public function setConversionCustomMetricHeaders($conversionCustomMetricHeaders)
  {
    $this->conversionCustomMetricHeaders = $conversionCustomMetricHeaders;
  }
  
  public function getConversionCustomMetricHeaders()
  {
    return $this->conversionCustomMetricHeaders;
  }
  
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
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRawEventConversionDimensionHeaders($rawEventConversionDimensionHeaders)
  {
    $this->rawEventConversionDimensionHeaders = $rawEventConversionDimensionHeaders;
  }
  
  public function getRawEventConversionDimensionHeaders()
  {
    return $this->rawEventConversionDimensionHeaders;
  }
  
  public function setRawEventConversionMetricHeaders($rawEventConversionMetricHeaders)
  {
    $this->rawEventConversionMetricHeaders = $rawEventConversionMetricHeaders;
  }
  
  public function getRawEventConversionMetricHeaders()
  {
    return $this->rawEventConversionMetricHeaders;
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
  
  public function setTotalResultsCount($totalResultsCount)
  {
    $this->totalResultsCount = $totalResultsCount;
  }
  
  public function getTotalResultsCount()
  {
    return $this->totalResultsCount;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesSearchSearchAds360Response::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesSearchSearchAds360Response');
