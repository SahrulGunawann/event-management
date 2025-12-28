<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ExportClusterResponse extends \Google\Model
{
  protected $gcsDestinationType = GcsDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setGcsDestination(GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(ExportClusterResponse::class, 'Google_Service_CloudAlloyDBAdmin_ExportClusterResponse');
