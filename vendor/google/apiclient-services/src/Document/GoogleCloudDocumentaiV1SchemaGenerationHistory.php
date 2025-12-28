<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1SchemaGenerationHistory extends \Google\Collection
{
  protected $collection_key = 'iterations';
  protected $iterationsType = GoogleCloudDocumentaiV1SchemaGenerationIteration::class;
  protected $iterationsDataType = 'array';

  
  public function setIterations($iterations)
  {
    $this->iterations = $iterations;
  }
  
  public function getIterations()
  {
    return $this->iterations;
  }
}


class_alias(GoogleCloudDocumentaiV1SchemaGenerationHistory::class, 'Google_Service_Document_GoogleCloudDocumentaiV1SchemaGenerationHistory');
