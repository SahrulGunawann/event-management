<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportFeatureValuesRequest extends \Google\Collection
{
  protected $collection_key = 'featureSpecs';
  protected $avroSourceType = GoogleCloudAiplatformV1AvroSource::class;
  protected $avroSourceDataType = '';
  protected $bigquerySourceType = GoogleCloudAiplatformV1BigQuerySource::class;
  protected $bigquerySourceDataType = '';
  protected $csvSourceType = GoogleCloudAiplatformV1CsvSource::class;
  protected $csvSourceDataType = '';
  
  public $disableIngestionAnalysis;
  
  public $disableOnlineServing;
  
  public $entityIdField;
  protected $featureSpecsType = GoogleCloudAiplatformV1ImportFeatureValuesRequestFeatureSpec::class;
  protected $featureSpecsDataType = 'array';
  
  public $featureTime;
  
  public $featureTimeField;
  
  public $workerCount;

  
  public function setAvroSource(GoogleCloudAiplatformV1AvroSource $avroSource)
  {
    $this->avroSource = $avroSource;
  }
  
  public function getAvroSource()
  {
    return $this->avroSource;
  }
  
  public function setBigquerySource(GoogleCloudAiplatformV1BigQuerySource $bigquerySource)
  {
    $this->bigquerySource = $bigquerySource;
  }
  
  public function getBigquerySource()
  {
    return $this->bigquerySource;
  }
  
  public function setCsvSource(GoogleCloudAiplatformV1CsvSource $csvSource)
  {
    $this->csvSource = $csvSource;
  }
  
  public function getCsvSource()
  {
    return $this->csvSource;
  }
  
  public function setDisableIngestionAnalysis($disableIngestionAnalysis)
  {
    $this->disableIngestionAnalysis = $disableIngestionAnalysis;
  }
  
  public function getDisableIngestionAnalysis()
  {
    return $this->disableIngestionAnalysis;
  }
  
  public function setDisableOnlineServing($disableOnlineServing)
  {
    $this->disableOnlineServing = $disableOnlineServing;
  }
  
  public function getDisableOnlineServing()
  {
    return $this->disableOnlineServing;
  }
  
  public function setEntityIdField($entityIdField)
  {
    $this->entityIdField = $entityIdField;
  }
  
  public function getEntityIdField()
  {
    return $this->entityIdField;
  }
  
  public function setFeatureSpecs($featureSpecs)
  {
    $this->featureSpecs = $featureSpecs;
  }
  
  public function getFeatureSpecs()
  {
    return $this->featureSpecs;
  }
  
  public function setFeatureTime($featureTime)
  {
    $this->featureTime = $featureTime;
  }
  
  public function getFeatureTime()
  {
    return $this->featureTime;
  }
  
  public function setFeatureTimeField($featureTimeField)
  {
    $this->featureTimeField = $featureTimeField;
  }
  
  public function getFeatureTimeField()
  {
    return $this->featureTimeField;
  }
  
  public function setWorkerCount($workerCount)
  {
    $this->workerCount = $workerCount;
  }
  
  public function getWorkerCount()
  {
    return $this->workerCount;
  }
}


class_alias(GoogleCloudAiplatformV1ImportFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportFeatureValuesRequest');
