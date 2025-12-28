<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureGroupBigQuery extends \Google\Collection
{
  protected $collection_key = 'entityIdColumns';
  protected $bigQuerySourceType = GoogleCloudAiplatformV1BigQuerySource::class;
  protected $bigQuerySourceDataType = '';
  
  public $dense;
  
  public $entityIdColumns;
  
  public $staticDataSource;
  protected $timeSeriesType = GoogleCloudAiplatformV1FeatureGroupBigQueryTimeSeries::class;
  protected $timeSeriesDataType = '';

  
  public function setBigQuerySource(GoogleCloudAiplatformV1BigQuerySource $bigQuerySource)
  {
    $this->bigQuerySource = $bigQuerySource;
  }
  
  public function getBigQuerySource()
  {
    return $this->bigQuerySource;
  }
  
  public function setDense($dense)
  {
    $this->dense = $dense;
  }
  
  public function getDense()
  {
    return $this->dense;
  }
  
  public function setEntityIdColumns($entityIdColumns)
  {
    $this->entityIdColumns = $entityIdColumns;
  }
  
  public function getEntityIdColumns()
  {
    return $this->entityIdColumns;
  }
  
  public function setStaticDataSource($staticDataSource)
  {
    $this->staticDataSource = $staticDataSource;
  }
  
  public function getStaticDataSource()
  {
    return $this->staticDataSource;
  }
  
  public function setTimeSeries(GoogleCloudAiplatformV1FeatureGroupBigQueryTimeSeries $timeSeries)
  {
    $this->timeSeries = $timeSeries;
  }
  
  public function getTimeSeries()
  {
    return $this->timeSeries;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureGroupBigQuery::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureGroupBigQuery');
