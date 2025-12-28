<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityDimension extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityDimension::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityDimension');
