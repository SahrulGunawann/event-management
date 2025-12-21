<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1InputDataConfig extends \Google\Model
{
  
  public $annotationSchemaUri;
  
  public $annotationsFilter;
  protected $bigqueryDestinationType = GoogleCloudAiplatformV1BigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  
  public $datasetId;
  protected $filterSplitType = GoogleCloudAiplatformV1FilterSplit::class;
  protected $filterSplitDataType = '';
  protected $fractionSplitType = GoogleCloudAiplatformV1FractionSplit::class;
  protected $fractionSplitDataType = '';
  protected $gcsDestinationType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $persistMlUseAssignment;
  protected $predefinedSplitType = GoogleCloudAiplatformV1PredefinedSplit::class;
  protected $predefinedSplitDataType = '';
  
  public $savedQueryId;
  protected $stratifiedSplitType = GoogleCloudAiplatformV1StratifiedSplit::class;
  protected $stratifiedSplitDataType = '';
  protected $timestampSplitType = GoogleCloudAiplatformV1TimestampSplit::class;
  protected $timestampSplitDataType = '';

  
  public function setAnnotationSchemaUri($annotationSchemaUri)
  {
    $this->annotationSchemaUri = $annotationSchemaUri;
  }
  
  public function getAnnotationSchemaUri()
  {
    return $this->annotationSchemaUri;
  }
  
  public function setAnnotationsFilter($annotationsFilter)
  {
    $this->annotationsFilter = $annotationsFilter;
  }
  
  public function getAnnotationsFilter()
  {
    return $this->annotationsFilter;
  }
  
  public function setBigqueryDestination(GoogleCloudAiplatformV1BigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setDatasetId($datasetId)
  {
    $this->datasetId = $datasetId;
  }
  
  public function getDatasetId()
  {
    return $this->datasetId;
  }
  
  public function setFilterSplit(GoogleCloudAiplatformV1FilterSplit $filterSplit)
  {
    $this->filterSplit = $filterSplit;
  }
  
  public function getFilterSplit()
  {
    return $this->filterSplit;
  }
  
  public function setFractionSplit(GoogleCloudAiplatformV1FractionSplit $fractionSplit)
  {
    $this->fractionSplit = $fractionSplit;
  }
  
  public function getFractionSplit()
  {
    return $this->fractionSplit;
  }
  
  public function setGcsDestination(GoogleCloudAiplatformV1GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setPersistMlUseAssignment($persistMlUseAssignment)
  {
    $this->persistMlUseAssignment = $persistMlUseAssignment;
  }
  
  public function getPersistMlUseAssignment()
  {
    return $this->persistMlUseAssignment;
  }
  
  public function setPredefinedSplit(GoogleCloudAiplatformV1PredefinedSplit $predefinedSplit)
  {
    $this->predefinedSplit = $predefinedSplit;
  }
  
  public function getPredefinedSplit()
  {
    return $this->predefinedSplit;
  }
  
  public function setSavedQueryId($savedQueryId)
  {
    $this->savedQueryId = $savedQueryId;
  }
  
  public function getSavedQueryId()
  {
    return $this->savedQueryId;
  }
  
  public function setStratifiedSplit(GoogleCloudAiplatformV1StratifiedSplit $stratifiedSplit)
  {
    $this->stratifiedSplit = $stratifiedSplit;
  }
  
  public function getStratifiedSplit()
  {
    return $this->stratifiedSplit;
  }
  
  public function setTimestampSplit(GoogleCloudAiplatformV1TimestampSplit $timestampSplit)
  {
    $this->timestampSplit = $timestampSplit;
  }
  
  public function getTimestampSplit()
  {
    return $this->timestampSplit;
  }
}


class_alias(GoogleCloudAiplatformV1InputDataConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1InputDataConfig');
