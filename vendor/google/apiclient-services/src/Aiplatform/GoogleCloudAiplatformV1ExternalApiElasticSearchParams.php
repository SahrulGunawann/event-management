<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExternalApiElasticSearchParams extends \Google\Model
{
  
  public $index;
  
  public $numHits;
  
  public $searchTemplate;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setNumHits($numHits)
  {
    $this->numHits = $numHits;
  }
  
  public function getNumHits()
  {
    return $this->numHits;
  }
  
  public function setSearchTemplate($searchTemplate)
  {
    $this->searchTemplate = $searchTemplate;
  }
  
  public function getSearchTemplate()
  {
    return $this->searchTemplate;
  }
}


class_alias(GoogleCloudAiplatformV1ExternalApiElasticSearchParams::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExternalApiElasticSearchParams');
