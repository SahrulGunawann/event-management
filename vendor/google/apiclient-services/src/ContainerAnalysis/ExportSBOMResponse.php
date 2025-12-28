<?php


namespace Google\Service\ContainerAnalysis;

class ExportSBOMResponse extends \Google\Model
{
  
  public $discoveryOccurrence;

  
  public function setDiscoveryOccurrence($discoveryOccurrence)
  {
    $this->discoveryOccurrence = $discoveryOccurrence;
  }
  
  public function getDiscoveryOccurrence()
  {
    return $this->discoveryOccurrence;
  }
}


class_alias(ExportSBOMResponse::class, 'Google_Service_ContainerAnalysis_ExportSBOMResponse');
