<?php


namespace Google\Service\Vision;

class OutputConfig extends \Google\Model
{
  
  public $batchSize;
  protected $gcsDestinationType = GcsDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setBatchSize($batchSize)
  {
    $this->batchSize = $batchSize;
  }
  
  public function getBatchSize()
  {
    return $this->batchSize;
  }
  
  public function setGcsDestination(GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(OutputConfig::class, 'Google_Service_Vision_OutputConfig');
