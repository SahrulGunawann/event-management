<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaRunAccessReportResponse extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $dimensionHeadersType = GoogleAnalyticsAdminV1alphaAccessDimensionHeader::class;
  protected $dimensionHeadersDataType = 'array';
  protected $metricHeadersType = GoogleAnalyticsAdminV1alphaAccessMetricHeader::class;
  protected $metricHeadersDataType = 'array';
  protected $quotaType = GoogleAnalyticsAdminV1alphaAccessQuota::class;
  protected $quotaDataType = '';
  
  public $rowCount;
  protected $rowsType = GoogleAnalyticsAdminV1alphaAccessRow::class;
  protected $rowsDataType = 'array';

  
  public function setDimensionHeaders($dimensionHeaders)
  {
    $this->dimensionHeaders = $dimensionHeaders;
  }
  
  public function getDimensionHeaders()
  {
    return $this->dimensionHeaders;
  }
  
  public function setMetricHeaders($metricHeaders)
  {
    $this->metricHeaders = $metricHeaders;
  }
  
  public function getMetricHeaders()
  {
    return $this->metricHeaders;
  }
  
  public function setQuota(GoogleAnalyticsAdminV1alphaAccessQuota $quota)
  {
    $this->quota = $quota;
  }
  
  public function getQuota()
  {
    return $this->quota;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaRunAccessReportResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaRunAccessReportResponse');
