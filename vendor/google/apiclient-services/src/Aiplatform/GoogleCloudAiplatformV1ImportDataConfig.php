<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportDataConfig extends \Google\Model
{
  
  public $annotationLabels;
  
  public $dataItemLabels;
  protected $gcsSourceType = GoogleCloudAiplatformV1GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $importSchemaUri;

  
  public function setAnnotationLabels($annotationLabels)
  {
    $this->annotationLabels = $annotationLabels;
  }
  
  public function getAnnotationLabels()
  {
    return $this->annotationLabels;
  }
  
  public function setDataItemLabels($dataItemLabels)
  {
    $this->dataItemLabels = $dataItemLabels;
  }
  
  public function getDataItemLabels()
  {
    return $this->dataItemLabels;
  }
  
  public function setGcsSource(GoogleCloudAiplatformV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setImportSchemaUri($importSchemaUri)
  {
    $this->importSchemaUri = $importSchemaUri;
  }
  
  public function getImportSchemaUri()
  {
    return $this->importSchemaUri;
  }
}


class_alias(GoogleCloudAiplatformV1ImportDataConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportDataConfig');
