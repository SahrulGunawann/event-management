<?php


namespace Google\Service\Translate;

class DatasetOutputConfig extends \Google\Model
{
  protected $gcsDestinationType = GcsOutputDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setGcsDestination(GcsOutputDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(DatasetOutputConfig::class, 'Google_Service_Translate_DatasetOutputConfig');
