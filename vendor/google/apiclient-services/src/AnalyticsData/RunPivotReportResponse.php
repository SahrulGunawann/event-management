<?php


namespace Google\Service\AnalyticsData;

class RunPivotReportResponse extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $aggregatesType = Row::class;
  protected $aggregatesDataType = 'array';
  protected $dimensionHeadersType = DimensionHeader::class;
  protected $dimensionHeadersDataType = 'array';
  
  public $kind;
  protected $metadataType = ResponseMetaData::class;
  protected $metadataDataType = '';
  protected $metricHeadersType = MetricHeader::class;
  protected $metricHeadersDataType = 'array';
  protected $pivotHeadersType = PivotHeader::class;
  protected $pivotHeadersDataType = 'array';
  protected $propertyQuotaType = PropertyQuota::class;
  protected $propertyQuotaDataType = '';
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';

  
  public function setAggregates($aggregates)
  {
    $this->aggregates = $aggregates;
  }
  
  public function getAggregates()
  {
    return $this->aggregates;
  }
  
  public function setDimensionHeaders($dimensionHeaders)
  {
    $this->dimensionHeaders = $dimensionHeaders;
  }
  
  public function getDimensionHeaders()
  {
    return $this->dimensionHeaders;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetadata(ResponseMetaData $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetricHeaders($metricHeaders)
  {
    $this->metricHeaders = $metricHeaders;
  }
  
  public function getMetricHeaders()
  {
    return $this->metricHeaders;
  }
  
  public function setPivotHeaders($pivotHeaders)
  {
    $this->pivotHeaders = $pivotHeaders;
  }
  
  public function getPivotHeaders()
  {
    return $this->pivotHeaders;
  }
  
  public function setPropertyQuota(PropertyQuota $propertyQuota)
  {
    $this->propertyQuota = $propertyQuota;
  }
  
  public function getPropertyQuota()
  {
    return $this->propertyQuota;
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


class_alias(RunPivotReportResponse::class, 'Google_Service_AnalyticsData_RunPivotReportResponse');
