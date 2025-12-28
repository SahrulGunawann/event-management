<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateSyntheticDataRequest extends \Google\Collection
{
  protected $collection_key = 'outputFieldSpecs';
  
  public $count;
  protected $examplesType = GoogleCloudAiplatformV1SyntheticExample::class;
  protected $examplesDataType = 'array';
  protected $outputFieldSpecsType = GoogleCloudAiplatformV1OutputFieldSpec::class;
  protected $outputFieldSpecsDataType = 'array';
  protected $taskDescriptionType = GoogleCloudAiplatformV1TaskDescriptionStrategy::class;
  protected $taskDescriptionDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
  
  public function setOutputFieldSpecs($outputFieldSpecs)
  {
    $this->outputFieldSpecs = $outputFieldSpecs;
  }
  
  public function getOutputFieldSpecs()
  {
    return $this->outputFieldSpecs;
  }
  
  public function setTaskDescription(GoogleCloudAiplatformV1TaskDescriptionStrategy $taskDescription)
  {
    $this->taskDescription = $taskDescription;
  }
  
  public function getTaskDescription()
  {
    return $this->taskDescription;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateSyntheticDataRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateSyntheticDataRequest');
