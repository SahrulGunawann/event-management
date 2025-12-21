<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborQueryStringFilter extends \Google\Collection
{
  protected $collection_key = 'denyTokens';
  
  public $allowTokens;
  
  public $denyTokens;
  
  public $name;

  
  public function setAllowTokens($allowTokens)
  {
    $this->allowTokens = $allowTokens;
  }
  
  public function getAllowTokens()
  {
    return $this->allowTokens;
  }
  
  public function setDenyTokens($denyTokens)
  {
    $this->denyTokens = $denyTokens;
  }
  
  public function getDenyTokens()
  {
    return $this->denyTokens;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborQueryStringFilter::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborQueryStringFilter');
