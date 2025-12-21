<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1GcsSource extends \Google\Collection
{
  protected $collection_key = 'inputUris';
  
  public $inputUris;
  
  public $jsonSchema;

  
  public function setInputUris($inputUris)
  {
    $this->inputUris = $inputUris;
  }
  
  public function getInputUris()
  {
    return $this->inputUris;
  }
  
  public function setJsonSchema($jsonSchema)
  {
    $this->jsonSchema = $jsonSchema;
  }
  
  public function getJsonSchema()
  {
    return $this->jsonSchema;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1GcsSource::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1GcsSource');
