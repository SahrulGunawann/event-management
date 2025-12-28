<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1FreeFormSuggestion extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $labels;
  
  public $response;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setResponse($response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1FreeFormSuggestion::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1FreeFormSuggestion');
