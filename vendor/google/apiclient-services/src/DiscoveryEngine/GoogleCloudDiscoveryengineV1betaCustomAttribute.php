<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCustomAttribute extends \Google\Collection
{
  protected $collection_key = 'text';
  public $numbers;
  
  public $text;

  public function setNumbers($numbers)
  {
    $this->numbers = $numbers;
  }
  public function getNumbers()
  {
    return $this->numbers;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaCustomAttribute::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCustomAttribute');
