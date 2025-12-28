<?php


namespace Google\Service\Dfareporting;

class FloodlightConfigurationsListResponse extends \Google\Collection
{
  protected $collection_key = 'floodlightConfigurations';
  protected $floodlightConfigurationsType = FloodlightConfiguration::class;
  protected $floodlightConfigurationsDataType = 'array';
  
  public $kind;

  
  public function setFloodlightConfigurations($floodlightConfigurations)
  {
    $this->floodlightConfigurations = $floodlightConfigurations;
  }
  
  public function getFloodlightConfigurations()
  {
    return $this->floodlightConfigurations;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(FloodlightConfigurationsListResponse::class, 'Google_Service_Dfareporting_FloodlightConfigurationsListResponse');
