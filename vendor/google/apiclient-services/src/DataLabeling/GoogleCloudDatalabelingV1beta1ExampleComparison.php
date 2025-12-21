<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ExampleComparison extends \Google\Collection
{
  protected $collection_key = 'modelCreatedExamples';
  protected $groundTruthExampleType = GoogleCloudDatalabelingV1beta1Example::class;
  protected $groundTruthExampleDataType = '';
  protected $modelCreatedExamplesType = GoogleCloudDatalabelingV1beta1Example::class;
  protected $modelCreatedExamplesDataType = 'array';

  
  public function setGroundTruthExample(GoogleCloudDatalabelingV1beta1Example $groundTruthExample)
  {
    $this->groundTruthExample = $groundTruthExample;
  }
  
  public function getGroundTruthExample()
  {
    return $this->groundTruthExample;
  }
  
  public function setModelCreatedExamples($modelCreatedExamples)
  {
    $this->modelCreatedExamples = $modelCreatedExamples;
  }
  
  public function getModelCreatedExamples()
  {
    return $this->modelCreatedExamples;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ExampleComparison::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ExampleComparison');
