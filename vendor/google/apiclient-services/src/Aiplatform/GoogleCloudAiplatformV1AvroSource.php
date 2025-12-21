<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AvroSource extends \Google\Model
{
  protected $gcsSourceType = GoogleCloudAiplatformV1GcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setGcsSource(GoogleCloudAiplatformV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(GoogleCloudAiplatformV1AvroSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AvroSource');
