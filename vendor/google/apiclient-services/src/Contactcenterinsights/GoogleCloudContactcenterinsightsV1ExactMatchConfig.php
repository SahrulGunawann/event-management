<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ExactMatchConfig extends \Google\Model
{
  
  public $caseSensitive;

  
  public function setCaseSensitive($caseSensitive)
  {
    $this->caseSensitive = $caseSensitive;
  }
  
  public function getCaseSensitive()
  {
    return $this->caseSensitive;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ExactMatchConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ExactMatchConfig');
