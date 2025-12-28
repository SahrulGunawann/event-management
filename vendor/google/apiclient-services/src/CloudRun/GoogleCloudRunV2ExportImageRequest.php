<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ExportImageRequest extends \Google\Model
{
  
  public $destinationRepo;

  
  public function setDestinationRepo($destinationRepo)
  {
    $this->destinationRepo = $destinationRepo;
  }
  
  public function getDestinationRepo()
  {
    return $this->destinationRepo;
  }
}


class_alias(GoogleCloudRunV2ExportImageRequest::class, 'Google_Service_CloudRun_GoogleCloudRunV2ExportImageRequest');
