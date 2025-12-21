<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CsvDestination extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setGcsDestination(GoogleCloudAiplatformV1GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(GoogleCloudAiplatformV1CsvDestination::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CsvDestination');
