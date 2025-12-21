<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureValueDestination extends \Google\Model
{
  protected $bigqueryDestinationType = GoogleCloudAiplatformV1BigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  protected $csvDestinationType = GoogleCloudAiplatformV1CsvDestination::class;
  protected $csvDestinationDataType = '';
  protected $tfrecordDestinationType = GoogleCloudAiplatformV1TFRecordDestination::class;
  protected $tfrecordDestinationDataType = '';

  
  public function setBigqueryDestination(GoogleCloudAiplatformV1BigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setCsvDestination(GoogleCloudAiplatformV1CsvDestination $csvDestination)
  {
    $this->csvDestination = $csvDestination;
  }
  
  public function getCsvDestination()
  {
    return $this->csvDestination;
  }
  
  public function setTfrecordDestination(GoogleCloudAiplatformV1TFRecordDestination $tfrecordDestination)
  {
    $this->tfrecordDestination = $tfrecordDestination;
  }
  
  public function getTfrecordDestination()
  {
    return $this->tfrecordDestination;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureValueDestination::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureValueDestination');
