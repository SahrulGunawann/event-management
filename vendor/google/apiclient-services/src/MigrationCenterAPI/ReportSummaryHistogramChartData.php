<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryHistogramChartData extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = ReportSummaryHistogramChartDataBucket::class;
  protected $bucketsDataType = 'array';

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
}


class_alias(ReportSummaryHistogramChartData::class, 'Google_Service_MigrationCenterAPI_ReportSummaryHistogramChartData');
