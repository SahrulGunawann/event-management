<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportDataConfig extends \Google\Model
{
  
  public const EXPORT_USE_EXPORT_USE_UNSPECIFIED = 'EXPORT_USE_UNSPECIFIED';
  
  public const EXPORT_USE_CUSTOM_CODE_TRAINING = 'CUSTOM_CODE_TRAINING';
  
  public $annotationSchemaUri;
  
  public $annotationsFilter;
  
  public $exportUse;
  protected $filterSplitType = GoogleCloudAiplatformV1ExportFilterSplit::class;
  protected $filterSplitDataType = '';
  protected $fractionSplitType = GoogleCloudAiplatformV1ExportFractionSplit::class;
  protected $fractionSplitDataType = '';
  protected $gcsDestinationType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $savedQueryId;

  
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
  
  public function setExportUse($exportUse)
  {
    $this->exportUse = $exportUse;
  }
  
  public function getExportUse()
  {
    return $this->exportUse;
  }
  
  public function setFilterSplit(GoogleCloudAiplatformV1ExportFilterSplit $filterSplit)
  {
    $this->filterSplit = $filterSplit;
  }
  
  public function getFilterSplit()
  {
    return $this->filterSplit;
  }
  
  public function setFractionSplit(GoogleCloudAiplatformV1ExportFractionSplit $fractionSplit)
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
  
  public function setSavedQueryId($savedQueryId)
  {
    $this->savedQueryId = $savedQueryId;
  }
  
  public function getSavedQueryId()
  {
    return $this->savedQueryId;
  }
}


class_alias(GoogleCloudAiplatformV1ExportDataConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportDataConfig');
