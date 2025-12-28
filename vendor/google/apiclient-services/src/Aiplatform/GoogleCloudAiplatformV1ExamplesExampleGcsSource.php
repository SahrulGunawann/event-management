<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExamplesExampleGcsSource extends \Google\Model
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_JSONL = 'JSONL';
  
  public $dataFormat;
  protected $gcsSourceType = GoogleCloudAiplatformV1GcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setGcsSource(GoogleCloudAiplatformV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(GoogleCloudAiplatformV1ExamplesExampleGcsSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExamplesExampleGcsSource');
