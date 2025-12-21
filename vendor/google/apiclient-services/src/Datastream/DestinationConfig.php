<?php


namespace Google\Service\Datastream;

class DestinationConfig extends \Google\Model
{
  protected $bigqueryDestinationConfigType = BigQueryDestinationConfig::class;
  protected $bigqueryDestinationConfigDataType = '';
  
  public $destinationConnectionProfile;
  protected $gcsDestinationConfigType = GcsDestinationConfig::class;
  protected $gcsDestinationConfigDataType = '';

  
  public function setBigqueryDestinationConfig(BigQueryDestinationConfig $bigqueryDestinationConfig)
  {
    $this->bigqueryDestinationConfig = $bigqueryDestinationConfig;
  }
  
  public function getBigqueryDestinationConfig()
  {
    return $this->bigqueryDestinationConfig;
  }
  
  public function setDestinationConnectionProfile($destinationConnectionProfile)
  {
    $this->destinationConnectionProfile = $destinationConnectionProfile;
  }
  
  public function getDestinationConnectionProfile()
  {
    return $this->destinationConnectionProfile;
  }
  
  public function setGcsDestinationConfig(GcsDestinationConfig $gcsDestinationConfig)
  {
    $this->gcsDestinationConfig = $gcsDestinationConfig;
  }
  
  public function getGcsDestinationConfig()
  {
    return $this->gcsDestinationConfig;
  }
}


class_alias(DestinationConfig::class, 'Google_Service_Datastream_DestinationConfig');
