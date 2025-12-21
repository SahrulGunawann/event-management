<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchReadFeatureValuesRequest extends \Google\Collection
{
  protected $collection_key = 'passThroughFields';
  protected $bigqueryReadInstancesType = GoogleCloudAiplatformV1BigQuerySource::class;
  protected $bigqueryReadInstancesDataType = '';
  protected $csvReadInstancesType = GoogleCloudAiplatformV1CsvSource::class;
  protected $csvReadInstancesDataType = '';
  protected $destinationType = GoogleCloudAiplatformV1FeatureValueDestination::class;
  protected $destinationDataType = '';
  protected $entityTypeSpecsType = GoogleCloudAiplatformV1BatchReadFeatureValuesRequestEntityTypeSpec::class;
  protected $entityTypeSpecsDataType = 'array';
  protected $passThroughFieldsType = GoogleCloudAiplatformV1BatchReadFeatureValuesRequestPassThroughField::class;
  protected $passThroughFieldsDataType = 'array';
  
  public $startTime;

  
  public function setBigqueryReadInstances(GoogleCloudAiplatformV1BigQuerySource $bigqueryReadInstances)
  {
    $this->bigqueryReadInstances = $bigqueryReadInstances;
  }
  
  public function getBigqueryReadInstances()
  {
    return $this->bigqueryReadInstances;
  }
  
  public function setCsvReadInstances(GoogleCloudAiplatformV1CsvSource $csvReadInstances)
  {
    $this->csvReadInstances = $csvReadInstances;
  }
  
  public function getCsvReadInstances()
  {
    return $this->csvReadInstances;
  }
  
  public function setDestination(GoogleCloudAiplatformV1FeatureValueDestination $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setEntityTypeSpecs($entityTypeSpecs)
  {
    $this->entityTypeSpecs = $entityTypeSpecs;
  }
  
  public function getEntityTypeSpecs()
  {
    return $this->entityTypeSpecs;
  }
  
  public function setPassThroughFields($passThroughFields)
  {
    $this->passThroughFields = $passThroughFields;
  }
  
  public function getPassThroughFields()
  {
    return $this->passThroughFields;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudAiplatformV1BatchReadFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchReadFeatureValuesRequest');
